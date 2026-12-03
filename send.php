<?php
/**
 * Formular-Versand (Kontakt + Ankauf).
 *
 * - Versand per SMTP-Login über web@ku-le.cc (Zugangsdaten AUSSERHALB des Webordners, siehe inc/smtp.php)
 * - Fallback: PHP mail(), falls Zugangsdaten fehlen oder SMTP ausfällt → Formular fällt nie aus
 * - Spam-Schutz: Honeypot-Feld, Mindest-Ausfüllzeit, Rate-Limit pro IP
 * - Antwortet mit JSON (für JavaScript) oder leitet weiter (ohne JavaScript)
 * - Lokal (php -S): Mail wird NICHT gesendet, sondern in dev/mails.log geschrieben
 */

declare(strict_types=1);

require __DIR__ . '/inc/init.php';
require __DIR__ . '/inc/smtp.php';

/* ---------- Formular-Definitionen ---------- */
// Pro Feld: Label in der Mail, Pflichtfeld?, maximale Länge, Typ
const FORMS = [
    'kontakt' => [
        'subject' => 'Kontaktanfrage über ku-le.cc',
        'fields'  => [
            'name'      => ['Name', true, 100, 'text'],
            'email'     => ['E-Mail', true, 150, 'email'],
            'telefon'   => ['Telefon', false, 40, 'text'],
            'nachricht' => ['Nachricht', true, 3000, 'text'],
        ],
    ],
    'ankauf' => [
        'subject' => 'Ankauf-Anfrage über ku-le.cc',
        'fields'  => [
            'marke'       => ['Marke', true, 60, 'text'],
            'modell'      => ['Modell', true, 60, 'text'],
            'baujahr'     => ['Baujahr', true, 4, 'year'],
            'kmstand'     => ['Kilometerstand', true, 9, 'number'],
            'wunschpreis' => ['Wunschpreis (EUR)', false, 9, 'number'],
            'nachricht'   => ['Anmerkungen', false, 3000, 'text'],
            'name'        => ['Name', true, 100, 'text'],
            'email'       => ['E-Mail', true, 150, 'email'],
            'telefon'     => ['Telefon', true, 40, 'text'],
        ],
    ],
];

const MIN_SECONDS = 4;          // schneller ausgefüllt = Bot
const RATE_LIMIT = 5;           // max. Anfragen …
const RATE_WINDOW = 600;        // … pro 10 Minuten und IP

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

/* ---------- Antwort-Hilfe ---------- */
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

    $back = ($_POST['form'] ?? '') === 'ankauf' ? '/ankauf' : '/#kontakt';
    header('Location: ' . ($ok ? '/danke' : $back . '?fehler=1'), true, 303);
    exit;
}

/* ---------- Prüfungen ---------- */
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Allow: POST');
    respond(false, 'Methode nicht erlaubt.', 405);
}

$formKey = $_POST['form'] ?? '';
if (!isset(FORMS[$formKey])) {
    respond(false, 'Unbekanntes Formular.', 400);
}
$form = FORMS[$formKey];

// Honeypot: echtes Feld "website" ist für Menschen unsichtbar
if (trim((string) ($_POST['website'] ?? '')) !== '') {
    respond(true); // Bot glauben lassen, es hat geklappt
}

// Zeitprüfung: Formular wurde zu schnell abgeschickt
$startedAt = (int) ($_POST['ts'] ?? 0);
if ($startedAt > 0 && time() - $startedAt < MIN_SECONDS) {
    respond(true);
}

// Rate-Limit pro IP (Dateien im temporären Ordner des Servers)
$ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
$rateFile = sys_get_temp_dir() . '/kule-rate-' . hash('sha256', $ip);
$hits = is_file($rateFile) ? (json_decode((string) file_get_contents($rateFile), true) ?: []) : [];
$hits = array_values(array_filter($hits, fn ($t) => $t > time() - RATE_WINDOW));
if (count($hits) >= RATE_LIMIT) {
    respond(false, 'Zu viele Anfragen. Bitte versuchen Sie es in ein paar Minuten erneut oder rufen Sie uns an.', 429);
}

// Datenschutz-Zustimmung
if (empty($_POST['datenschutz'])) {
    respond(false, 'Bitte bestätigen Sie die Datenschutzerklärung.', 422);
}

// Felder prüfen
$values = [];
foreach ($form['fields'] as $name => [$label, $required, $maxLength, $type]) {
    $value = trim((string) ($_POST[$name] ?? ''));
    $value = str_replace("\0", '', $value);

    if ($value === '') {
        if ($required) {
            respond(false, "Bitte füllen Sie das Feld „{$label}“ aus.", 422);
        }
        continue;
    }
    if (text_length($value) > $maxLength) {
        respond(false, "Das Feld „{$label}“ ist zu lang.", 422);
    }

    $valid = match ($type) {
        'email'  => filter_var($value, FILTER_VALIDATE_EMAIL) !== false,
        'number' => ctype_digit(str_replace(['.', ' '], '', $value)),
        'year'   => ctype_digit($value) && (int) $value >= 1900 && (int) $value <= (int) date('Y') + 1,
        default  => true,
    };
    if (!$valid) {
        respond(false, "Bitte prüfen Sie das Feld „{$label}“.", 422);
    }

    // Zeilenumbrüche nur im Nachrichtenfeld erlaubt (Schutz vor Header-Injection)
    if ($name !== 'nachricht') {
        $value = preg_replace('/[\r\n]+/', ' ', $value) ?? '';
    }
    $values[$name] = $value;
}

/* ---------- Mail zusammenbauen ---------- */
$lines = [];
foreach ($form['fields'] as $name => [$label]) {
    if (!isset($values[$name])) {
        continue;
    }
    $lines[] = $name === 'nachricht'
        ? "\n{$label}:\n{$values[$name]}\n"
        : str_pad($label . ':', 20) . $values[$name];
}
$lines[] = "\n—\nGesendet am " . date('d.m.Y \u\m H:i') . ' Uhr über ' . cfg('site.url');

$subject = $form['subject'];
if (isset($values['marke'])) {
    $subject .= ': ' . $values['marke'] . ' ' . ($values['modell'] ?? '');
}

$from = cfg('mail.from');
$headers = [
    'From'                      => encode_header('Ku-Le Website') . " <{$from}>",
    'Reply-To'                  => $values['email'],
    'MIME-Version'              => '1.0',
    'Content-Type'              => 'text/plain; charset=UTF-8',
    'Content-Transfer-Encoding' => '8bit',
    'X-Mailer'                  => 'ku-le.cc',
    // Eigene Message-ID mit unserer Domain (sonst setzt der Server seinen Hostnamen ein)
    'Message-ID'                => '<' . bin2hex(random_bytes(12)) . '@ku-le.cc>',
];

$body = implode("\n", $lines);
$body = wordwrap($body, 900, "\n", false); // SMTP erlaubt max. 998 Zeichen pro Zeile
$encodedSubject = encode_header($subject);

/* ---------- Senden ---------- */
$isLocal = PHP_SAPI === 'cli-server';

if ($isLocal) {
    // Lokaler Test: in Datei schreiben statt senden
    $log = "=== " . date('c') . " ===\nTo: " . cfg('mail.to') . "\nSubject: {$subject}\n"
        . implode("\n", array_map(fn ($k, $v) => "{$k}: {$v}", array_keys($headers), $headers))
        . "\n\n{$body}\n\n";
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
    error_log('[ku-le] mail() fehlgeschlagen für Formular ' . $formKey);
    respond(false, 'Die Nachricht konnte nicht gesendet werden. Bitte rufen Sie uns an: ' . cfg('contact.phone_display'), 500);
}

$hits[] = time();
@file_put_contents($rateFile, json_encode($hits));

respond(true);
