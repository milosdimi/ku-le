<?php
require __DIR__ . '/inc/init.php';
require __DIR__ . '/inc/fahrzeuge.php';

$latestVehicles = array_slice(vehicles_listed(), 0, 3);

/* ---------- Inhalte, die mehrfach verwendet werden ---------- */

// Fragen & Antworten: werden als Text UND als Schema.org (FAQPage) ausgegeben.
// TODO Milos: mit dem Kunden prüfen/ergänzen (Bezahlung? Unterlagen? Abmeldung?)
$faq = [
    [
        'q' => 'Welche Fahrzeuge kauft Ku-Le Cars an?',
        'a' => 'Wir kaufen Autos (Pkw und Nutzfahrzeuge), Mopeds und Motorräder, Landmaschinen sowie Unfallfahrzeuge und E-Autos an – egal in welchem Zustand.',
    ],
    [
        'q' => 'Kaufen Sie auch Autos ohne Pickerl oder mit Schaden?',
        'a' => 'Ja. Wir kaufen Fahrzeuge in jedem Zustand – mit oder ohne Pickerl, auch Unfallfahrzeuge.',
    ],
    [
        'q' => 'Muss ich mein Fahrzeug nach Kufstein bringen?',
        'a' => 'Nein. Wir holen Ihr Fahrzeug kostenlos ab – in ganz Österreich. Gerne können Sie aber auch persönlich bei uns in der Münchner Straße 21 in Kufstein vorbeikommen.',
    ],
    [
        'q' => 'Wie bekomme ich ein Angebot für mein Auto?',
        'a' => 'Am schnellsten über unser Ankauf-Formular oder per WhatsApp mit ein paar Fotos und den wichtigsten Daten (Marke, Modell, Baujahr, Kilometerstand). Sie können uns auch einfach anrufen. Wir melden uns so schnell wie möglich mit einem fairen Angebot.',
    ],
    [
        'q' => 'Verkauft Ku-Le Cars auch Fahrzeuge?',
        'a' => 'Ja. Neben dem Ankauf verkaufen wir auch Gebrauchtfahrzeuge – Autos, Motorräder, Mopeds und Landmaschinen. Fragen Sie uns einfach nach unserem aktuellen Bestand.',
    ],
    [
        'q' => 'Wo befindet sich Ku-Le Cars?',
        'a' => 'Ku-Le Cars befindet sich in der Münchner Straße 21, 6330 Kufstein, Tirol (Österreich).',
    ],
];

$faqSchema = [
    '@context'   => 'https://schema.org',
    '@type'      => 'FAQPage',
    'mainEntity' => array_map(fn ($item) => [
        '@type'          => 'Question',
        'name'           => $item['q'],
        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $item['a']],
    ], $faq),
];

// Optionales Hero-Video: einfach assets/video/hero.mp4 ablegen (wird nur am Desktop geladen)
$heroVideo = is_file(__DIR__ . '/assets/video/hero.mp4') ? asset('video/hero.mp4') : '';
$heroSrcset = '/assets/img/hero/home-640.webp 640w, /assets/img/hero/home-1024.webp 1024w, /assets/img/hero/home-1280.webp 1280w';

$page = [
    'title'       => 'Autoankauf & Autohandel in Kufstein, Tirol | Ku-Le Cars',
    'description' => 'Ku-Le Cars in Kufstein kauft und verkauft Autos, Motorräder, Mopeds und Landmaschinen – jeder Zustand, mit oder ohne Pickerl, kostenlose Abholung in ganz Österreich.',
    'path'        => '/',
    'nav'         => 'home',
    'schema'      => [$faqSchema],
    'preload'     => ['src' => '/assets/img/hero/home-1280.webp', 'srcset' => $heroSrcset],
];

require __DIR__ . '/partials/head.php';
?>

<main id="inhalt" tabindex="-1">

  <!-- ===== Hero ===== -->
  <section class="hero hero--home" data-hero<?= $heroVideo ? ' data-video="' . e($heroVideo) . '"' : '' ?>>
    <img class="hero__img hero__img--home" src="/assets/img/hero/home-1280.webp" srcset="<?= e($heroSrcset) ?>" sizes="100vw"
         width="1280" height="853" alt="" fetchpriority="high" data-hero-img>
    <div class="hero__fx" aria-hidden="true">
      <span class="hero__glow hero__glow--1"></span>
      <span class="hero__glow hero__glow--2"></span>
      <span class="hero__grid"></span>
      <span class="hero__spot"></span>
    </div>

    <div class="container hero__inner">
      <div class="hero__content">
        <span class="eyebrow eyebrow--live"><span class="pulse"></span> Autohändler in Kufstein · Tirol</span>
        <h1>
          Ankauf &amp; Verkauf von
          <span class="hero__rotator" data-rotator data-words="Autos|Motorrädern|Landmaschinen|Nutzfahrzeugen|Unfallautos|Fahrzeugen aller Art" aria-hidden="true">Fahrzeugen aller Art</span><span class="visually-hidden">Fahrzeugen aller Art</span>
        </h1>
        <p class="hero__lead">
          Sie möchten Ihr Auto, Motorrad oder Ihre Landmaschine verkaufen? Wir machen Ihnen ein faires Angebot –
          schnell, unkompliziert und in jedem Zustand.
        </p>
        <div class="btn-row">
          <a class="btn btn--primary btn--glow" href="/ankauf"><?= icon('car') ?> Jetzt Fahrzeug verkaufen</a>
          <a class="btn btn--whatsapp" href="<?= e(whatsapp_url('Hallo Ku-Le Cars, ich möchte mein Fahrzeug verkaufen.')) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> WhatsApp</a>
        </div>
        <ul class="hero__facts">
          <li><?= icon('check') ?> Jeder Zustand</li>
          <li><?= icon('check') ?> Mit oder ohne Pickerl</li>
          <li><?= icon('check') ?> Kostenlose Abholung in ganz Österreich</li>
        </ul>
      </div>

      <!-- Schnellstart: direkt in den Ankauf-Funnel (nur Desktop) -->
      <div class="hero__quick">
        <p class="hero__quick-title">Was möchten Sie verkaufen?</p>
        <div class="hero__quick-grid">
<?php foreach (['auto' => ['Auto', 'car'], 'nutzfahrzeug' => ['Nutzfahrzeug', 'truck'], 'motorrad' => ['Motorrad', 'scooter'], 'landmaschine' => ['Landmaschine', 'tractor']] as $art => [$label, $iconName]): ?>
          <a href="/ankauf?art=<?= e($art) ?>"><?= icon($iconName) ?><span><?= e($label) ?></span></a>
<?php endforeach; ?>
        </div>
        <p class="hero__quick-note"><?= icon('shield') ?> In 1 Minute zum unverbindlichen Angebot</p>
      </div>
    </div>

    <a class="hero__scroll" href="#leistungen" aria-label="Nach unten scrollen"><span></span></a>
  </section>

  <!-- Laufband -->
  <div class="ticker" aria-hidden="true">
    <div class="ticker__track">
<?php for ($k = 0; $k < 2; $k++): ?>
      <span><?= icon('car') ?> Autos</span><span><?= icon('truck') ?> Nutzfahrzeuge</span><span><?= icon('scooter') ?> Mopeds &amp; Motorräder</span>
      <span><?= icon('tractor') ?> Landmaschinen</span><span><?= icon('cone') ?> Unfallfahrzeuge</span><span><?= icon('ev') ?> E-Autos</span>
      <span><?= icon('check') ?> Mit oder ohne Pickerl</span><span><?= icon('truck') ?> Kostenlose Abholung</span>
<?php endfor; ?>
    </div>
  </div>

  <!-- ===== Leistungen: Ankauf & Verkauf ===== -->
  <section class="section" id="leistungen">
    <div class="container">
      <div class="section-head" data-reveal>
        <span class="eyebrow">Über Ku-Le Cars</span>
        <h2>Ihr Allrounder für Fahrzeuge in Tirol</h2>
        <p>
          Ku-Le Cars ist ein Autohändler aus Kufstein, der auf Qualität und Kundenzufriedenheit setzt.
          Wir kaufen und verkaufen Fahrzeuge aller Art – vom Kleinwagen bis zum Traktor.
        </p>
      </div>

      <div class="grid grid--2">
        <article class="service" data-reveal>
          <span class="eyebrow">Ankauf</span>
          <h3>Fahrzeug verkaufen</h3>
          <p>Wir kaufen Ihr Fahrzeug – egal ob gepflegter Gebrauchtwagen, Unfallauto oder Fahrzeug ohne Pickerl.</p>
          <ul class="check-list">
            <li><?= icon('check') ?> Faires Angebot</li>
            <li><?= icon('check') ?> Kostenlose Abholung in ganz Österreich</li>
            <li><?= icon('check') ?> Unkomplizierte Abwicklung</li>
          </ul>
          <a class="btn btn--primary" href="/ankauf">Fahrzeug bewerten lassen <?= icon('arrow-right') ?></a>
        </article>

        <article class="service service--light" data-reveal>
          <span class="eyebrow">Verkauf</span>
          <h3>Fahrzeug kaufen</h3>
          <p>Sie suchen ein Auto, Motorrad oder eine Landmaschine? Sehen Sie sich unseren aktuellen Bestand an.</p>
          <ul class="check-list">
            <li><?= icon('check') ?> Autos &amp; Nutzfahrzeuge</li>
            <li><?= icon('check') ?> Mopeds &amp; Motorräder</li>
            <li><?= icon('check') ?> Landmaschinen</li>
          </ul>
          <a class="btn btn--primary" href="/fahrzeuge">Zum Fahrzeugbestand <?= icon('arrow-right') ?></a>
        </article>
      </div>
    </div>
  </section>

<?php if ($latestVehicles): ?>
  <!-- ===== Aktuelle Fahrzeuge (nur wenn welche eingetragen sind) ===== -->
  <section class="section" id="fahrzeuge">
    <div class="container">
      <div class="section-head" data-reveal>
        <span class="eyebrow">Fahrzeugverkauf</span>
        <h2>Aktuelle Fahrzeuge</h2>
      </div>
      <div class="vehicle-grid">
<?php foreach ($latestVehicles as $v): ?>
<?php require __DIR__ . '/partials/fahrzeug-karte.php'; ?>
<?php endforeach; ?>
      </div>
      <p class="text-center mt-2"><a class="btn btn--primary" href="/fahrzeuge">Alle Fahrzeuge ansehen <?= icon('arrow-right') ?></a></p>
    </div>
  </section>

<?php endif; ?>
  <!-- ===== Fahrzeugarten ===== -->
  <section class="section section--soft" id="fahrzeugarten">
    <div class="container">
      <div class="section-head" data-reveal>
        <span class="eyebrow">Was wir ankaufen</span>
        <h2>Wir kaufen (fast) alles mit Motor</h2>
        <p>Egal in welchem Zustand – schicken Sie uns einfach die Daten und ein paar Fotos.</p>
      </div>

      <div class="grid grid--3">
        <a class="card card--link" href="/ankauf?art=auto" data-reveal>
          <div class="card__icon"><?= icon('car') ?></div>
          <h3>Pkw &amp; Kombis</h3>
          <p>Kleinwagen, Limousinen, SUVs – auch mit hohem Kilometerstand.</p>
          <span class="card__more">Angebot anfragen <?= icon('arrow-right') ?></span>
        </a>
        <a class="card card--link" href="/ankauf?art=nutzfahrzeug" data-reveal>
          <div class="card__icon"><?= icon('truck') ?></div>
          <h3>Nutzfahrzeuge</h3>
          <p>Transporter, Kastenwagen und Pritschen für Gewerbe und Handwerk.</p>
          <span class="card__more">Angebot anfragen <?= icon('arrow-right') ?></span>
        </a>
        <a class="card card--link" href="/ankauf?art=motorrad" data-reveal>
          <div class="card__icon"><?= icon('scooter') ?></div>
          <h3>Mopeds &amp; Motorräder</h3>
          <p>Vom Roller bis zum Motorrad – fahrbereit oder reparaturbedürftig.</p>
          <span class="card__more">Angebot anfragen <?= icon('arrow-right') ?></span>
        </a>
        <a class="card card--link" href="/ankauf?art=landmaschine" data-reveal>
          <div class="card__icon"><?= icon('tractor') ?></div>
          <h3>Landmaschinen</h3>
          <p>Traktoren und landwirtschaftliche Maschinen aus ganz Österreich.</p>
          <span class="card__more">Angebot anfragen <?= icon('arrow-right') ?></span>
        </a>
        <a class="card card--link" href="/ankauf?zustand=unfall" data-reveal>
          <div class="card__icon"><?= icon('cone') ?></div>
          <h3>Unfallfahrzeuge</h3>
          <p>Mit Unfallschaden oder Defekt – mit oder ohne Pickerl.</p>
          <span class="card__more">Angebot anfragen <?= icon('arrow-right') ?></span>
        </a>
        <a class="card card--link" href="/ankauf?art=auto" data-reveal>
          <div class="card__icon"><?= icon('ev') ?></div>
          <h3>E-Autos</h3>
          <p>Auch Elektrofahrzeuge kaufen wir an.</p>
          <span class="card__more">Angebot anfragen <?= icon('arrow-right') ?></span>
        </a>
      </div>
    </div>
  </section>

  <!-- ===== Ablauf ===== -->
  <section class="section" id="ablauf">
    <div class="container">
      <div class="section-head" data-reveal>
        <span class="eyebrow">So einfach geht's</span>
        <h2>In 3 Schritten zum Verkauf</h2>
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
          <h3>Abholung &amp; Abwicklung</h3>
          <p>Wir holen Ihr Fahrzeug kostenlos ab – in ganz Österreich.</p>
        </li>
      </ol>

      <div class="cta-band mt-2" data-reveal>
        <div>
          <h2>Was ist Ihr Fahrzeug wert?</h2>
          <p>Unverbindlich und kostenlos anfragen – wir melden uns schnell.</p>
        </div>
        <div class="btn-row">
          <a class="btn btn--whatsapp" href="<?= e(whatsapp_url('Hallo Ku-Le Cars, ich möchte mein Fahrzeug verkaufen.')) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> WhatsApp</a>
          <a class="btn btn--ghost" href="/ankauf">Zum Formular <?= icon('arrow-right') ?></a>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== Vorteile ===== -->
  <section class="section section--soft" id="vorteile">
    <div class="container">
      <div class="section-head" data-reveal>
        <span class="eyebrow">Warum Ku-Le Cars</span>
        <h2>Ihre Vorteile</h2>
      </div>
      <div class="grid grid--4">
        <div class="card" data-reveal>
          <div class="card__icon"><?= icon('cash') ?></div>
          <h3>Faire Preise</h3>
          <p>Ehrliche Bewertung Ihres Fahrzeugs.</p>
        </div>
        <div class="card" data-reveal>
          <div class="card__icon"><?= icon('clock') ?></div>
          <h3>Schnell</h3>
          <p>Kurze Wege und rasche Rückmeldung – per Telefon oder WhatsApp.</p>
        </div>
        <div class="card" data-reveal>
          <div class="card__icon"><?= icon('route') ?></div>
          <h3>Kostenlose Abholung</h3>
          <p>Wir holen Ihr Fahrzeug in ganz Österreich ab.</p>
        </div>
        <div class="card" data-reveal>
          <div class="card__icon"><?= icon('shield') ?></div>
          <h3>Persönlich vor Ort</h3>
          <p>Ein fester Ansprechpartner in Kufstein statt anonymer Online-Plattform.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== FAQ ===== -->
  <section class="section" id="faq">
    <div class="container">
      <div class="section-head" data-reveal>
        <span class="eyebrow">Häufige Fragen</span>
        <h2>Fragen &amp; Antworten</h2>
      </div>
      <div class="faq">
<?php foreach ($faq as $i => $item): ?>
        <details<?= $i === 0 ? ' open' : '' ?>>
          <summary><?= e($item['q']) ?> <?= icon('chevron-down') ?></summary>
          <div class="faq__answer"><p><?= e($item['a']) ?></p></div>
        </details>
<?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ===== Kontakt ===== -->
  <section class="section section--dark" id="kontakt">
    <div class="container grid grid--2">
      <div data-reveal>
        <span class="eyebrow">Kontakt</span>
        <h2>Wir sind für Sie da</h2>
        <p>Rufen Sie uns an, schreiben Sie per WhatsApp oder nutzen Sie das Formular. Wir freuen uns auf Ihre Nachricht.</p>

        <ul class="contact-list mt-2">
          <li><?= icon('phone') ?> <a href="tel:<?= e(cfg('contact.phone')) ?>"><?= e(cfg('contact.phone_display')) ?></a></li>
          <li><?= icon('whatsapp') ?> <a href="<?= e(whatsapp_url()) ?>" target="_blank" rel="noopener">WhatsApp schreiben</a></li>
          <li><?= icon('mail') ?> <a href="mailto:<?= e(cfg('contact.email')) ?>"><?= e(cfg('contact.email')) ?></a></li>
        </ul>

        <div class="location mt-2">
          <a class="location__map" href="<?= e(cfg('address.maps_url')) ?>" target="_blank" rel="noopener" title="Route planen">
            <img src="<?= e(asset('img/karte/standort.webp')) ?>" width="800" height="450" loading="lazy" decoding="async"
                 alt="Karte: Ku-Le Cars, <?= e(cfg('address.street')) ?>, <?= e(cfg('address.city')) ?> – bei der Thierseekreuzung">
          </a>
          <h3><?= icon('pin') ?> Ku-Le Cars</h3>
          <p><?= e(cfg('address.street')) ?><br><?= e(cfg('address.zip')) ?> <?= e(cfg('address.city')) ?>, <?= e(cfg('address.region')) ?></p>
<?php if (cfg('opening_hours')): ?>
          <p><?php foreach (cfg('opening_hours') as $days => $hours): ?><?= e($days) ?>: <?= e($hours) ?><br><?php endforeach; ?></p>
<?php else: ?>
          <p><?= icon('clock') ?> Besichtigung &amp; Termine nach Vereinbarung</p>
<?php endif; ?>
          <div>
            <a class="btn btn--ghost btn--sm" href="<?= e(cfg('address.maps_url')) ?>" target="_blank" rel="noopener"><?= icon('route') ?> Route planen</a>
          </div>
        </div>
      </div>

      <div class="form-card" data-reveal>
        <h3>Schreiben Sie uns</h3>
<?php if (isset($_GET['fehler'])): ?>
        <p class="form-status is-error">Die Nachricht konnte nicht gesendet werden. Bitte prüfen Sie Ihre Eingaben oder rufen Sie uns an.</p>
<?php endif; ?>
        <form class="form" action="/send.php" method="post" data-ajax novalidate>
          <input type="hidden" name="form" value="kontakt">
          <input type="hidden" name="ts" value="<?= time() ?>">
          <div class="hp" aria-hidden="true">
            <label for="k-website">Website</label>
            <input type="text" id="k-website" name="website" tabindex="-1" autocomplete="off">
          </div>

          <div class="form-row">
            <div class="field">
              <label for="k-name">Name</label>
              <input type="text" id="k-name" name="name" autocomplete="name" required maxlength="100">
            </div>
            <div class="field">
              <label for="k-telefon">Telefon <span class="optional">(optional)</span></label>
              <input type="tel" id="k-telefon" name="telefon" autocomplete="tel" maxlength="40">
            </div>
          </div>
          <div class="field">
            <label for="k-email">E-Mail</label>
            <input type="email" id="k-email" name="email" autocomplete="email" required maxlength="150">
          </div>
          <div class="field">
            <label for="k-nachricht">Nachricht</label>
            <textarea id="k-nachricht" name="nachricht" required maxlength="3000"></textarea>
          </div>
          <label class="checkbox">
            <input type="checkbox" name="datenschutz" value="1" required>
            <span>Ich habe die <a href="/datenschutz">Datenschutzerklärung</a> gelesen und bin einverstanden, dass meine Angaben zur Beantwortung meiner Anfrage verwendet werden.</span>
          </label>
          <p class="form-status" data-form-status role="status" tabindex="-1"></p>
          <button type="submit" class="btn btn--primary btn--block"><?= icon('send') ?> Nachricht senden</button>
        </form>
      </div>
    </div>
  </section>

</main>

<?php require __DIR__ . '/partials/footer.php'; ?>
