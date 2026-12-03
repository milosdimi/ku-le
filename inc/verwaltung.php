<?php
/**
 * Fahrzeug-Verwaltung (/verwaltung): Anmeldung, Speichern, Fotos.
 *
 * Zugangsdaten liegen AUSSERHALB des Webordners (nie im Git):
 *   Server: /home/<benutzer>/ku-le-verwaltung.php   (eine Ebene über dem Repo)
 *   Erzeugen: im Projektordner  php dev/passwort.php  ausführen → Ausgabe in diese Datei kopieren.
 *
 * Anmeldung ohne PHP-Session: ein signiertes Cookie (HMAC) mit Ablaufdatum.
 * Passwort ändern = neue Datei erzeugen → alle Geräte sind automatisch abgemeldet.
 */

declare(strict_types=1);

const ADMIN_COOKIE      = 'kule_admin';
const ADMIN_LIFETIME    = 30 * 86400;        // angemeldet bleiben: 30 Tage
const LOGIN_MAX_FAILS   = 5;                 // Fehlversuche pro IP …
const LOGIN_WINDOW      = 900;               // … innerhalb von 15 Minuten
const PHOTO_MAX         = 20;                // Fotos pro Fahrzeug
const PHOTO_MAX_BYTES   = 5 * 1024 * 1024;
const PHOTO_MAX_SIDE    = 2400;              // Browser verkleinert vorher auf 1600 px
const BACKUP_KEEP       = 30;                // so viele Sicherungen von fahrzeuge.json bleiben

/* =========================================================
   Anmeldung
   ========================================================= */

function admin_credentials_file(): string
{
    return dirname(__DIR__, 2) . '/ku-le-verwaltung.php';
}

/** ['password_hash' => …, 'secret' => …] oder null, wenn (noch) nicht eingerichtet. */
function admin_credentials(): ?array
{
    static $creds = false;
    if ($creds !== false) {
        return $creds;
    }

    $file = admin_credentials_file();
    $data = is_file($file) ? require $file : null;

    // NUR lokal (php -S): ohne Zugangsdatei gilt das Passwort "test"
    if (!is_array($data) && PHP_SAPI === 'cli-server') {
        $data = [
            'password_hash' => '$2y$10$mI4G2tOGH/MZJa0E9S/iSePSltgVgOvaD31CYAOzxW4R5rOGv02YO',
            'secret'        => 'nur-lokal-zum-testen-nur-lokal-zum-testen',
        ];
    }

    $valid = is_array($data)
        && !empty($data['password_hash'])
        && strlen((string) ($data['secret'] ?? '')) >= 32;
    $creds = $valid ? $data : null;
    return $creds;
}

function admin_key(): string
{
    $c = admin_credentials();
    return $c['secret'] . '|' . $c['password_hash'];
}

function admin_token(int $expires): string
{
    return $expires . '.' . hash_hmac('sha256', 'login|' . $expires, admin_key());
}

function admin_logged_in(): bool
{
    if (!admin_credentials()) {
        return false;
    }
    $cookie = (string) ($_COOKIE[ADMIN_COOKIE] ?? '');
    if (!preg_match('/^(\d{9,11})\.[a-f0-9]{64}$/', $cookie, $m)) {
        return false;
    }
    return (int) $m[1] > time() && hash_equals(admin_token((int) $m[1]), $cookie);
}

function admin_set_cookie(string $value, int $expires): void
{
    setcookie(ADMIN_COOKIE, $value, [
        'expires'  => $expires,
        'path'     => '/verwaltung',
        'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}

function admin_login(): void
{
    $expires = time() + ADMIN_LIFETIME;
    admin_set_cookie(admin_token($expires), $expires);
}

function admin_logout(): void
{
    admin_set_cookie('', time() - 3600);
}

/** Schutz gegen fremde Formulare (CSRF): Token hängt am Anmelde-Cookie. */
function admin_csrf(): string
{
    return hash_hmac('sha256', 'csrf|' . ($_COOKIE[ADMIN_COOKIE] ?? ''), admin_key());
}

/** Anfrage kommt von unserer eigenen Seite? (Browser senden Origin bei POST) */
function admin_same_origin(): bool
{
    $origin = $_SERVER['HTTP_ORIGIN'] ?? '';
    if ($origin === '' || $origin === 'null') {
        return $origin === '';
    }
    return parse_url($origin, PHP_URL_HOST) === parse_url('//' . ($_SERVER['HTTP_HOST'] ?? ''), PHP_URL_HOST);
}

/* ---------- Fehlversuche begrenzen (pro IP, gehasht im Temp-Ordner) ---------- */

function admin_fail_file(): string
{
    return sys_get_temp_dir() . '/kule-login-' . hash('sha256', $_SERVER['REMOTE_ADDR'] ?? 'unknown');
}

function admin_login_fails(): array
{
    $file = admin_fail_file();
    $fails = is_file($file) ? (json_decode((string) file_get_contents($file), true) ?: []) : [];
    return array_values(array_filter($fails, fn ($t): bool => is_int($t) && $t > time() - LOGIN_WINDOW));
}

function admin_login_blocked(): bool
{
    return count(admin_login_fails()) >= LOGIN_MAX_FAILS;
}

function admin_login_failed(): void
{
    $fails = admin_login_fails();
    $fails[] = time();
    @file_put_contents(admin_fail_file(), json_encode($fails));
}

function admin_login_reset(): void
{
    @unlink(admin_fail_file());
}

/* =========================================================
   Fahrzeuge speichern (data/fahrzeuge.json)
   ========================================================= */

function vehicles_file(): string
{
    return dirname(__DIR__) . '/data/fahrzeuge.json';
}

/** Alle Fahrzeuge aus der Datei (ohne Demo-Daten), normalisiert, Reihenfolge wie gespeichert. */
function admin_vehicles(): array
{
    $file = vehicles_file();
    $list = is_file($file) ? json_decode((string) file_get_contents($file), true) : [];
    $result = [];
    foreach (is_array($list) ? $list : [] as $raw) {
        $v = vehicle_normalize(is_array($raw) ? $raw : []);
        if ($v) {
            $result[$v['id']] = $v;
        }
    }
    return $result;
}

/**
 * Lesen → ändern → schreiben, gesperrt gegen gleichzeitiges Speichern.
 * $change bekommt die Liste (id => Fahrzeug) und gibt die neue Liste zurück.
 */
function admin_update_vehicles(callable $change): array
{
    $dir = dirname(vehicles_file());
    if (!is_dir($dir) && !mkdir($dir, 0755, true)) {
        throw new RuntimeException('Ordner data/ fehlt und kann nicht angelegt werden.');
    }
    $lock = fopen($dir . '/.lock', 'c');
    if (!$lock || !flock($lock, LOCK_EX)) {
        throw new RuntimeException('Datei ist gesperrt.');
    }
    try {
        $list = $change(admin_vehicles());
        admin_write_vehicles($list);
        return $list;
    } finally {
        flock($lock, LOCK_UN);
        fclose($lock);
    }
}

function admin_write_vehicles(array $list): void
{
    $file = vehicles_file();

    // Sicherung der alten Version: 30 Plätze im Kreis (data/backup/fahrzeuge-1.json … -30.json),
    // der älteste wird überschrieben. Welcher Platz als Nächstes dran ist, steht in data/backup/naechste.txt
    if (is_file($file)) {
        $backupDir = dirname($file) . '/backup';
        if (is_dir($backupDir) || @mkdir($backupDir, 0755)) {
            $slot = (int) @file_get_contents($backupDir . '/naechste.txt');
            $slot = $slot >= 1 && $slot <= BACKUP_KEEP ? $slot : 1;
            @copy($file, $backupDir . '/fahrzeuge-' . $slot . '.json');
            @file_put_contents($backupDir . '/naechste.txt', (string) ($slot % BACKUP_KEEP + 1));
        }
    }

    $json = json_encode(array_values($list), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    $tmp = $file . '.tmp';
    if ($json === false || file_put_contents($tmp, $json . "\n") === false || !rename($tmp, $file)) {
        throw new RuntimeException('fahrzeuge.json konnte nicht gespeichert werden.');
    }
}

/** Adresse aus dem Titel: "VW Golf 7 Variant" → "vw-golf-7-variant" (eindeutig). */
function vehicle_slug(string $title, array $taken): string
{
    $s = strtr($title, ['ä' => 'ae', 'ö' => 'oe', 'ü' => 'ue', 'Ä' => 'ae', 'Ö' => 'oe', 'Ü' => 'ue', 'ß' => 'ss']);
    if (function_exists('iconv')) {
        $s = (string) @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $s);
    }
    $s = trim((string) preg_replace('/[^a-z0-9]+/', '-', strtolower($s)), '-');
    $s = trim(substr($s, 0, 60), '-') ?: 'fahrzeug';
    if (ctype_digit($s)) {
        $s = 'fahrzeug-' . $s;   // reine Zahlen würden PHP-Listen durcheinanderbringen
    }

    $slug = $s;
    for ($i = 2; isset($taken[$slug]); $i++) {
        $slug = $s . '-' . $i;
    }
    return $slug;
}

/** Formular → Fahrzeug. Gibt [Fahrzeug, Fehler (Feld => Text)] zurück. */
function vehicle_from_post(array $post, ?array $existing): array
{
    $errors = [];
    $text = fn (string $key, int $max): string => mb_cut(trim(str_replace("\0", '', (string) ($post[$key] ?? ''))), $max);

    $v = [
        'id'            => $existing['id'] ?? '',
        'titel'         => $text('titel', 120),
        'art'           => (string) ($post['art'] ?? ''),
        'status'        => (string) ($post['status'] ?? ''),
        'marke'         => $text('marke', 60),
        'modell'        => $text('modell', 60),
        'erstzulassung' => $text('erstzulassung', 20),
        'kraftstoff'    => $text('kraftstoff', 40),
        'getriebe'      => $text('getriebe', 40),
        'farbe'         => $text('farbe', 40),
        'pickerl_bis'   => $text('pickerl_bis', 20),
        'beschreibung'  => str_replace("\r\n", "\n", $text('beschreibung', 5000)),
        'ausstattung'   => [],
        'bilder'        => $existing['bilder'] ?? [],
    ];

    if ($v['titel'] === '') {
        $errors['titel'] = 'Bitte einen Titel eingeben, z. B. „VW Golf 7 Variant 1.6 TDI“.';
    }
    if (!isset(VEHICLE_TYPES[$v['art']])) {
        $errors['art'] = 'Bitte die Fahrzeugart wählen.';
    }
    if (!isset(VEHICLE_STATUS[$v['status']])) {
        $errors['status'] = 'Bitte den Status wählen.';
    }

    // Zahlen: "11.900", "11 900 €" usw. erlaubt
    foreach (['preis' => 'Preis', 'km' => 'Kilometerstand', 'leistung_ps' => 'Leistung', 'betriebsstunden' => 'Betriebsstunden'] as $key => $label) {
        $raw = preg_replace('/[\s.€,\'-]/u', '', (string) ($post[$key] ?? ''));
        if ($raw === '') {
            $v[$key] = null;
        } elseif (ctype_digit($raw) && strlen($raw) <= 9) {
            $v[$key] = (int) $raw;
        } else {
            $v[$key] = null;
            $errors[$key] = "$label bitte nur als Zahl eingeben.";
        }
    }

    // Ausstattung: eine Zeile = ein Punkt
    $lines = preg_split('/\R/', (string) ($post['ausstattung'] ?? '')) ?: [];
    foreach ($lines as $line) {
        $line = trim(ltrim(trim($line), '-•*·'));
        if ($line !== '' && count($v['ausstattung']) < 40) {
            $v['ausstattung'][] = mb_cut($line, 80);
        }
    }

    return [$v, $errors];
}

/** Text auf Länge kürzen, ohne ein UTF-8-Zeichen zu zerschneiden (ohne mbstring). */
function mb_cut(string $s, int $max): string
{
    if (strlen($s) <= $max * 4) {
        preg_match('/^.{0,' . $max . '}/us', $s, $m);
        return $m[0] ?? '';
    }
    return mb_cut(substr($s, 0, $max * 4), $max);
}

/* =========================================================
   Fotos: assets/img/fahrzeuge/<id>/<name>.webp  (+ <name>-640.webp für Listen)
   ========================================================= */

function vehicle_photo_dir(string $id): string
{
    return dirname(__DIR__) . '/assets/img/fahrzeuge/' . $id;
}

/** Name der kleinen Version: "a.webp" → "a-640.webp" */
function photo_small_name(string $name): string
{
    return (string) preg_replace('/\.(webp|jpe?g)$/', '-640.$1', $name);
}

/** Hochgeladenes Bild prüfen; gibt Dateiendung zurück oder null. */
function photo_check_upload(?array $file): ?string
{
    if (!$file || ($file['error'] ?? 1) !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
        return null;
    }
    if ($file['size'] > PHOTO_MAX_BYTES) {
        return null;
    }
    $info = @getimagesize($file['tmp_name']);
    if (!$info || $info[0] < 50 || $info[1] < 50 || max($info[0], $info[1]) > PHOTO_MAX_SIDE) {
        return null;
    }
    return match ($info[2]) {
        IMAGETYPE_WEBP => 'webp',
        IMAGETYPE_JPEG => 'jpg',
        default        => null,
    };
}

/** Foto speichern (groß + optional klein). Gibt den Dateinamen zurück. */
function photo_store(string $id, array $big, ?array $small): string
{
    $ext = photo_check_upload($big);
    if (!$ext) {
        throw new InvalidArgumentException('Das Bild konnte nicht verarbeitet werden (nur JPG/WebP, max. 5 MB).');
    }
    $dir = vehicle_photo_dir($id);
    if (!is_dir($dir) && !mkdir($dir, 0755, true)) {
        throw new RuntimeException('Foto-Ordner kann nicht angelegt werden.');
    }

    $name = date('ymd-His') . '-' . bin2hex(random_bytes(3)) . '.' . $ext;
    if (!move_uploaded_file($big['tmp_name'], "$dir/$name")) {
        throw new RuntimeException('Foto konnte nicht gespeichert werden.');
    }
    $smallExt = photo_check_upload($small);
    if ($smallExt === $ext) {
        @move_uploaded_file($small['tmp_name'], $dir . '/' . photo_small_name($name));
    }
    return $name;
}

function photo_delete(string $id, string $name): void
{
    if (!preg_match('/^[a-z0-9-]+\.(webp|jpe?g)$/', $name)) {
        return;
    }
    $dir = vehicle_photo_dir($id);
    @unlink("$dir/$name");
    @unlink($dir . '/' . photo_small_name($name));
}

/**
 * Alle Fotos eines Fahrzeugs löschen (beim Löschen des Fahrzeugs).
 * Bewusst nur die eingetragenen Fotos – kein Durchsuchen des Ordners
 * (der Virenscanner am Server hält Ordner-Auflisten + Löschen für eine Webshell).
 */
function photo_delete_all(array $v): void
{
    if (!preg_match('/^[a-z0-9-]+$/', $v['id'])) {
        return;
    }
    foreach ($v['bilder'] as $name) {
        photo_delete($v['id'], (string) $name);
    }
    @rmdir(vehicle_photo_dir($v['id']));   // klappt nur, wenn der Ordner leer ist
}

/** Für die Antwort an verwaltung.js: [{name, src}] */
function photo_list(array $v): array
{
    $out = [];
    foreach (vehicle_images($v) as $img) {
        $out[] = ['name' => $img['name'], 'src' => $img['thumb']];
    }
    return $out;
}
