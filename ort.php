<?php
/** Ortsseite "Autoankauf <Ort>": /autoankauf/<slug> (Umleitung in .htaccess bzw. dev/router.php). Inhalte: inc/orte.php */
require __DIR__ . '/inc/init.php';
require __DIR__ . '/inc/orte.php';

$ort = ort_find((string) ($_GET['ort'] ?? ''));
if (!$ort) {
    require __DIR__ . '/404.php';
    exit;
}

$name = $ort['name'];
$url = abs_url(ort_url($ort['slug']));
$faq = ort_faq($ort);
$heroSrcset = '/assets/img/hero/ankauf-640.webp 640w, /assets/img/hero/ankauf-1024.webp 1024w, /assets/img/hero/ankauf-1280.webp 1280w';
$waText = "Hallo Ku-Le Cars, ich möchte mein Fahrzeug in {$name} verkaufen.";

$cards = $ort['fokus'];
foreach (array_keys(ORT_CARDS) as $key) {
    if (!in_array($key, $cards, true)) {
        $cards[] = $key;
    }
}

$page = [
    // Kurz halten: Google zeigt ca. 60 Zeichen Titel / 155 Zeichen Beschreibung
    'title'       => "Autoankauf {$name}" . (strlen($name) <= 20 ? ' – kostenlose Abholung' : '') . ' | Ku-Le Cars',
    'description' => "Fahrzeug in {$name} verkaufen: faires Angebot für Auto, Motorrad, Transporter oder Traktor – jeder Zustand, kostenlose Abholung. Jetzt anfragen.",
    'path'        => ort_url($ort['slug']),
    'nav'         => 'ankauf',
    'preload'     => ['src' => '/assets/img/hero/ankauf-1280.webp', 'srcset' => $heroSrcset],
    'schema'      => [
        [
            '@context'    => 'https://schema.org',
            '@type'       => 'Service',
            'name'        => "Fahrzeugankauf in {$name}",
            'serviceType' => 'Fahrzeugankauf',
            'url'         => $url,
            'description' => $ort['intro'],
            'provider'    => ['@id' => abs_url('/#organisation')],
            'areaServed'  => array_map(fn (string $o): array => [
                '@type'           => 'City',
                'name'            => $o,
                'containedInPlace' => ['@type' => 'AdministrativeArea', 'name' => 'Bezirk Kufstein, Tirol'],
            ], $ort['orte']),
        ],
        [
            '@context'   => 'https://schema.org',
            '@type'      => 'FAQPage',
            'mainEntity' => array_map(fn (array $qa): array => [
                '@type'          => 'Question',
                'name'           => $qa[0],
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $qa[1]],
            ], $faq),
        ],
        [
            '@context'        => 'https://schema.org',
            '@type'           => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Start', 'item' => abs_url('/')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Autoankauf in der Region', 'item' => abs_url('/autoankauf')],
                ['@type' => 'ListItem', 'position' => 3, 'name' => "Autoankauf {$name}", 'item' => $url],
            ],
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
        <nav class="breadcrumb" aria-label="Brotkrümelnavigation">
          <a href="/">Start</a> <span aria-hidden="true">/</span>
          <a href="/autoankauf">Region</a> <span aria-hidden="true">/</span>
          <span aria-current="page"><?= e($name) ?></span>
        </nav>
        <span class="eyebrow">Fahrzeugankauf <?= $ort['km'] ? 'in der Region Kufstein' : 'vor Ort' ?></span>
        <h1>Autoankauf in <?= e($name) ?></h1>
        <p class="hero__lead"><?= e($ort['intro']) ?></p>
        <div class="btn-row">
          <a class="btn btn--primary" href="/ankauf">Angebot anfragen <?= icon('arrow-right') ?></a>
          <a class="btn btn--whatsapp" href="<?= e(whatsapp_url($waText)) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> WhatsApp</a>
        </div>
        <ul class="hero__facts">
          <li><?= icon('route') ?> Kostenlose Abholung in <?= e($name) ?></li>
          <li><?= icon('check') ?> Jeder Zustand, mit oder ohne Pickerl</li>
<?php if ($ort['km']): ?>
          <li><?= icon('pin') ?> ca. <?= $ort['km'] ?> km / <?= e($ort['min']) ?> Min. von Kufstein</li>
<?php else: ?>
          <li><?= icon('pin') ?> <?= e(cfg('address.street')) ?>, <?= e(cfg('address.city')) ?></li>
<?php endif; ?>
        </ul>
      </div>
    </div>
  </section>

  <section class="section">
    <div class="container grid grid--2 grid--top">
      <div class="prose">
        <h2>Ihr Fahrzeug in <?= e($name) ?> verkaufen</h2>
<?php foreach ($ort['lokal'] as $paragraph): ?>
        <p><?= e($paragraph) ?></p>
<?php endforeach; ?>
      </div>
      <div class="card ort-box">
        <h3><?= icon('pin') ?> Wir kommen zu Ihnen</h3>
        <ul class="check-list">
<?php foreach ($ort['orte'] as $o): ?>
          <li><?= icon('check') ?> Abholung in <?= e($o) ?></li>
<?php endforeach; ?>
        </ul>
        <p class="ort-box__note">
<?php if ($ort['km']): ?>
          Oder Sie kommen vorbei: <?= e(cfg('address.street')) ?>, <?= e(cfg('address.zip')) ?> <?= e(cfg('address.city')) ?> –
          rund <?= $ort['km'] ?> km bzw. <?= e($ort['min']) ?> Minuten von <?= e($ort['orte'][0]) ?>.
<?php else: ?>
          Unser Standort: <?= e(cfg('address.street')) ?>, <?= e(cfg('address.zip')) ?> <?= e(cfg('address.city')) ?>.
          Besichtigung &amp; Termine nach Vereinbarung.
<?php endif; ?>
        </p>
        <div class="btn-row">
          <a class="btn btn--primary btn--sm" href="tel:<?= e(cfg('contact.phone')) ?>"><?= icon('phone') ?> <?= e(cfg('contact.phone_display')) ?></a>
          <a class="btn btn--light btn--sm" href="<?= e(cfg('address.maps_url')) ?>" target="_blank" rel="noopener"><?= icon('route') ?> Route</a>
        </div>
      </div>
    </div>
  </section>

  <section class="section section--soft">
    <div class="container">
      <div class="section-head" data-reveal>
        <span class="eyebrow">Was wir ankaufen</span>
        <h2>Wir kaufen in <?= e($name) ?> (fast) alles mit Motor</h2>
      </div>
      <div class="grid grid--3">
<?php foreach ($cards as $key): [$title, $iconName, $text, $href] = ORT_CARDS[$key]; ?>
        <a class="card card--link" href="<?= e($href) ?>" data-reveal>
          <div class="card__icon"><?= icon($iconName) ?></div>
          <h3><?= e($title) ?></h3>
          <p><?= e($text) ?></p>
          <span class="card__more">Angebot anfragen <?= icon('arrow-right') ?></span>
        </a>
<?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <div class="section-head" data-reveal>
        <span class="eyebrow">So einfach geht's</span>
        <h2>In 3 Schritten verkauft</h2>
      </div>
      <ol class="steps grid grid--3">
        <li class="step" data-reveal>
          <h3>Fahrzeugdaten senden</h3>
          <p>Über das Ankauf-Formular, per WhatsApp (gerne mit Fotos) oder telefonisch.</p>
        </li>
        <li class="step" data-reveal>
          <h3>Angebot erhalten</h3>
          <p>Wir prüfen Ihre Angaben und melden uns schnell mit einem fairen Angebot.</p>
        </li>
        <li class="step" data-reveal>
          <h3>Abholung in <?= e($name) ?></h3>
          <p>Wir holen Ihr Fahrzeug kostenlos ab und kümmern uns um die Abwicklung.</p>
        </li>
      </ol>
    </div>
  </section>

  <section class="section section--soft" id="faq">
    <div class="container">
      <div class="section-head" data-reveal>
        <span class="eyebrow">Häufige Fragen</span>
        <h2>Fragen zum Autoankauf in <?= e($name) ?></h2>
      </div>
      <div class="faq">
<?php foreach ($faq as [$q, $a]): ?>
        <details>
          <summary><?= e($q) ?> <?= icon('chevron-down') ?></summary>
          <div class="faq__answer"><p><?= e($a) ?></p></div>
        </details>
<?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <div class="cta-band" data-reveal>
        <div>
          <h2>Was ist Ihr Fahrzeug wert?</h2>
          <p>Unverbindlich und kostenlos anfragen – wir melden uns schnell.</p>
        </div>
        <div class="btn-row">
          <a class="btn btn--whatsapp" href="<?= e(whatsapp_url($waText)) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> WhatsApp</a>
          <a class="btn btn--ghost" href="/ankauf">Zum Formular <?= icon('arrow-right') ?></a>
        </div>
      </div>

      <nav class="ort-links" aria-label="Autoankauf in der Nähe">
        <h2>Auch in der Nähe</h2>
        <ul>
<?php foreach ($ort['nachbarn'] as $slug): if (!isset(ORTE[$slug])) continue; ?>
          <li><a href="<?= e(ort_url($slug)) ?>">Autoankauf <?= e(ORTE[$slug]['name']) ?></a></li>
<?php endforeach; ?>
          <li><a href="/autoankauf">Alle Orte</a></li>
        </ul>
      </nav>
    </div>
  </section>

</main>

<?php require __DIR__ . '/partials/footer.php'; ?>
