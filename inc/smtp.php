<?php
/**
 * Minimaler SMTP-Client (ohne externe Bibliothek).
 * Versendet eine fertige Mail über SMTP mit Login (SSL, Port 465).
 *
 * Warum? Bei PHP mail() fügt der Server die Zeile "Sender: <cPanel-Benutzer>@<Server>" hinzu.
 * Mit SMTP-Login über web@ku-le.cc ist überall nur ku-le.cc zu sehen.
 */

declare(strict_types=1);

/**
 * Pfad der Zugangsdaten – liegt AUSSERHALB des Webordners (nie im Git!).
 * Server: /home/<benutzer>/ku-le-mail.php  (eine Ebene über dem Repo)
 */
function smtp_credentials_file(): string
{
    return dirname(__DIR__, 2) . '/ku-le-mail.php';
}

/** Zugangsdaten laden, oder null wenn nicht vorhanden. */
function smtp_credentials(): ?array
{
    $file = smtp_credentials_file();
    if (!is_file($file)) {
        return null;
    }
    $data = require $file;
    return is_array($data) && !empty($data['host']) && !empty($data['user']) && !empty($data['pass']) ? $data : null;
}

/**
 * Mail per SMTP senden.
 *
 * @param array  $smtp     ['host', 'port', 'user', 'pass']
 * @param string $from     Absender-Adresse (Envelope)
 * @param string $to       Empfänger-Adresse
 * @param string $message  komplette Mail: Header + Leerzeile + Body
 * @throws RuntimeException bei jedem Fehler (Text enthält nie das Passwort)
 */
function smtp_send(array $smtp, string $from, string $to, string $message): void
{
    $host = (string) $smtp['host'];
    $port = (int) ($smtp['port'] ?? 465);

    $ssl = [
        'verify_peer'      => true,
        'verify_peer_name' => true,
        'peer_name'        => $host,
    ];
    if (!empty($smtp['cafile'])) {
        $ssl['cafile'] = (string) $smtp['cafile']; // nur für lokale Tests mit eigenem Zertifikat
    }
    $context = stream_context_create(['ssl' => $ssl]);

    $socket = @stream_socket_client("ssl://{$host}:{$port}", $errno, $errstr, 15, STREAM_CLIENT_CONNECT, $context);
    if (!$socket) {
        throw new RuntimeException("SMTP-Verbindung zu {$host}:{$port} fehlgeschlagen: {$errstr} ({$errno})");
    }
    stream_set_timeout($socket, 15);

    try {
        smtp_expect($socket, 220);
        smtp_command($socket, 'EHLO ku-le.cc', 250);
        smtp_command($socket, 'AUTH LOGIN', 334);
        smtp_command($socket, base64_encode((string) $smtp['user']), 334, 'Benutzername');
        smtp_command($socket, base64_encode((string) $smtp['pass']), 235, 'Passwort');
        smtp_command($socket, "MAIL FROM:<{$from}>", 250);
        smtp_command($socket, "RCPT TO:<{$to}>", [250, 251]);
        smtp_command($socket, 'DATA', 354);

        // Zeilenenden auf CRLF, Punkte am Zeilenanfang verdoppeln (SMTP-Regel)
        $data = preg_replace('/\r\n|\r|\n/', "\r\n", $message) ?? '';
        $data = preg_replace('/^\./m', '..', $data) ?? '';
        smtp_command($socket, $data . "\r\n.", 250, 'Nachricht');

        fwrite($socket, "QUIT\r\n");
    } finally {
        fclose($socket);
    }
}

/**
 * Befehl senden und Antwortcode prüfen. $label ersetzt den Befehl in Fehlermeldungen (Passwort!).
 *
 * @param resource $socket
 */
function smtp_command($socket, string $command, int|array $expected, string $label = ''): void
{
    fwrite($socket, $command . "\r\n");
    smtp_expect($socket, $expected, $label !== '' ? $label : $command);
}

/**
 * Antwort lesen (auch mehrzeilig) und Code prüfen.
 *
 * @param resource $socket
 */
function smtp_expect($socket, int|array $expected, string $context = 'Begrüßung'): void
{
    $response = '';
    while (($line = fgets($socket, 1024)) !== false) {
        $response .= $line;
        // Letzte Zeile einer Antwort: "250 ..." (Leerzeichen statt Bindestrich nach dem Code)
        if (strlen($line) < 4 || $line[3] === ' ') {
            break;
        }
    }

    $code = (int) substr($response, 0, 3);
    if (!in_array($code, (array) $expected, true)) {
        throw new RuntimeException("SMTP-Fehler bei {$context}: " . trim($response));
    }
}
