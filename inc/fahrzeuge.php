<?php
/**
 * Fahrzeugbestand: liest data/fahrzeuge.json.
 *
 * Pflege: über die Verwaltung unter /verwaltung (siehe inc/verwaltung.php).
 * Fotos liegen in assets/img/fahrzeuge/<id>/ – je Foto groß + "-640" (klein für Listen).
 * data/fahrzeuge.json und die Fotos sind NICHT im Git: sie entstehen am Server.
 */

declare(strict_types=1);

/** Fahrzeugarten für Filter + Anzeige (gleiche Schlüssel wie im Ankauf-Funnel). */
const VEHICLE_TYPES = [
    'auto'         => ['Autos', 'car'],
    'nutzfahrzeug' => ['Nutzfahrzeuge', 'truck'],
    'motorrad'     => ['Motorräder & Mopeds', 'scooter'],
    'landmaschine' => ['Landmaschinen', 'tractor'],
    'sonstiges'    => ['Sonstiges', 'more'],
];

const VEHICLE_STATUS = [
    'verfuegbar' => 'Verfügbar',
    'reserviert' => 'Reserviert',
    'verkauft'   => 'Verkauft',
    'entwurf'    => 'Entwurf (nicht online)',
];

/** Alle Fahrzeuge (Reihenfolge wie in der Datei = oben steht zuerst). */
function vehicles_all(): array
{
    static $cache = null;
    if ($cache !== null) {
        return $cache;
    }

    $file = dirname(__DIR__) . '/data/fahrzeuge.json';
    $list = is_file($file) ? json_decode((string) file_get_contents($file), true) : [];

    // Lokal (php -S): Beispiel-Fahrzeuge zeigen, solange noch keine echten eingetragen sind
    $demo = dirname(__DIR__) . '/dev/fahrzeuge.demo.json';
    if (!$list && PHP_SAPI === 'cli-server' && is_file($demo)) {
        $list = json_decode((string) file_get_contents($demo), true);
    }

    if (!is_array($list)) {
        error_log('fahrzeuge.json ist kein gültiges JSON');
        $list = [];
    }

    $cache = [];
    foreach ($list as $raw) {
        $vehicle = vehicle_normalize(is_array($raw) ? $raw : []);
        if ($vehicle) {
            $cache[$vehicle['id']] = $vehicle;
        }
    }
    return $cache;
}

/** Nur die Fahrzeuge, die in der Liste erscheinen (nicht verkauft, kein Entwurf). */
function vehicles_listed(): array
{
    return array_filter(vehicles_all(), fn(array $v): bool => !in_array($v['status'], ['verkauft', 'entwurf'], true));
}

/** Für die öffentliche Detailseite: Entwürfe gibt es (noch) nicht → 404. */
function vehicle_find(string $id): ?array
{
    $v = vehicles_all()[$id] ?? null;
    return $v && $v['status'] !== 'entwurf' ? $v : null;
}

/** Fehlende Felder auffüllen, ungültige Einträge (ohne id/titel) verwerfen. */
function vehicle_normalize(array $v): ?array
{
    $id = (string) ($v['id'] ?? '');
    if (!preg_match('/^[a-z0-9-]+$/', $id) || empty($v['titel'])) {
        return null;
    }

    $v += [
        'art' => 'auto', 'status' => 'verfuegbar', 'preis' => null, 'marke' => '', 'modell' => '',
        'erstzulassung' => '', 'km' => null, 'kraftstoff' => '', 'getriebe' => '', 'leistung_ps' => null,
        'farbe' => '', 'pickerl_bis' => '', 'betriebsstunden' => null, 'beschreibung' => '',
        'ausstattung' => [], 'bilder' => [],
    ];
    $v['id'] = $id;
    // Tippfehler in der JSON abfangen: Zahlen als Zahl, Texte als Text
    foreach (['preis', 'km', 'leistung_ps', 'betriebsstunden'] as $key) {
        $value = is_string($v[$key]) ? str_replace(['.', ' '], '', $v[$key]) : $v[$key];
        $v[$key] = is_numeric($value) ? (int) $value : null;
    }
    foreach (['titel', 'marke', 'modell', 'erstzulassung', 'kraftstoff', 'getriebe', 'farbe', 'pickerl_bis', 'beschreibung'] as $key) {
        $v[$key] = is_scalar($v[$key]) ? trim((string) $v[$key]) : '';
    }
    $v['ausstattung'] = array_values(array_filter(array_map('strval', (array) $v['ausstattung'])));
    if (!isset(VEHICLE_TYPES[$v['art']])) {
        $v['art'] = 'sonstiges';
    }
    if (!isset(VEHICLE_STATUS[$v['status']])) {
        $v['status'] = 'verfuegbar';
    }
    return $v;
}

function vehicle_url(array $v): string
{
    return '/fahrzeuge/' . $v['id'];
}

/**
 * Bilder mit URL + Größe (für width/height → kein Springen beim Laden).
 * thumb/srcset nutzen die kleine Version "<name>-640.webp", falls vorhanden.
 */
function vehicle_images(array $v): array
{
    $root = dirname(__DIR__);
    $images = [];
    foreach ((array) $v['bilder'] as $file) {
        $file = (string) $file;
        // "1.jpg" → im Ordner des Fahrzeugs, "/assets/…" → Pfad ab Webroot
        $path = str_starts_with($file, '/') ? $file : '/assets/img/fahrzeuge/' . $v['id'] . '/' . $file;
        if (str_contains($path, '..') || !is_file($root . $path)) {
            continue;
        }
        $size = @getimagesize($root . $path) ?: [1200, 900];
        $src = $path . '?v=' . filemtime($root . $path);

        $smallPath = (string) preg_replace('/\.(webp|jpe?g)$/', '-640.$1', $path);
        $thumb = $src;
        $srcset = '';
        if ($smallPath !== $path && is_file($root . $smallPath)) {
            $thumb = $smallPath . '?v=' . filemtime($root . $smallPath);
            $srcset = $thumb . ' 640w, ' . $src . ' ' . $size[0] . 'w';
        }

        $images[] = [
            'name'   => $file,
            'src'    => $src,
            'thumb'  => $thumb,
            'srcset' => $srcset,
            'abs'    => abs_url($path),
            'width'  => $size[0],
            'height' => $size[1],
        ];
    }
    return $images;
}

function format_price(?int $price): string
{
    return $price ? '€ ' . number_format($price, 0, ',', '.') . ',–' : 'Preis auf Anfrage';
}

function format_number(?int $n, string $unit): string
{
    return $n === null ? '' : number_format($n, 0, ',', '.') . ' ' . $unit;
}

/** Eckdaten als [Beschriftung => Wert] – leere Felder fallen weg. */
function vehicle_facts(array $v): array
{
    return array_filter([
        'Erstzulassung'   => $v['erstzulassung'],
        'Kilometerstand'  => format_number($v['km'], 'km'),
        'Betriebsstunden' => format_number($v['betriebsstunden'], 'h'),
        'Leistung'        => $v['leistung_ps'] ? $v['leistung_ps'] . ' PS (' . round($v['leistung_ps'] * 0.7355) . ' kW)' : '',
        'Kraftstoff'      => $v['kraftstoff'],
        'Getriebe'        => $v['getriebe'],
        'Farbe'           => $v['farbe'],
        'Pickerl bis'     => $v['pickerl_bis'],
    ], fn($value): bool => $value !== '' && $value !== null);
}

/** Schema.org Car/Vehicle mit Angebot – damit Google & KI das Fahrzeug verstehen. */
function schema_vehicle(array $v): array
{
    $schema = [
        '@context' => 'https://schema.org',
        '@type'    => $v['art'] === 'auto' ? 'Car' : 'Vehicle',
        'name'     => $v['titel'],
        'url'      => abs_url(vehicle_url($v)),
        'image'    => array_column(vehicle_images($v), 'abs'),
        'offers'   => [
            '@type'         => 'Offer',
            'priceCurrency' => 'EUR',
            'availability'  => $v['status'] === 'verkauft' ? 'https://schema.org/SoldOut' : 'https://schema.org/InStock',
            'itemCondition' => 'https://schema.org/UsedCondition',
            'seller'        => ['@id' => abs_url('/#organisation')],
        ],
    ];
    if ($v['preis']) {
        $schema['offers']['price'] = $v['preis'];
    }
    if ($v['marke']) {
        $schema['brand'] = ['@type' => 'Brand', 'name' => $v['marke']];
    }
    if ($v['modell']) {
        $schema['model'] = $v['modell'];
    }
    if ($v['km'] !== null) {
        $schema['mileageFromOdometer'] = ['@type' => 'QuantitativeValue', 'value' => $v['km'], 'unitCode' => 'KMT'];
    }
    if ($v['kraftstoff']) {
        $schema['fuelType'] = $v['kraftstoff'];
    }
    if ($v['getriebe']) {
        $schema['vehicleTransmission'] = $v['getriebe'];
    }
    if ($v['farbe']) {
        $schema['color'] = $v['farbe'];
    }
    if ($v['beschreibung']) {
        $schema['description'] = $v['beschreibung'];
    }
    return $schema;
}
