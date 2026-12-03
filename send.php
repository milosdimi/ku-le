<?php
/**
 * Formular-Versand (Kontakt + Ankauf-Funnel).
 *
 * - Versand per SMTP-Login über web@ku-le.cc (Zugangsdaten AUSSERHALB des Webordners, siehe inc/smtp.php)
 * - Fallback: PHP mail(), falls Zugangsdaten fehlen oder SMTP ausfällt → Formular fällt nie aus
 * - Ankauf: Kachel-Auswahl wird gegen inc/funnel.php geprüft, bis zu 5 Fotos als Mail-Anhang
 * - Spam-Schutz: Honeypot-Feld, Mindest-Ausfüllzeit, Rate-Limit pro IP
 * - Antwortet mit JSON (für JavaScript) oder leitet weiter (ohne JavaScript)
 * - Lokal (php -S): Mail wird NICHT gesendet, sondern in dev/mails.log geschrieben
 */

declare(strict_types=1);

require __DIR__ . '/inc/init.php';
require __DIR__ . '/inc/smtp.php';

$funnel = require __DIR__ . '/inc/funnel.php';

/* ---------- Formular-Definitionen ---------- */
// Pro Feld: label (in der Mail), required, max (Länge), type: text | email | phone | number | choice
const FORMS = [
    'kontakt' => [
        'subject' => 'Kontaktanfrage über ku-le.cc',
        'photos'  => false,
        'fields'  => [
            'name'      => ['label' => 'Name',      'required' => true,  'max' => 100,  'type' => 'text'],
            'email'     => ['label' => 'E-Mail',    'required' => true,  'max' => 150,  'type' => 'email'],
            'telefon'   => ['label' => 'Telefon',   'required' => false, 'max' => 40,   'type' => 'phone'],
            'nachricht' => ['label' => 'Nachricht', 'required' => true,  'max' => 3000, 'type' => 'text'],
        ],
    ],
    'ankauf' => [
        'subject' => 'Ankauf-Anfrage',
        'photos'  => true,
        'fields'  => [
            'fahrzeugart' => ['required' => true,  'type' => 'choice'],
            'marke'       => ['label' => 'Marke',             'required' => true,  'max' => 60,   'type' => 'text'],
            'modell'      => ['label' => 'Modell',            'required' => false, 'max' => 60,   'type' => 'text'],
            'baujahr'     => ['required' => true,  'type' => 'choice'],
            'kmstand'     => ['required' => true,  'type' => 'choice'],
            'zustand'     => ['required' => true,  'type' => 'choice'],
            'pickerl'     => ['required' => true,  'type' => 'choice'],
            'wunschpreis' => ['label' => 'Wunschpreis (EUR)', 'required' => false, 'max' => 9,    'type' => 'number'],
            'nachricht'   => ['label' => 'Anmerkungen',       'required' => false, 'max' => 3000, 'type' => 'text'],
            'name'        => ['label' => 'Name',              'required' => true,  'max' => 100,  'type' => 'text'],
            'telefon'     => ['label' => 'Telefon',           'required' => true,  'max' => 40,   'type' => 'phone'],
            'email'       => ['label' => 'E-Mail',            'required' => false, 'max' => 150,  'type' => 'email'],
        ],
    ],
];

const MIN_SECONDS = 4;              // schneller ausgefüllt = Bot
const RATE_LIMIT = 5;               // max. Anfragen …
const RATE_WINDOW = 600;            // … pro 10 Minuten und IP
const MAX_PHOTOS = 5;
const MAX_PHOTO_BYTES = 8 * 1024 * 1024;   // pro Foto (ohne JS kommen Originale vom Handy)
const MAX_PHOTOS_TOTAL = 20 * 1024 * 1024; // alle Fotos zusammen

/* ---------- Hilfsfunktionen ---------- */

/** Zeichen zählen (UTF-8), ohne mbstring-Erweiterung. */
function text_length(string $text): int
{
    return (int) preg_match_all('/./su', $text);
}

/** Mail-Header (Betreff, Name) UTF-8-sicher kodieren, ohne mbstring-Erweiterung. */
function encode_header(string $text): string
{
    return '=?UTF-8?B?' . base64_encode($text) . '?=';
}

$wantsJson = str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json');

function respond(bool $ok, string $message = '', int $status = 200): never
{
    global $wantsJson;
    http_response_code($status);

    if ($wantsJson) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok' => $ok, 'message' => $message, 'redirect' => '/danke'], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $back = ($_POST['form'] ?? 'ankauf') === 'kontakt' ? '/?fehler=1#kontakt' : '/ankauf?fehler=1';
    header('Location: ' . ($ok ? '/danke' : $back), true, 303);
    exit;
}

/**
 * Hochgeladene Fotos prüfen. Gibt Liste [name, mime, data] zurück.
 * Erlaubt: JPEG, PNG, WebP – geprüft am Dateiinhalt, nicht am Dateinamen.
 */
function collect_photos(): array
{
    $files = $_FILES['fotos'] ?? null;
    if (!$files || !is_array($files['name'])) {
        return [];
    }

    $allowed = [IMAGETYPE_JPEG => ['image/jpeg', 'jpg'], IMAGETYPE_PNG => ['image/png', 'png'], IMAGETYPE_WEBP => ['image/webp', 'webp']];
    $photos = [];
    $total = 0;

    foreach ($files['name'] as $i => $originalName) {
        $error = $files['error'][$i];
        if ($error === UPLOAD_ERR_NO_FILE) {
            continue;
        }
        if ($error === UPLOAD_ERR_INI_SIZE || $error === UPLOAD_ERR_FORM_SIZE) {
            respond(false, 'Ein Foto ist zu groß. Bitte kleinere Fotos wählen oder per WhatsApp senden.', 413);
        }
        if ($error !== UPLOAD_ERR_OK || !is_uploaded_file($files['tmp_name'][$i])) {
            respond(false, 'Ein Foto konnte nicht hochgeladen werden. Bitte erneut versuchen oder per WhatsApp senden.', 400);
        }
        if (count($photos) >= MAX_PHOTOS) {
            respond(false, 'Bitte maximal ' . MAX_PHOTOS . ' Fotos auswählen.', 422);
        }

        $size = (int) $files['size'][$i];
        $total += $size;
        if ($size > MAX_PHOTO_BYTES || $total > MAX_PHOTOS_TOTAL) {
            respond(false, 'Die Fotos sind zu groß. Bitte weniger oder kleinere Fotos wählen oder per WhatsApp senden.', 413);
        }

        $info = @getimagesize($files['tmp_name'][$i]);
        if ($info === false || !isset($allowed[$info[2]])) {
            respond(false, 'Bitte nur Fotos im Format JPG, PNG oder WebP hochladen.', 422);
        }

        [$mime, $ext] = $allowed[$info[2]];
        $photos[] = [
            'name' => 'foto-' . (count($photos) + 1) . '.' . $ext,
            'mime' => $mime,
            'data' => (string) file_get_contents($files['tmp_name'][$i]),
        ];
    }

    return $photos;
}

/** Mail-Body mit Anhängen (multipart/mixed). Gibt [Content-Type-Header, Body] zurück. */
function build_multipart(string $text, array $attachments): array
{
    $boundary = '=_kule_' . bin2hex(random_bytes(8));
    $body = "This is a multi-part message in MIME format.\n\n"
        . "--{$boundary}\n"
        . "Content-Type: text/plain; charset=UTF-8\n"
        . "Content-Transfer-Encoding: 8bit\n\n"
        . $text . "\n";

    foreach ($attachments as $file) {
        $body .= "\n--{$boundary}\n"
            . "Content-Type: {$file['mime']}; name=\"{$file['name']}\"\n"
            . "Content-Transfer-Encoding: base64\n"
            . "Content-Disposition: attachment; filename=\"{$file['name']}\"\n\n"
            . rtrim(chunk_split(base64_encode($file['data']), 76, "\n")) . "\n";
    }
    $body .= "\n--{$boundary}--\n";

    return ["multipart/mixed; boundary=\"{$boundary}\"", $body];
}

/* ---------- Grundprüfungen ---------- */
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Allow: POST');
    respond(false, 'Methode nicht erlaubt.', 405);
}

// Upload größer als post_max_size → PHP verwirft ALLE Felder
if (empty($_POST) && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
    respond(false, 'Die Fotos sind zu groß. Bitte weniger oder kleinere Fotos wählen oder per WhatsApp senden.', 413);
}

$formKey = $_POST['form'] ?? '';
if (!isset(FORMS[$formKey])) {
    respond(false, 'Unbekanntes Formular.', 400);
}
$form = FORMS[$formKey];

// Honeypot: Feld "website" ist für Menschen unsichtbar
if (trim((string) ($_POST['website'] ?? '')) !== '') {
    respond(true); // Bot glauben lassen, es hat geklappt
}

// Zeitprüfung: Formular wurde zu schnell abgeschickt
$startedAt = (int) ($_POST['ts'] ?? 0);
if ($startedAt > 0 && time() - $startedAt < MIN_SECONDS) {
    respond(true);
}

// Rate-Limit pro IP (gehasht, im temporären Ordner des Servers)
$ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
$rateFile = sys_get_temp_dir() . '/kule-rate-' . hash('sha256', $ip);
$hits = is_file($rateFile) ? (json_decode((string) file_get_contents($rateFile), true) ?: []) : [];
$hits = array_values(array_filter($hits, fn ($t) => $t > time() - RATE_WINDOW));
if (count($hits) >= RATE_LIMIT) {
    respond(false, 'Zu viele Anfragen. Bitte versuchen Sie es in ein paar Minuten erneut oder rufen Sie uns an.', 429);
}

if (empty($_POST['datenschutz'])) {
    respond(false, 'Bitte bestätigen Sie die Datenschutzerklärung.', 422);
}

/* ---------- Felder prüfen ---------- */
$values = [];   // Klartext für die Mail: name => [Label, Wert]
foreach ($form['fields'] as $name => $field) {
    $value = trim(str_replace("\0", '', (string) ($_POST[$name] ?? '')));

    // Auswahl-Kacheln: nur Werte aus inc/funnel.php erlaubt
    if ($field['type'] === 'choice') {
        $group = $funnel[$name];
        foreach ($group['skip_if'] ?? [] as $otherField => $otherValue) {
            if (($_POST[$otherField] ?? '') === $otherValue) {
                continue 2; // z. B. kein Kilometerstand bei Landmaschinen
            }
        }
        if ($value === '') {
            respond(false, "Bitte wählen Sie: {$group['question']}", 422);
        }
        if (!isset($group['options'][$value])) {
            respond(false, "Ungültige Auswahl bei „{$group['label']}“.", 422);
        }
        $values[$name] = [$group['label'], $group['options'][$value][0]];
        continue;
    }

    $label = $field['label'];
    if ($value === '') {
        if ($field['required']) {
            respond(false, "Bitte füllen Sie das Feld „{$label}“ aus.", 422);
        }
        continue;
    }
    if (text_length($value) > $field['max']) {
        respond(false, "Das Feld „{$label}“ ist zu lang.", 422);
    }

    $valid = match ($field['type']) {
        'email'  => filter_var($value, FILTER_VALIDATE_EMAIL) !== false,
        'number' => ctype_digit(str_replace(['.', ' '], '', $value)),
        'phone'  => preg_match('/^\+?[0-9 ()\/.-]{6,}$/', $value) === 1 && preg_match_all('/\d/', $value) >= 6,
        default  => true,
    };
    if (!$valid) {
        respond(false, "Bitte prüfen Sie das Feld „{$label}“.", 422);
    }

    // Zeilenumbrüche nur im Nachrichtenfeld erlaubt (Schutz vor Header-Injection)
    if ($name !== 'nachricht') {
        $value = preg_replace('/[\r\n]+/', ' ', $value) ?? '';
    }
    $values[$name] = [$label, $value];
}

$photos = $form['photos'] ? collect_photos() : [];

/* ---------- Mail zusammenbauen ---------- */
$lines = [];
foreach ($values as $name => [$label, $value]) {
    $lines[] = $name === 'nachricht'
        ? "\n{$label}:\n{$value}\n"
        : str_pad($label . ':', 20) . $value;
}
if ($photos) {
    $lines[] = "\nFotos:              " . count($photos) . ' im Anhang';
}
$lines[] = "\n—\nGesendet am " . date('d.m.Y \u\m H:i') . ' Uhr über ' . cfg('site.url');

$text = wordwrap(implode("\n", $lines), 900, "\n", false); // SMTP erlaubt max. 998 Zeichen pro Zeile

// Betreff, z. B. "Ankauf-Anfrage: Auto – VW Golf"
$subject = $form['subject'];
if ($formKey === 'ankauf') {
    $subject .= ': ' . $values['fahrzeugart'][1] . ' – ' . trim($values['marke'][1] . ' ' . ($values['modell'][1] ?? ''));
}

$from = cfg('mail.from');
$headers = [
    'From'         => encode_header('Ku-Le Website') . " <{$from}>",
    'MIME-Version' => '1.0',
    'X-Mailer'     => 'ku-le.cc',
    // Eigene Message-ID mit unserer Domain (sonst setzt der Server seinen Hostnamen ein)
    'Message-ID'   => '<' . bin2hex(random_bytes(12)) . '@ku-le.cc>',
];
if (isset($values['email'])) {
    $headers['Reply-To'] = $values['email'][1];
}

if ($photos) {
    [$headers['Content-Type'], $body] = build_multipart($text, $photos);
} else {
    $headers['Content-Type'] = 'text/plain; charset=UTF-8';
    $headers['Content-Transfer-Encoding'] = '8bit';
    $body = $text;
}

$encodedSubject = encode_header($subject);

/* ---------- Senden ---------- */
if (PHP_SAPI === 'cli-server') {
    // Lokaler Test: in Datei schreiben statt senden (Anhänge nur als Liste)
    $log = '=== ' . date('c') . " ===\nTo: " . cfg('mail.to') . "\nSubject: {$subject}\n"
        . implode("\n", array_map(fn ($k, $v) => "{$k}: {$v}", array_keys($headers), $headers))
        . "\n\n{$text}\n"
        . implode('', array_map(fn ($p) => "[Anhang] {$p['name']} ({$p['mime']}, " . round(strlen($p['data']) / 1024) . " KB)\n", $photos))
        . "\n";
    @mkdir(__DIR__ . '/dev', 0775, true);
    $sent = file_put_contents(__DIR__ . '/dev/mails.log', $log, FILE_APPEND) !== false;
} else {
    $sent = false;

    // 1. Versuch: SMTP mit Login (sauberer Absender, keine "Sender:"-Zeile vom Server)
    $smtp = smtp_credentials();
    if ($smtp !== null) {
        $headerLines = array_map(fn ($k, $v) => "{$k}: {$v}", array_keys($headers), $headers);
        $message = 'Date: ' . date(DATE_RFC2822) . "\n"
            . 'To: ' . cfg('mail.to') . "\n"
            . 'Subject: ' . $encodedSubject . "\n"
            . implode("\n", $headerLines) . "\n\n"
            . $body;
        try {
            smtp_send($smtp, $from, cfg('mail.to'), $message);
            $sent = true;
        } catch (Throwable $e) {
            error_log('[ku-le] ' . $e->getMessage() . ' → Fallback auf mail()');
        }
    }

    // 2. Fallback: PHP mail()
    if (!$sent) {
        $sent = mail(cfg('mail.to'), $encodedSubject, $body, $headers, '-f' . $from);
    }
}

if (!$sent) {
    error_log('[ku-le] Versand fehlgeschlagen für Formular ' . $formKey);
    respond(false, 'Die Nachricht konnte nicht gesendet werden. Bitte rufen Sie uns an: ' . cfg('contact.phone_display'), 500);
}

$hits[] = time();
@file_put_contents($rateFile, json_encode($hits));

respond(true);
