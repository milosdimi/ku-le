<?php
/**
 * <head> + Seitenkopf. Erwartet $page (Array) aus der jeweiligen Seite:
 *   title       – <title> (Pflicht)
 *   description – Meta-Description (Pflicht, ~150 Zeichen)
 *   path        – URL-Pfad, z. B. '/ankauf' (für Canonical)
 *   nav         – Schlüssel des aktiven Menüpunkts: 'home', 'ankauf', 'kontakt'
 *   noindex     – true = nicht in Google (z. B. Danke-Seite, 404)
 *   schema      – Liste zusätzlicher Schema.org-Arrays
 *   preload     – Bild, das sofort geladen werden soll (Hero)
 *   admin       – true = interne Verwaltung (eigene App-Beschreibung, keine Kontaktleiste)
 *
 * @var array $page
 */

$page += [
    'path'    => '/',
    'nav'     => '',
    'noindex' => false,
    'schema'  => [],
    'preload' => null,
    'scripts' => [],     // zusätzliche JS-Dateien nur für diese Seite, z. B. ['js/funnel.js']
    'og_image'=> '/assets/img/og-image.jpg',
    'admin'   => false,
];
$canonical = abs_url($page['path']);
?>
<!DOCTYPE html>
<html lang="<?= e(cfg('site.lang')) ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($page['title']) ?></title>
  <meta name="description" content="<?= e($page['description']) ?>">
<?php if ($page['noindex']): ?>
  <meta name="robots" content="noindex, follow">
<?php else: ?>
  <link rel="canonical" href="<?= e($canonical) ?>">
<?php endif; ?>
  <meta name="theme-color" content="#0b1d33">

  <!-- Open Graph / Social Media Vorschau -->
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="<?= e(cfg('site.name')) ?>">
  <meta property="og:locale" content="<?= e(cfg('site.locale')) ?>">
  <meta property="og:title" content="<?= e($page['title']) ?>">
  <meta property="og:description" content="<?= e($page['description']) ?>">
  <meta property="og:url" content="<?= e($canonical) ?>">
  <meta property="og:image" content="<?= e(abs_url($page['og_image'])) ?>">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">
  <meta name="twitter:card" content="summary_large_image">

  <!-- Icons -->
  <link rel="icon" href="/favicon.ico" sizes="32x32">
  <link rel="icon" href="/assets/icons/favicon-64.png" type="image/png" sizes="64x64">
  <link rel="apple-touch-icon" href="/assets/icons/apple-touch-icon.png">
<?php if ($page['admin']): ?>
  <!-- Eigene App-Beschreibung: "Zum Startbildschirm" öffnet direkt die Verwaltung -->
  <link rel="manifest" href="/verwaltung.webmanifest">
  <meta name="apple-mobile-web-app-title" content="Ku-Le Admin">
<?php else: ?>
  <link rel="manifest" href="/site.webmanifest">
<?php endif; ?>

  <!-- Schrift + Styles (alles lokal, keine externen Server) -->
  <link rel="preload" href="/assets/fonts/josefin-sans/josefin-sans-latin.woff2" as="font" type="font/woff2" crossorigin>
<?php if ($page['preload']): ?>
  <link rel="preload" as="image" href="<?= e($page['preload']['src']) ?>" imagesrcset="<?= e($page['preload']['srcset']) ?>" imagesizes="100vw" fetchpriority="high">
<?php endif; ?>
  <link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
  <script src="<?= e(asset('js/main.js')) ?>" defer></script>
<?php foreach ($page['scripts'] as $script): ?>
  <script src="<?= e(asset($script)) ?>" defer></script>
<?php endforeach; ?>

  <!-- Strukturierte Daten (Schema.org) -->
  <?= json_ld(schema_business()) ?>
<?php foreach ($page['schema'] as $schema): ?>
  <?= json_ld($schema) ?>
<?php endforeach; ?>
</head>
<body<?= $page['admin'] ? ' class="is-admin"' : '' ?>>
  <a class="skip-link" href="#inhalt">Zum Inhalt springen</a>
<?php require __DIR__ . '/header.php'; ?>
