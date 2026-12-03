<?php
/**
 * sitemap.xml – wird automatisch erzeugt (Aufruf über /sitemap.xml, siehe .htaccess).
 * Neue Seiten hier eintragen; Fahrzeuge kommen automatisch aus data/fahrzeuge.json.
 */
require __DIR__ . '/inc/init.php';
require __DIR__ . '/inc/fahrzeuge.php';

$root = __DIR__;
$urls = [];
foreach (['/' => 'index', '/fahrzeuge' => 'fahrzeuge', '/ankauf' => 'ankauf', '/impressum' => 'impressum', '/datenschutz' => 'datenschutz'] as $path => $file) {
    $urls[$path] = filemtime("$root/$file.php");
}

// Fahrzeuge: Datum = letzte Änderung der Liste
$dataFile = "$root/data/fahrzeuge.json";
$dataTime = is_file($dataFile) ? filemtime($dataFile) : time();
foreach (vehicles_listed() as $v) {
    $urls[vehicle_url($v)] = $dataTime;
}
if (vehicles_listed()) {
    $urls['/fahrzeuge'] = max($urls['/fahrzeuge'], $dataTime);
}

header('Content-Type: application/xml; charset=UTF-8');
echo '<?xml version="1.0" encoding="UTF-8"?>', "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">', "\n";
foreach ($urls as $path => $time) {
    echo "  <url>\n    <loc>", e(abs_url($path)), "</loc>\n    <lastmod>", date('Y-m-d', $time), "</lastmod>\n  </url>\n";
}
echo '</urlset>', "\n";
