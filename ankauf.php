<?php
require __DIR__ . '/inc/init.php';

$heroSrcset = '/assets/img/hero/ankauf-640.webp 640w, /assets/img/hero/ankauf-1024.webp 1024w, /assets/img/hero/ankauf-1280.webp 1280w';

$page = [
    'title'       => 'Auto verkaufen in Kufstein & ganz Österreich | Ku-Le Cars',
    'description' => 'Auto, Motorrad oder Landmaschine verkaufen: Ku-Le Cars kauft Fahrzeuge in jedem Zustand, mit oder ohne Pickerl. Kostenlose Abholung in ganz Österreich – jetzt Angebot anfragen.',
    'path'        => '/ankauf',
    'nav'         => 'ankauf',
    'preload'     => ['src' => '/assets/img/hero/ankauf-1280.webp', 'srcset' => $heroSrcset],
    'schema'      => [[
        '@context'        => 'https://schema.org',
        '@type'           => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Start', 'item' => abs_url('/')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Auto verkaufen', 'item' => abs_url('/ankauf')],
        ],
    ]],
];

require __DIR__ . '/partials/head.php';
?>

<main id="inhalt" tabindex="-1">

  <section class="hero hero--small">
    <img class="hero__img" src="/assets/img/hero/ankauf-1280.webp" srcset="<?= e($heroSrcset) ?>" sizes="100vw"
         width="1280" height="847" alt="" fetchpriority="high">
    <div class="container">
      <div class="hero__content">
        <span class="eyebrow">Fahrzeugankauf</span>
        <h1>Ihr Fahrzeug verkaufen</h1>
        <p class="hero__lead">
          Schnell, fair und unkompliziert – egal in welchem Zustand. Kostenlose Abholung in ganz Österreich.
          Füllen Sie das Formular aus, rufen Sie uns an oder schicken Sie uns Fotos per WhatsApp.
        </p>
        <div class="btn-row">
          <a class="btn btn--whatsapp" href="<?= e(whatsapp_url('Hallo Ku-Le Cars, ich möchte mein Fahrzeug verkaufen. Hier die Daten und Fotos:')) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> Fotos per WhatsApp</a>
          <a class="btn btn--ghost" href="tel:<?= e(cfg('contact.phone')) ?>"><?= icon('phone') ?> <?= e(cfg('contact.phone_display')) ?></a>
        </div>
      </div>
    </div>
  </section>

  <section class="section section--soft">
    <div class="container grid grid--form">
      <div class="form-card">
        <h2 class="h3">Angebot anfragen</h2>
<?php if (isset($_GET['fehler'])): ?>
        <p class="form-status is-error">Die Anfrage konnte nicht gesendet werden. Bitte prüfen Sie Ihre Eingaben oder rufen Sie uns an.</p>
<?php endif; ?>
        <form class="form" action="/send.php" method="post" data-ajax novalidate>
          <input type="hidden" name="form" value="ankauf">
          <input type="hidden" name="ts" value="<?= time() ?>">
          <div class="hp" aria-hidden="true">
            <label for="a-website">Website</label>
            <input type="text" id="a-website" name="website" tabindex="-1" autocomplete="off">
          </div>

          <fieldset class="fieldset">
            <legend>Fahrzeugdaten</legend>
            <div class="form-row">
              <div class="field">
                <label for="a-marke">Marke</label>
                <input type="text" id="a-marke" name="marke" placeholder="z. B. VW" required maxlength="60">
              </div>
              <div class="field">
                <label for="a-modell">Modell</label>
                <input type="text" id="a-modell" name="modell" placeholder="z. B. Golf" required maxlength="60">
              </div>
            </div>
            <div class="form-row">
              <div class="field">
                <label for="a-baujahr">Baujahr</label>
                <input type="number" id="a-baujahr" name="baujahr" placeholder="z. B. 2016" required min="1900" max="<?= (int) date('Y') + 1 ?>" inputmode="numeric">
              </div>
              <div class="field">
                <label for="a-kmstand">Kilometerstand</label>
                <input type="number" id="a-kmstand" name="kmstand" placeholder="z. B. 120000" required min="0" inputmode="numeric">
              </div>
            </div>
            <div class="field">
              <label for="a-wunschpreis">Wunschpreis in € <span class="optional">(optional)</span></label>
              <input type="number" id="a-wunschpreis" name="wunschpreis" placeholder="z. B. 8000" min="0" inputmode="numeric">
            </div>
            <div class="field">
              <label for="a-nachricht">Zustand / Anmerkungen <span class="optional">(optional)</span></label>
              <textarea id="a-nachricht" name="nachricht" maxlength="3000" placeholder="z. B. Pickerl bis 05/2027, kleiner Kratzer hinten links …"></textarea>
            </div>
          </fieldset>

          <fieldset class="fieldset">
            <legend>Ihre Kontaktdaten</legend>
            <div class="field">
              <label for="a-name">Name</label>
              <input type="text" id="a-name" name="name" autocomplete="name" required maxlength="100">
            </div>
            <div class="form-row">
              <div class="field">
                <label for="a-email">E-Mail</label>
                <input type="email" id="a-email" name="email" autocomplete="email" required maxlength="150">
              </div>
              <div class="field">
                <label for="a-telefon">Telefon</label>
                <input type="tel" id="a-telefon" name="telefon" autocomplete="tel" required maxlength="40">
              </div>
            </div>
          </fieldset>

          <label class="checkbox">
            <input type="checkbox" name="datenschutz" value="1" required>
            <span>Ich habe die <a href="/datenschutz">Datenschutzerklärung</a> gelesen und bin einverstanden, dass meine Angaben zur Bearbeitung meiner Anfrage verwendet werden.</span>
          </label>
          <p class="form-status" data-form-status role="status" tabindex="-1"></p>
          <button type="submit" class="btn btn--primary btn--block"><?= icon('send') ?> Unverbindlich anfragen</button>
        </form>
      </div>

      <aside class="aside-info">
        <h2>So läuft der Ankauf ab</h2>
        <ol class="steps">
          <li class="step">
            <h3>Daten senden</h3>
            <p>Formular ausfüllen oder Fotos per WhatsApp schicken.</p>
          </li>
          <li class="step">
            <h3>Angebot erhalten</h3>
            <p>Wir melden uns schnell mit einem fairen Angebot.</p>
          </li>
          <li class="step">
            <h3>Abholung</h3>
            <p>Kostenlos in ganz Österreich.</p>
          </li>
        </ol>

        <div class="card mt-2">
          <div class="card__icon"><?= icon('camera') ?></div>
          <h3>Tipp: Fotos beschleunigen das Angebot</h3>
          <p>Schicken Sie uns per WhatsApp Fotos von außen (rundum), vom Innenraum, vom Tacho und von eventuellen Schäden.</p>
          <a class="btn btn--whatsapp btn--sm mt-1" href="<?= e(whatsapp_url('Hallo Ku-Le Cars, hier die Fotos von meinem Fahrzeug:')) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> Fotos senden</a>
        </div>
      </aside>
    </div>
  </section>

</main>

<?php require __DIR__ . '/partials/footer.php'; ?>
