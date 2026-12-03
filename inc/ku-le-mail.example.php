<?php
/**
 * VORLAGE für die SMTP-Zugangsdaten.
 *
 * So geht's (am Server, cPanel → Dateimanager):
 *   1. Diese Datei NICHT hier ausfüllen!
 *   2. Eine Kopie anlegen als:  /home/dimiogei/ku-le-mail.php
 *      (also EINE EBENE ÜBER dem Ordner ku-le.cc – dort ist sie nicht aus dem Internet erreichbar
 *       und kommt nie ins Git)
 *   3. Dort das Passwort von web@ku-le.cc eintragen.
 *
 * Host/Port: cPanel → E-Mail-Konten → web@ku-le.cc → "Connect Devices" → "Outgoing Server" (SSL).
 * WICHTIG: den Server-Namen von Namecheap verwenden (z. B. premiumXX.web-hosting.com),
 * NICHT mail.ku-le.cc – das SSL-Zertifikat lautet auf *.web-hosting.com, sonst schlägt die Prüfung fehl.
 *
 * Fehlt die Datei, verschickt die Website weiter über PHP mail() (funktioniert, aber mit
 * "Sender: <cPanel-Benutzer>@…"-Zeile).
 */

return [
    'host' => 'premiumXX.web-hosting.com', // Outgoing Server laut cPanel
    'port' => 465,               // SSL
    'user' => 'web@ku-le.cc',
    'pass' => 'HIER-DAS-PASSWORT',
];
