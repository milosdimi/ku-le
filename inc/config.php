<?php
/**
 * Zentrale Firmendaten – NUR HIER ändern, alle Seiten lesen von hier.
 * Werte mit null werden auf der Seite nicht angezeigt.
 */

return [
    'site' => [
        'url'    => 'https://www.ku-le.cc',   // ohne Slash am Ende
        'name'   => 'Ku-Le Cars',
        'lang'   => 'de-AT',
        'locale' => 'de_AT',
    ],

    'company' => [
        'legal_name'    => 'Ku-Le Cars Autohandel e.U.',
        'owner'         => 'Nikola Stojanovic',
        'legal_form'    => 'Einzelunternehmen (e.U.)',
        // TODO Milos: echte Daten eintragen (aus Firmenbuch / WKO), bis dahin null = wird nicht angezeigt
        'register_no'   => null,                 // z. B. 'FN 123456 x'
        'register_court'=> null,                 // für Kufstein: 'Landesgericht Innsbruck'
        'vat_id'        => null,                 // z. B. 'ATU12345678'
        'chamber'       => 'Wirtschaftskammer Tirol',
        'trade'         => null,                 // Gewerbewortlaut laut GISA, z. B. 'Handelsgewerbe'
        'authority'     => 'Bezirkshauptmannschaft Kufstein',
    ],

    'contact' => [
        'phone'         => '+436767575687',      // für Links (tel:, wa.me)
        'phone_display' => '+43 676 7575687',    // für die Anzeige (gleich wie bei Google/Facebook!)
        'email'         => 'info@ku-le.cc',
        'whatsapp'      => '436767575687',       // ohne +, für wa.me
    ],

    'address' => [
        'street'  => 'Münchner Str. 21',
        'zip'     => '6330',
        'city'    => 'Kufstein',
        'region'  => 'Tirol',
        'country' => 'AT',
        'lat'     => 47.5881,
        'lng'     => 12.1632,
        'maps_url'=> 'https://www.google.com/maps/dir/?api=1&destination=M%C3%BCnchner+Str.+21,+6330+Kufstein',
    ],

    // TODO Milos: Öffnungszeiten vom Kunden. null = "Termin nach Vereinbarung"
    // Format: ['Mo-Fr' => '09:00-18:00', 'Sa' => '09:00-13:00']
    'opening_hours' => null,

    'social' => [
        // TODO: wenn vorhanden, geschäftliche Seiten statt privater Profile
        'facebook'  => 'https://www.facebook.com/nikola.stojanovic.332',
        'instagram' => 'https://www.instagram.com/nikol8098/',
    ],

    'mail' => [
        'to'      => 'info@ku-le.cc',            // Empfänger der Formular-Anfragen
        'from'    => 'web@ku-le.cc',             // Absender (Domain muss ku-le.cc sein, sonst Spam)
    ],

    // Für die Datenschutzerklärung. Bei Umzug ins EU-Rechenzentrum: 'region' => 'eu'
    'hosting' => [
        'provider' => 'Namecheap, Inc. (USA)',
        'region'   => 'us',                      // 'us' = Phoenix (USA), 'eu' = Amsterdam (Niederlande)
    ],

    // Wie lange Anfragen aufbewahrt werden (Datenschutzerklärung) – mit Nikola abgestimmt halten
    'retention' => [
        'inquiry_months' => 6,                   // Anfragen ohne Geschäftsabschluss
        'contract_years' => 7,                   // Unterlagen zu Kauf/Verkauf (§ 132 BAO)
    ],
];
