<?php
/**
 * Ortsseiten "Autoankauf <Ort>" → /autoankauf/<slug>  (Übersicht: /autoankauf)
 *
 * Jeder Ort braucht EIGENEN Text – reine Kopien mit getauschtem Ortsnamen wertet Google ab.
 * Entfernungen/Fahrzeiten = ungefähre Straßenwerte ab Münchner Str. 21, Kufstein.
 *
 * Neuer Ort: einen Eintrag ergänzen (Reihenfolge = Reihenfolge in Übersicht + Footer).
 *   name      – Anzeige, z. B. "Wörgl" oder "Söll, Scheffau & Ellmau"
 *   orte      – einzelne Gemeinden (für Schema.org areaServed + Text)
 *   km/min    – Entfernung + Fahrzeit ab Kufstein (null = Kufstein selbst)
 *   intro     – 1–2 Sätze oben
 *   lokal     – Absätze "Autoankauf in …" (eigener Inhalt!)
 *   fokus     – Fahrzeugarten, die zuerst gezeigt werden (Schlüssel aus ORT_CARDS)
 *   faq       – eigene Fragen (die allgemeinen kommen automatisch dazu)
 *   nachbarn  – Slugs der Nachbar-Seiten
 */

declare(strict_types=1);

/** Fahrzeugarten-Karten: Schlüssel => [Titel, Icon, Text, Link] */
const ORT_CARDS = [
    'auto'         => ['Pkw & Kombis', 'car', 'Kleinwagen, Familienautos, SUVs – auch mit hohem Kilometerstand.', '/ankauf?art=auto'],
    'nutzfahrzeug' => ['Nutzfahrzeuge', 'truck', 'Transporter, Kastenwagen und Pritschen von Handwerk und Gewerbe.', '/ankauf?art=nutzfahrzeug'],
    'motorrad'     => ['Mopeds & Motorräder', 'scooter', 'Vom Roller bis zum Motorrad – fahrbereit oder reparaturbedürftig.', '/ankauf?art=motorrad'],
    'landmaschine' => ['Landmaschinen', 'tractor', 'Traktoren, Anhänger und landwirtschaftliche Maschinen.', '/ankauf?art=landmaschine'],
    'unfall'       => ['Unfallfahrzeuge', 'cone', 'Mit Unfallschaden, Motorschaden oder ohne Pickerl.', '/ankauf?zustand=unfall'],
];

const ORTE = [
    'kufstein' => [
        'name'     => 'Kufstein',
        'orte'     => ['Kufstein'],
        'km'       => null,
        'min'      => null,
        'intro'    => 'Sie möchten Ihr Auto in Kufstein verkaufen? Wir sitzen direkt in der Stadt – in der Münchner Straße 21. Kürzer geht der Weg nicht.',
        'lokal'    => [
            'Als Kufsteiner Betrieb kennen wir die Stadt und ihre Ortsteile – von Zell und Sparchen bis Endach und Weissach. Sie können Ihr Fahrzeug nach kurzer Absprache einfach bei uns vorbeibringen, wir sehen es uns gemeinsam an und Sie bekommen direkt ein Angebot.',
            'Lieber nicht selbst fahren? Dann holen wir Ihr Auto ab – vor Ihrer Haustür, aus der Tiefgarage oder vom Firmenparkplatz. Auch Fahrzeuge, die nicht mehr anspringen oder kein Pickerl mehr haben, sind kein Problem.',
        ],
        'fokus'    => ['auto', 'motorrad', 'nutzfahrzeug', 'unfall'],
        'faq'      => [
            ['Kann ich mein Auto direkt bei Ihnen in Kufstein vorbeibringen?', 'Ja. Rufen Sie kurz an oder schreiben Sie per WhatsApp, damit wir einen Termin ausmachen – dann sehen wir uns das Fahrzeug in der Münchner Straße 21 gemeinsam an.'],
            ['Holen Sie Fahrzeuge auch innerhalb von Kufstein ab?', 'Ja, kostenlos – egal ob in der Innenstadt, in Zell, Sparchen oder Endach. Auch nicht fahrbereite Fahrzeuge holen wir ab.'],
        ],
        'nachbarn' => ['ebbs-niederndorf', 'thiersee-langkampfen', 'kirchbichl', 'woergl'],
    ],

    'woergl' => [
        'name'     => 'Wörgl',
        'orte'     => ['Wörgl'],
        'km'       => 15,
        'min'      => '15–20',
        'intro'    => 'Auto verkaufen in Wörgl – ohne Inserat, ohne Besichtigungstermine mit Fremden. Wir kaufen Ihr Fahrzeug direkt an und holen es kostenlos in Wörgl ab.',
        'lokal'    => [
            'Wörgl ist der Verkehrsknoten im Unterinntal: Autobahn, Bahn und die Straße ins Brixental treffen hier zusammen. Entsprechend viele Pendlerautos, Firmenwagen und Transporter sind unterwegs – und genau die kaufen wir gerne an, auch mit vielen Kilometern.',
            'Von unserem Standort in Kufstein sind es nur rund 15 Kilometer nach Wörgl. Wir kommen zu Ihnen nach Hause, zum Arbeitsplatz oder zur Werkstatt, in der Ihr Auto gerade steht. Sie können aber auch gerne bei uns in Kufstein vorbeikommen.',
        ],
        'fokus'    => ['auto', 'nutzfahrzeug', 'unfall', 'motorrad'],
        'faq'      => [
            ['Holen Sie mein Auto auch in Wörgl ab?', 'Ja, kostenlos. Wörgl liegt rund 15 Kilometer von unserem Standort in Kufstein entfernt – wir holen Ihr Fahrzeug dort ab, wo es steht.'],
            ['Kaufen Sie auch Firmenfahrzeuge und Transporter aus Wörgl?', 'Ja. Wir kaufen Transporter, Kastenwagen und Pritschen von Handwerks- und Gewerbebetrieben – einzeln oder mehrere Fahrzeuge auf einmal.'],
        ],
        'nachbarn' => ['kirchbichl', 'kundl-radfeld', 'soell-scheffau-ellmau', 'kufstein'],
    ],

    'kirchbichl' => [
        'name'     => 'Kirchbichl',
        'orte'     => ['Kirchbichl'],
        'km'       => 11,
        'min'      => '15',
        'intro'    => 'Sie wollen Ihr Fahrzeug in Kirchbichl verkaufen? Wir sind in einer Viertelstunde bei Ihnen – und die Abholung kostet Sie nichts.',
        'lokal'    => [
            'Kirchbichl liegt genau zwischen Kufstein und Wörgl, direkt am Inn. Für uns ist das praktisch um die Ecke: Ein Anruf oder eine WhatsApp mit ein paar Fotos genügt, und wir melden uns mit einem Angebot.',
            'Ob Familienauto, Zweitwagen, der lange in der Garage stand, oder das alte Moped vom Dachboden – wir kaufen Fahrzeuge in jedem Zustand. Auch wenn das Pickerl abgelaufen ist oder eine Reparatur ansteht, nennen wir Ihnen einen fairen Preis.',
        ],
        'fokus'    => ['auto', 'motorrad', 'unfall', 'landmaschine'],
        'faq'      => [
            ['Wie weit ist Kirchbichl von Ihnen entfernt?', 'Rund 11 Kilometer, das sind etwa 15 Minuten Fahrt von unserem Standort in der Münchner Straße 21 in Kufstein.'],
            ['Kaufen Sie auch Autos, die lange gestanden sind?', 'Ja. Auch Fahrzeuge, die monate- oder jahrelang abgestellt waren, kaufen wir an – mit oder ohne Pickerl, auch wenn sie nicht mehr anspringen.'],
        ],
        'nachbarn' => ['woergl', 'kufstein', 'thiersee-langkampfen', 'kundl-radfeld'],
    ],

    'ebbs-niederndorf' => [
        'name'     => 'Ebbs & Niederndorf',
        'orte'     => ['Ebbs', 'Niederndorf', 'Erl', 'Niederndorferberg'],
        'km'       => 6,
        'min'      => '10–15',
        'intro'    => 'Autoankauf in Ebbs, Niederndorf und Erl: Wir kaufen Ihr Auto, Motorrad oder Ihren Traktor und holen das Fahrzeug kostenlos bei Ihnen ab.',
        'lokal'    => [
            'Ebbs, Niederndorf und Erl liegen nördlich von Kufstein im Inntal, direkt an der Grenze zu Bayern. Viele hier pendeln über die Grenze und fahren entsprechend viele Kilometer – für uns kein Grund für einen schlechten Preis.',
            'In den Gemeinden wird auch viel Landwirtschaft betrieben. Deshalb kaufen wir nicht nur Autos und Motorräder, sondern auch Traktoren, Anhänger und landwirtschaftliche Maschinen an. Ebbs ist nur rund 6 Kilometer von uns entfernt, Niederndorf und Erl etwa 10 bis 13 Kilometer.',
        ],
        'fokus'    => ['auto', 'landmaschine', 'motorrad', 'nutzfahrzeug'],
        'faq'      => [
            ['Holen Sie auch in Erl und am Niederndorferberg ab?', 'Ja. Wir holen Fahrzeuge in Ebbs, Niederndorf, Erl und am Niederndorferberg kostenlos ab – auch von Höfen mit schmaler Zufahrt, das besprechen wir vorher kurz am Telefon.'],
            ['Kaufen Sie auch Traktoren und Landmaschinen?', 'Ja. Wir kaufen Traktoren, Anhänger und landwirtschaftliche Maschinen an – auch ältere Modelle und Maschinen mit vielen Betriebsstunden.'],
        ],
        'nachbarn' => ['kufstein', 'thiersee-langkampfen', 'kirchbichl', 'soell-scheffau-ellmau'],
    ],

    'soell-scheffau-ellmau' => [
        'name'     => 'Söll, Scheffau & Ellmau',
        'orte'     => ['Söll', 'Scheffau am Wilden Kaiser', 'Ellmau', 'Going am Wilden Kaiser'],
        'km'       => 15,
        'min'      => '20–30',
        'intro'    => 'Fahrzeug verkaufen am Wilden Kaiser: Wir kaufen Autos, Nutzfahrzeuge und Landmaschinen in Söll, Scheffau und Ellmau – mit kostenloser Abholung.',
        'lokal'    => [
            'Am Wilden Kaiser leben viele Betriebe vom Tourismus und von der Landwirtschaft. Hier sind Allrad-Autos, Kleinbusse, Transporter und Traktoren gefragt – und genau diese Fahrzeuge kaufen wir gerne an, auch wenn sie im Winter einiges mitgemacht haben.',
            'Über den Eiberg sind es von Kufstein nach Söll rund 15 Kilometer, nach Scheffau etwa 20 und nach Ellmau rund 25 Kilometer. Für die Abholung kommen wir zu Ihnen – zum Hof, zum Hotel oder zur Ferienwohnung.',
        ],
        'fokus'    => ['nutzfahrzeug', 'landmaschine', 'auto', 'unfall'],
        'faq'      => [
            ['Kaufen Sie auch Kleinbusse und Fahrzeuge von Hotels und Pensionen?', 'Ja. Wir kaufen Kleinbusse, Transporter und Firmenautos aus Tourismusbetrieben – einzeln oder mehrere Fahrzeuge auf einmal.'],
            ['Holen Sie auch in Going und auf Höfen am Berg ab?', 'Ja, die Abholung ist kostenlos. Bei steilen oder schmalen Zufahrten klären wir vorher kurz am Telefon, wie wir am besten hinkommen.'],
        ],
        'nachbarn' => ['woergl', 'kufstein', 'kirchbichl', 'ebbs-niederndorf'],
    ],

    'kundl-radfeld' => [
        'name'     => 'Kundl & Radfeld',
        'orte'     => ['Kundl', 'Radfeld', 'Breitenbach am Inn', 'Angath'],
        'km'       => 23,
        'min'      => '20–25',
        'intro'    => 'Sie möchten Ihr Auto in Kundl oder Radfeld verkaufen? Schicken Sie uns ein paar Fotos – wir machen Ihnen ein Angebot und holen das Fahrzeug kostenlos ab.',
        'lokal'    => [
            'Kundl und Radfeld liegen im Unterinntal westlich von Wörgl, direkt an der Autobahn. Mit großen Arbeitgebern und viel Gewerbe in der Region sind hier viele Pendlerautos und Firmenfahrzeuge unterwegs – wir kaufen beides.',
            'Auch Breitenbach am Inn und Angath gehören für uns zum direkten Einzugsgebiet. Über die Autobahn sind wir in rund 20 Minuten bei Ihnen. Sie müssen nichts vorbereiten: Fahrzeugschein, Schlüssel und das Fahrzeug selbst – mehr braucht es für den Verkauf nicht.',
        ],
        'fokus'    => ['auto', 'nutzfahrzeug', 'motorrad', 'unfall'],
        'faq'      => [
            ['Was brauche ich, um mein Auto zu verkaufen?', 'Den Zulassungsschein, alle Schlüssel und Ihren Ausweis. Hilfreich sind außerdem das Serviceheft und das letzte §57a-Gutachten (Pickerl), falls vorhanden.'],
            ['Holen Sie auch in Breitenbach und Angath ab?', 'Ja. Wir holen Fahrzeuge in Kundl, Radfeld, Breitenbach am Inn und Angath kostenlos ab.'],
        ],
        'nachbarn' => ['woergl', 'kramsach-brixlegg-rattenberg', 'kirchbichl', 'kufstein'],
    ],

    'kramsach-brixlegg-rattenberg' => [
        'name'     => 'Kramsach, Brixlegg & Rattenberg',
        'orte'     => ['Kramsach', 'Brixlegg', 'Rattenberg', 'Reith im Alpbachtal'],
        'km'       => 30,
        'min'      => '25–30',
        'intro'    => 'Autoankauf am Eingang des Alpbachtals: Wir kaufen Ihr Fahrzeug in Kramsach, Brixlegg und Rattenberg an – unkompliziert und mit kostenloser Abholung.',
        'lokal'    => [
            'Kramsach, Brixlegg und Rattenberg liegen am Eingang des Alpbachtals – mit Rattenberg, der kleinsten Stadt Österreichs, mittendrin. Hier treffen Gewerbe, Tourismus und Landwirtschaft aufeinander, und entsprechend unterschiedlich sind die Fahrzeuge, die wir ankaufen: vom Kleinwagen über den Transporter bis zum Traktor.',
            'Bis zu uns nach Kufstein sind es rund 30 Kilometer. Den Weg müssen Sie aber nicht fahren – wir kommen zu Ihnen und holen das Fahrzeug kostenlos ab, auch in Reith im Alpbachtal.',
        ],
        'fokus'    => ['auto', 'landmaschine', 'nutzfahrzeug', 'motorrad'],
        'faq'      => [
            ['Lohnt sich die Abholung von Kramsach bis Kufstein für Sie?', 'Ja. Die Abholung ist für Sie kostenlos – egal ob in Kramsach, Brixlegg, Rattenberg oder Reith im Alpbachtal.'],
            ['Kaufen Sie auch Motorräder und Mopeds?', 'Ja. Vom Moped über den Roller bis zum Motorrad kaufen wir Zweiräder an – fahrbereit oder reparaturbedürftig.'],
        ],
        'nachbarn' => ['kundl-radfeld', 'woergl', 'kirchbichl', 'kufstein'],
    ],

    'thiersee-langkampfen' => [
        'name'     => 'Thiersee & Langkampfen',
        'orte'     => ['Thiersee', 'Langkampfen', 'Bad Häring', 'Schwoich'],
        'km'       => 8,
        'min'      => '10–15',
        'intro'    => 'Autoankauf in Thiersee, Langkampfen, Schwoich und Bad Häring – Ihre Nachbarn aus Kufstein kaufen Ihr Fahrzeug an und holen es kostenlos ab.',
        'lokal'    => [
            'Das Thierseetal mit Vorder- und Hinterthiersee und dem Landl ist ländlich geprägt. Neben Autos kaufen wir hier deshalb oft Traktoren, Anhänger und andere landwirtschaftliche Fahrzeuge an – auch ältere Maschinen, die nicht mehr gebraucht werden.',
            'Langkampfen mit Schaftenau, Schwoich und Bad Häring liegen auf der anderen Seite, zwischen Kufstein und Kirchbichl. Alle Orte sind nur rund 8 bis 12 Kilometer von uns entfernt – wir sind schnell bei Ihnen.',
        ],
        'fokus'    => ['landmaschine', 'auto', 'motorrad', 'nutzfahrzeug'],
        'faq'      => [
            ['Kaufen Sie auch alte Traktoren aus dem Thierseetal?', 'Ja. Wir kaufen Traktoren und landwirtschaftliche Maschinen in jedem Alter an – auch Oldtimer-Traktoren und Maschinen, die länger nicht gelaufen sind.'],
            ['Holen Sie auch im Landl und in Hinterthiersee ab?', 'Ja. Die Abholung ist im ganzen Thierseetal kostenlos, genauso in Langkampfen, Schwoich und Bad Häring.'],
        ],
        'nachbarn' => ['kufstein', 'kirchbichl', 'ebbs-niederndorf', 'woergl'],
    ],
];

/** Allgemeine Fragen, die auf jeder Ortsseite dazukommen ({ort} wird ersetzt). */
const ORT_FAQ_ALLGEMEIN = [
    ['Wie bekomme ich ein Angebot für mein Fahrzeug aus {ort}?', 'Am schnellsten über unser Ankauf-Formular oder per WhatsApp mit ein paar Fotos und den wichtigsten Daten (Marke, Modell, Baujahr, Kilometerstand). Sie können uns auch einfach anrufen – wir melden uns so schnell wie möglich mit einem fairen Angebot.'],
    ['Kaufen Sie auch Fahrzeuge ohne Pickerl oder mit Schaden?', 'Ja. Wir kaufen Fahrzeuge in jedem Zustand – mit oder ohne Pickerl, auch Unfallfahrzeuge und Autos mit Motor- oder Getriebeschaden.'],
];

function ort_find(string $slug): ?array
{
    return isset(ORTE[$slug]) ? ORTE[$slug] + ['slug' => $slug] : null;
}

function ort_url(string $slug): string
{
    return '/autoankauf/' . $slug;
}

/** Alle Fragen einer Ortsseite: eigene + allgemeine. */
function ort_faq(array $ort): array
{
    $general = array_map(
        fn (array $qa): array => [str_replace('{ort}', $ort['name'], $qa[0]), $qa[1]],
        ORT_FAQ_ALLGEMEIN
    );
    return array_merge($ort['faq'], $general);
}
