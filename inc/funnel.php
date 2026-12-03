<?php
/**
 * Ankauf-Funnel: Auswahl-Kacheln an EINER Stelle.
 * Wird von ankauf.php (Anzeige) und send.php (Prüfung + Mail-Text) gelesen.
 *
 * Pro Gruppe: Frage, Icon-Kacheln [Wert => [Beschriftung, Icon]].
 * Neue Kachel = hier eine Zeile ergänzen, fertig.
 */

return [
    'fahrzeugart' => [
        'question' => 'Was möchten Sie verkaufen?',
        'label'    => 'Fahrzeugart',
        'options'  => [
            'auto'         => ['Auto', 'car'],
            'nutzfahrzeug' => ['Nutzfahrzeug', 'truck'],
            'motorrad'     => ['Motorrad / Moped', 'scooter'],
            'landmaschine' => ['Landmaschine', 'tractor'],
            'sonstiges'    => ['Sonstiges', 'more'],
        ],
    ],
    'zustand' => [
        'question' => 'In welchem Zustand ist das Fahrzeug?',
        'label'    => 'Zustand',
        'options'  => [
            'gut'      => ['Fahrbereit, guter Zustand', 'badge'],
            'maengel'  => ['Fahrbereit mit Mängeln', 'wrench'],
            'unfall'   => ['Unfallschaden', 'cone'],
            'defekt'   => ['Defekt / nicht fahrbereit', 'warning'],
        ],
    ],
    'pickerl' => [
        'question' => 'Hat das Fahrzeug ein gültiges Pickerl?',
        'label'    => 'Pickerl (§57a)',
        'options'  => [
            'ja'        => ['Ja', 'check'],
            'nein'      => ['Nein / abgelaufen', 'x-circle'],
            'unbekannt' => ['Weiß ich nicht', 'question'],
        ],
    ],
    'baujahr' => [
        'question' => 'Baujahr',
        'label'    => 'Baujahr',
        'compact'  => true,
        'options'  => [
            'vor-2005'  => ['vor 2005', 'calendar'],
            '2005-2012' => ['2005 – 2012', 'calendar'],
            '2013-2018' => ['2013 – 2018', 'calendar'],
            '2019-2022' => ['2019 – 2022', 'calendar'],
            'ab-2023'   => ['ab 2023', 'calendar'],
        ],
    ],
    'kmstand' => [
        'question' => 'Kilometerstand',
        'label'    => 'Kilometerstand',
        'compact'  => true,
        // Bei Landmaschinen nicht gefragt (dort zählen Betriebsstunden → Anmerkungen)
        'skip_if'  => ['fahrzeugart' => 'landmaschine'],
        'options'  => [
            'bis-50'    => ['bis 50.000 km', 'speedometer'],
            '50-100'    => ['50.000 – 100.000 km', 'speedometer'],
            '100-150'   => ['100.000 – 150.000 km', 'speedometer'],
            '150-200'   => ['150.000 – 200.000 km', 'speedometer'],
            'ueber-200' => ['über 200.000 km', 'speedometer'],
        ],
    ],
];
