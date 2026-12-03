<?php
/**
 * Wird von jeder Seite als Erstes eingebunden.
 * Lädt die Konfiguration und stellt kleine Hilfsfunktionen bereit.
 * Kompatibel ab PHP 8.1.
 */

declare(strict_types=1);

date_default_timezone_set('Europe/Vienna');

$config = require __DIR__ . '/config.php';

require_once __DIR__ . '/../partials/icons.php';

/** HTML-sicher ausgeben (immer für Text aus Variablen verwenden). */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Wert aus der Konfiguration lesen, z. B. cfg('contact.phone'). */
function cfg(string $key): mixed
{
    global $config;
    $value = $config;
    foreach (explode('.', $key) as $part) {
        if (!is_array($value) || !array_key_exists($part, $value)) {
            return null;
        }
        $value = $value[$part];
    }
    return $value;
}

/** Absolute URL für Canonical, OG-Tags, Schema. */
function abs_url(string $path = '/'): string
{
    return cfg('site.url') . $path;
}

/** Asset-Pfad mit Cache-Busting (?v=Änderungszeit), damit Browser neue Versionen laden. */
function asset(string $path): string
{
    $file = __DIR__ . '/../assets/' . $path;
    $version = is_file($file) ? (string) filemtime($file) : '1';
    return '/assets/' . $path . '?v=' . $version;
}

/** WhatsApp-Link mit vorausgefülltem Text. */
function whatsapp_url(string $text = ''): string
{
    $url = 'https://wa.me/' . cfg('contact.whatsapp');
    return $text !== '' ? $url . '?text=' . rawurlencode($text) : $url;
}

/** Ausgabe als JSON-LD (für Schema.org). */
function json_ld(array $data): string
{
    $json = json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_HEX_TAG);
    return '<script type="application/ld+json">' . "\n" . $json . "\n" . '</script>';
}

/** Schema.org AutoDealer – die zentrale "Wer sind wir"-Angabe für Google & KI. */
function schema_business(): array
{
    $schema = [
        '@context'    => 'https://schema.org',
        '@type'       => 'AutoDealer',
        '@id'         => abs_url('/#organisation'),
        'name'        => cfg('site.name'),
        'legalName'   => cfg('company.legal_name'),
        'url'         => abs_url('/'),
        'logo'        => abs_url('/assets/img/brand/logo.jpg'),
        'image'       => abs_url('/assets/img/og-image.jpg'),
        'description' => 'Ku-Le Cars ist ein Autohändler in Kufstein (Tirol). Wir kaufen und verkaufen Autos, Nutzfahrzeuge, Mopeds, Motorräder und Landmaschinen – in jedem Zustand, mit kostenloser Abholung in ganz Österreich.',
        'telephone'   => cfg('contact.phone'),
        'email'       => cfg('contact.email'),
        'address'     => [
            '@type'           => 'PostalAddress',
            'streetAddress'   => cfg('address.street'),
            'postalCode'      => cfg('address.zip'),
            'addressLocality' => cfg('address.city'),
            'addressRegion'   => cfg('address.region'),
            'addressCountry'  => cfg('address.country'),
        ],
        'geo' => [
            '@type'     => 'GeoCoordinates',
            'latitude'  => cfg('address.lat'),
            'longitude' => cfg('address.lng'),
        ],
        'areaServed'  => ['@type' => 'Country', 'name' => 'Österreich'],
        'sameAs'      => array_values(array_filter(cfg('social') ?? [])),
        'founder'     => ['@type' => 'Person', 'name' => cfg('company.owner')],
    ];

    if (cfg('company.vat_id')) {
        $schema['vatID'] = cfg('company.vat_id');
    }

    return $schema;
}
