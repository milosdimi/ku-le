<?php
/** Detailseite eines Fahrzeugs: /fahrzeuge/<id> (Umleitung in .htaccess bzw. dev/router.php) */
require __DIR__ . '/inc/init.php';
require __DIR__ . '/inc/fahrzeuge.php';

$v = vehicle_find((string) ($_GET['id'] ?? ''));
if (!$v) {
    require __DIR__ . '/404.php';
    exit;
}

$images = vehicle_images($v);
$facts = vehicle_facts($v);
$sold = $v['status'] === 'verkauft';
$url = abs_url(vehicle_url($v));
$waText = "Hallo Ku-Le Cars, ich interessiere mich für: {$v['titel']} ({$url})";

$description = $v['titel'] . ' – ' . implode(', ', array_slice($facts, 0, 3)) . '. ' . format_price($v['preis'])
    . '. Jetzt bei Ku-Le Cars in Kufstein anfragen.';

$page = [
    'title'       => $v['titel'] . ' | Ku-Le Cars Kufstein',
    'description' => $description,
    'path'        => vehicle_url($v),
    'nav'         => 'fahrzeuge',
    'noindex'     => $sold,   // verkaufte Fahrzeuge bleiben erreichbar (geteilte Links), aber nicht in Google
    'scripts'     => $images ? ['js/galerie.js'] : [],
    'og_image'    => $images ? strtok($images[0]['src'], '?') : '/assets/img/og-image.jpg',
    'schema'      => [
        schema_vehicle($v),
        [
            '@context'        => 'https://schema.org',
            '@type'           => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Start', 'item' => abs_url('/')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Fahrzeuge', 'item' => abs_url('/fahrzeuge')],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $v['titel'], 'item' => $url],
            ],
        ],
    ],
];

require __DIR__ . '/partials/head.php';
?>

<main id="inhalt" tabindex="-1">

  <section class="vehicle-head">
    <div class="container">
      <nav class="breadcrumb" aria-label="Brotkrümelnavigation">
        <a href="/">Start</a> <span aria-hidden="true">/</span>
        <a href="/fahrzeuge">Fahrzeuge</a> <span aria-hidden="true">/</span>
        <span aria-current="page"><?= e($v['titel']) ?></span>
      </nav>
    </div>
  </section>

  <section class="section section--tight">
    <div class="container vehicle-detail">

<?php if ($images): ?>
      <div class="vehicle-detail__gallery">
        <div class="gallery" data-gallery>
          <div class="gallery__track" data-gallery-track tabindex="0" aria-label="Fotos – mit den Pfeiltasten blättern">
<?php foreach ($images as $i => $img): ?>
            <figure class="gallery__slide">
              <img src="<?= e($img['src']) ?>"<?php if ($img['srcset']): ?> srcset="<?= e($img['srcset']) ?>" sizes="(min-width: 960px) 760px, 100vw"<?php endif; ?> width="<?= $img['width'] ?>" height="<?= $img['height'] ?>"
                   alt="<?= e($v['titel']) ?> – Foto <?= $i + 1 ?>"<?= $i === 0 ? ' fetchpriority="high"' : ' loading="lazy"' ?> decoding="async">
            </figure>
<?php endforeach; ?>
          </div>
<?php if (count($images) > 1): ?>
          <button class="gallery__btn gallery__btn--prev" type="button" data-gallery-prev aria-label="Vorheriges Foto" hidden><?= icon('arrow-left') ?></button>
          <button class="gallery__btn gallery__btn--next" type="button" data-gallery-next aria-label="Nächstes Foto" hidden><?= icon('arrow-right') ?></button>
          <p class="gallery__count" data-gallery-count><?= count($images) ?> Fotos</p>
<?php endif; ?>
<?php if ($v['status'] !== 'verfuegbar'): ?>
          <span class="vehicle-badge vehicle-badge--<?= e($v['status']) ?>"><?= e(VEHICLE_STATUS[$v['status']]) ?></span>
<?php endif; ?>
        </div>
<?php if (count($images) > 1): ?>
        <div class="gallery__thumbs" data-gallery-thumbs hidden>
<?php foreach ($images as $i => $img): ?>
          <button type="button" aria-label="Foto <?= $i + 1 ?> anzeigen"><img src="<?= e($img['thumb']) ?>" alt="" loading="lazy" width="<?= $img['width'] ?>" height="<?= $img['height'] ?>"></button>
<?php endforeach; ?>
        </div>
<?php endif; ?>
      </div>
<?php endif; ?>

      <aside class="vehicle-detail__side">
        <div class="vehicle-box">
          <span class="eyebrow"><?= e(VEHICLE_TYPES[$v['art']][0]) ?></span>
<?php if ($v['status'] === 'reserviert'): ?>
          <span class="vehicle-badge vehicle-badge--reserviert vehicle-badge--inline">Reserviert</span>
<?php endif; ?>
          <h1><?= e($v['titel']) ?></h1>
          <p class="vehicle-box__price"><?= e(format_price($v['preis'])) ?></p>
<?php if ($v['preis'] && !$sold): ?>
          <p class="vehicle-box__note">Inzahlungnahme Ihres Fahrzeugs möglich.</p>
<?php endif; ?>

<?php if ($facts): ?>
          <dl class="facts">
<?php foreach ($facts as $label => $value): ?>
            <div><dt><?= e($label) ?></dt><dd><?= e($value) ?></dd></div>
<?php endforeach; ?>
          </dl>
<?php endif; ?>

<?php if ($sold): ?>
          <p class="form-status is-info">Dieses Fahrzeug ist bereits verkauft. Gerne suchen wir ein ähnliches für Sie.</p>
          <a class="btn btn--primary btn--block" href="/fahrzeuge"><?= icon('arrow-left') ?> Zum aktuellen Bestand</a>
<?php else: ?>
          <div class="vehicle-box__cta">
            <a class="btn btn--primary btn--block" href="tel:<?= e(cfg('contact.phone')) ?>"><?= icon('phone') ?> <?= e(cfg('contact.phone_display')) ?></a>
            <a class="btn btn--whatsapp btn--block" href="<?= e(whatsapp_url($waText)) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> Per WhatsApp anfragen</a>
            <a class="btn btn--light btn--block" href="mailto:<?= e(cfg('contact.email')) ?>?subject=<?= rawurlencode('Anfrage: ' . $v['titel']) ?>&amp;body=<?= rawurlencode($waText . "\n\n") ?>"><?= icon('mail') ?> E-Mail schreiben</a>
          </div>
          <p class="vehicle-box__note"><?= icon('pin') ?> Besichtigung in <?= e(cfg('address.city')) ?> nach Vereinbarung</p>
<?php endif; ?>
        </div>
      </aside>

<?php if ($v['beschreibung'] || $v['ausstattung']): ?>
      <div class="vehicle-detail__info">
<?php if ($v['beschreibung']): ?>
        <h2>Beschreibung</h2>
        <div class="prose">
<?php foreach (preg_split('/\R{2,}/', $v['beschreibung']) as $paragraph): ?>
          <p><?= nl2br(e($paragraph)) ?></p>
<?php endforeach; ?>
        </div>
<?php endif; ?>

<?php if ($v['ausstattung']): ?>
        <h2>Ausstattung</h2>
        <ul class="check-list check-list--cols">
<?php foreach ($v['ausstattung'] as $item): ?>
          <li><?= icon('check') ?> <?= e($item) ?></li>
<?php endforeach; ?>
        </ul>
<?php endif; ?>
      </div>
<?php endif; ?>

    </div>
  </section>

  <section class="section section--soft">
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
