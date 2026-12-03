<?php
require __DIR__ . '/inc/init.php';
require __DIR__ . '/inc/fahrzeuge.php';

$all = vehicles_listed();

// Filter per Link: /fahrzeuge?art=landmaschine
$filter = (string) ($_GET['art'] ?? '');
if (!isset(VEHICLE_TYPES[$filter])) {
    $filter = '';
}
$vehicles = $filter ? array_filter($all, fn(array $v): bool => $v['art'] === $filter) : $all;

// Nur Filter anzeigen, für die es auch Fahrzeuge gibt
$counts = array_count_values(array_column($all, 'art'));

$heroSrcset = '/assets/img/hero/fahrzeuge-640.webp 640w, /assets/img/hero/fahrzeuge-1024.webp 1024w, /assets/img/hero/fahrzeuge-1280.webp 1280w';

$itemList = [];
foreach (array_values($all) as $i => $v) {
    $itemList[] = ['@type' => 'ListItem', 'position' => $i + 1, 'url' => abs_url(vehicle_url($v)), 'name' => $v['titel']];
}

$page = [
    'title'       => 'Gebrauchtwagen & Fahrzeuge kaufen in Kufstein | Ku-Le Cars',
    'description' => 'Aktueller Fahrzeugbestand von Ku-Le Cars in Kufstein: Gebrauchtwagen, Nutzfahrzeuge, Motorräder und Landmaschinen. Jetzt anrufen oder per WhatsApp anfragen.',
    'path'        => '/fahrzeuge',
    'nav'         => 'fahrzeuge',
    'preload'     => ['src' => '/assets/img/hero/fahrzeuge-1280.webp', 'srcset' => $heroSrcset],
    'scripts'     => [],
    'schema'      => array_values(array_filter([
        [
            '@context'        => 'https://schema.org',
            '@type'           => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Start', 'item' => abs_url('/')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Fahrzeuge', 'item' => abs_url('/fahrzeuge')],
            ],
        ],
        $itemList ? ['@context' => 'https://schema.org', '@type' => 'ItemList', 'itemListElement' => $itemList] : null,
    ])),
];

require __DIR__ . '/partials/head.php';
?>

<main id="inhalt" tabindex="-1">

  <section class="hero hero--small">
    <img class="hero__img" src="/assets/img/hero/fahrzeuge-1280.webp" srcset="<?= e($heroSrcset) ?>" sizes="100vw"
         width="1280" height="854" alt="" fetchpriority="high">
    <div class="container">
      <div class="hero__content">
        <span class="eyebrow">Fahrzeugverkauf</span>
        <h1>Unsere Fahrzeuge</h1>
        <p class="hero__lead">
          Gebrauchtwagen, Nutzfahrzeuge, Motorräder und Landmaschinen – geprüft und fair bepreist.
          Besichtigung in Kufstein nach Vereinbarung.
        </p>
      </div>
    </div>
  </section>

  <section class="section section--soft">
    <div class="container">

<?php if (count($counts) > 1): ?>
      <nav class="filter" aria-label="Nach Fahrzeugart filtern">
        <a class="filter__item" href="/fahrzeuge"<?= $filter === '' ? ' aria-current="page"' : '' ?>>Alle <span><?= count($all) ?></span></a>
<?php foreach (VEHICLE_TYPES as $key => [$label, $iconName]): ?>
<?php if (!empty($counts[$key])): ?>
        <a class="filter__item" href="/fahrzeuge?art=<?= e($key) ?>"<?= $filter === $key ? ' aria-current="page"' : '' ?>><?= icon($iconName) ?> <?= e($label) ?> <span><?= $counts[$key] ?></span></a>
<?php endif; ?>
<?php endforeach; ?>
      </nav>
<?php endif; ?>

<?php if ($vehicles): ?>
      <h2 class="visually-hidden">Fahrzeuge im Bestand</h2>
      <div class="vehicle-grid">
<?php foreach ($vehicles as $v): ?>
<?php require __DIR__ . '/partials/fahrzeug-karte.php'; ?>
<?php endforeach; ?>
      </div>
<?php else: ?>
      <div class="empty-state">
        <div class="card__icon card__icon--lg"><?= icon('car') ?></div>
        <h2>Unser Bestand wechselt laufend</h2>
        <p>
          Gerade ist kein Fahrzeug online – oft sind Fahrzeuge aber schon da, bevor sie hier stehen.
          Sagen Sie uns, was Sie suchen, und wir melden uns, sobald etwas Passendes kommt.
        </p>
        <div class="btn-row btn-row--center">
          <a class="btn btn--whatsapp" href="<?= e(whatsapp_url('Hallo Ku-Le Cars, ich suche folgendes Fahrzeug: ')) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> Suchwunsch per WhatsApp</a>
          <a class="btn btn--primary" href="tel:<?= e(cfg('contact.phone')) ?>"><?= icon('phone') ?> Anrufen</a>
        </div>
      </div>
<?php endif; ?>

    </div>
  </section>

  <section class="section">
    <div class="container">
      <div class="cta-band" data-reveal>
        <div>
          <h2>Altes Fahrzeug abzugeben?</h2>
          <p>Wir nehmen Ihr bisheriges Fahrzeug gerne in Zahlung – oder kaufen es direkt an.</p>
        </div>
        <a class="btn btn--ghost" href="/ankauf">Fahrzeug bewerten lassen <?= icon('arrow-right') ?></a>
      </div>
    </div>
  </section>

</main>

<?php require __DIR__ . '/partials/footer.php'; ?>
