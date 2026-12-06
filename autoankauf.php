<?php
/** Übersicht der Ortsseiten: /autoankauf  (Inhalte: inc/orte.php) */
require __DIR__ . '/inc/init.php';
require __DIR__ . '/inc/orte.php';

$heroSrcset = '/assets/img/hero/ankauf-640.webp 640w, /assets/img/hero/ankauf-1024.webp 1024w, /assets/img/hero/ankauf-1280.webp 1280w';

$page = [
    'title'       => 'Autoankauf im Bezirk Kufstein & Tiroler Unterland | Ku-Le Cars',
    'description' => 'Ku-Le Cars kauft Autos, Nutzfahrzeuge, Motorräder und Landmaschinen in Kufstein, Wörgl, Kirchbichl, Ebbs, Söll, Kundl, Kramsach, Thiersee und Umgebung – mit kostenloser Abholung.',
    'path'        => '/autoankauf',
    'nav'         => 'ankauf',
    'preload'     => ['src' => '/assets/img/hero/ankauf-1280.webp', 'srcset' => $heroSrcset],
    'schema'      => [
        [
            '@context'        => 'https://schema.org',
            '@type'           => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Start', 'item' => abs_url('/')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Autoankauf in der Region', 'item' => abs_url('/autoankauf')],
            ],
        ],
        [
            '@context'        => 'https://schema.org',
            '@type'           => 'ItemList',
            'itemListElement' => array_map(fn (string $slug, int $i): array => [
                '@type'    => 'ListItem',
                'position' => $i + 1,
                'url'      => abs_url(ort_url($slug)),
                'name'     => 'Autoankauf ' . ORTE[$slug]['name'],
            ], array_keys(ORTE), array_keys(array_keys(ORTE))),
        ],
    ],
];

require __DIR__ . '/partials/head.php';
?>

<main id="inhalt" tabindex="-1">

  <section class="hero hero--small">
    <img class="hero__img" src="/assets/img/hero/ankauf-1280.webp" srcset="<?= e($heroSrcset) ?>" sizes="100vw"
         width="1280" height="854" alt="" fetchpriority="high">
    <div class="container">
      <div class="hero__content">
        <span class="eyebrow">Unser Einzugsgebiet</span>
        <h1>Autoankauf im Bezirk Kufstein</h1>
        <p class="hero__lead">
          Von Kufstein aus kaufen wir Fahrzeuge im ganzen Tiroler Unterland an – und holen sie kostenlos bei Ihnen ab.
          Auch außerhalb der Region? Kein Problem: Wir holen in ganz Österreich ab.
        </p>
      </div>
    </div>
  </section>

  <section class="section section--soft">
    <div class="container">
      <h2 class="visually-hidden">Orte</h2>
      <div class="grid grid--3">
<?php foreach (ORTE as $slug => $ort): ?>
        <a class="card card--link" href="<?= e(ort_url($slug)) ?>">
          <div class="card__icon"><?= icon('pin') ?></div>
          <h3>Autoankauf <?= e($ort['name']) ?></h3>
          <p><?= $ort['km'] ? 'ca. ' . $ort['km'] . ' km von Kufstein' : 'Unser Standort' ?><?= count($ort['orte']) > 1 ? ' · auch ' . e(implode(', ', array_slice($ort['orte'], 1))) : '' ?></p>
          <span class="card__more">Mehr erfahren <?= icon('arrow-right') ?></span>
        </a>
<?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <div class="cta-band" data-reveal>
        <div>
          <h2>Ihr Ort ist nicht dabei?</h2>
          <p>Wir kaufen Fahrzeuge in ganz Österreich an – die Abholung ist überall kostenlos.</p>
        </div>
        <div class="btn-row">
          <a class="btn btn--whatsapp" href="<?= e(whatsapp_url('Hallo Ku-Le Cars, ich möchte mein Fahrzeug verkaufen.')) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> WhatsApp</a>
          <a class="btn btn--ghost" href="/ankauf">Angebot anfragen <?= icon('arrow-right') ?></a>
        </div>
      </div>
    </div>
  </section>

</main>

<?php require __DIR__ . '/partials/footer.php'; ?>
