<?php
/**
 * Erzeugt die Zugangsdatei für die Fahrzeug-Verwaltung (/verwaltung).
 *
 * Im Projektordner ausführen:   php dev/passwort.php
 * Dann die Ausgabe am Server speichern als:   /home/dimiogei/ku-le-verwaltung.php
 * (eine Ebene ÜBER dem Website-Ordner – nie ins Git!)
 *
 * Passwort ändern = einfach neu erzeugen und die Datei ersetzen → alle Geräte sind abgemeldet.
 */

if (PHP_SAPI !== 'cli') {
    exit;
}

echo "Neues Passwort für die Verwaltung (mind. 12 Zeichen): ";
$password = trim((string) fgets(STDIN));

if (strlen($password) < 12) {
    fwrite(STDERR, "Zu kurz – bitte mindestens 12 Zeichen (z. B. drei Wörter + Zahl).\n");
    exit(1);
}

$hash = password_hash($password, PASSWORD_DEFAULT);
$secret = bin2hex(random_bytes(32));

echo "\n----- Ab hier kopieren -----\n";
echo "<?php\n";
echo "// Zugangsdaten Fahrzeug-Verwaltung – erzeugt am " . date('d.m.Y') . " mit dev/passwort.php\n";
echo "return [\n";
echo "    'password_hash' => '" . $hash . "',\n";
echo "    'secret'        => '" . $secret . "',\n";
echo "];\n";
echo "----- Bis hier -----\n";
