<?php
/**
 * NUR für lokale Entwicklung (am Server übernimmt das die .htaccess).
 * Start im Projektordner:   php -S localhost:8000 dev/router.php
 * Dann im Browser:          http://localhost:8000
 */

$root = dirname(__DIR__);
$path = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/');

// Interne Ordner wie am Server sperren
if (preg_match('#^/(inc|partials|dev)(/|$)|/\.#', $path)) {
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

// Saubere URLs: /ankauf → ankauf.php
$page = $path === '/' ? 'index' : trim($path, '/');
if (preg_match('/^[a-z0-9-]+$/', $page) && is_file("$root/$page.php")) {
    require "$root/$page.php";
    return true;
}

require "$root/404.php";
return true;
