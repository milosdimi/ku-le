<?php
/**
 * NUR für lokale Entwicklung (am Server übernimmt das die .htaccess).
 * Start im Projektordner:   php -S localhost:8000 dev/router.php
 * Dann im Browser:          http://localhost:8000
 */

$root = dirname(__DIR__);
$path = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/');

// Interne Ordner wie am Server sperren
if (preg_match('#^/(inc|partials|dev|data)(/|$)|/\.|^/assets/.*\.(php\d?|phtml|phar)$#i', $path)) {
    http_response_code(403);
    exit('403 – gesperrt (wie am Server)');
}

// Echte Datei (CSS, Bilder, send.php …) → normal ausliefern
if ($path !== '/' && is_file($root . $path)) {
    if (str_ends_with($path, '.php')) {
        require $root . $path;
        return true;
    }
    return false;
}

// Fahrzeug-Detailseite + Sitemap (wie .htaccess)
if (preg_match('#^/fahrzeuge/([a-z0-9-]+)$#', $path, $m)) {
    $_GET['id'] = $m[1];
    require "$root/fahrzeug.php";
    return true;
}
if (preg_match('#^/autoankauf/([a-z0-9-]+)$#', $path, $m)) {
    $_GET['ort'] = $m[1];
    require "$root/ort.php";
    return true;
}
if ($path === '/sitemap.xml') {
    require "$root/sitemap.php";
    return true;
}

// Saubere URLs: /ankauf → ankauf.php
$page = $path === '/' ? 'index' : trim($path, '/');
if (preg_match('/^[a-z0-9-]+$/', $page) && is_file("$root/$page.php")) {
    require "$root/$page.php";
    return true;
}

require "$root/404.php";
return true;
