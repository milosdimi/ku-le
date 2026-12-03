<?php
require __DIR__ . '/inc/init.php';

$funnel = require __DIR__ . '/inc/funnel.php';

// Vorauswahl per Link (von der Startseite), z. B. /ankauf?art=landmaschine oder /ankauf?zustand=unfall
$preselect = [
    'fahrzeugart' => (string) ($_GET['art'] ?? ''),
    'zustand'     => (string) ($_GET['zustand'] ?? ''),
];

$heroSrcset = '/assets/img/hero/ankauf-640.webp 640w, /assets/img/hero/ankauf-1024.webp 1024w, /assets/img/hero/ankauf-1280.webp 1280w';

$page = [
    'title'       => 'Auto verkaufen in Kufstein & ganz Österreich | Ku-Le Cars',
    'description' => 'Auto, Motorrad oder Landmaschine verkaufen: in 1 Minute Angebot anfragen. Ku-Le Cars kauft Fahrzeuge in jedem Zustand, mit oder ohne Pickerl – kostenlose Abholung in ganz Österreich.',
    'path'        => '/ankauf',
    'nav'         => 'ankauf',
    'scripts'     => ['js/funnel.js'],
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

/** Kachel-Gruppe (Radio-Buttons) aus inc/funnel.php ausgeben. $title = sichtbare Zwischenüberschrift. */
function tiles(string $name, array $group, array $preselect, bool $title = false): void
{
    $skip = $group['skip_if'] ?? [];
    $skipAttr = $skip ? ' data-skip-if="' . e((string) array_key_first($skip)) . '=' . e((string) reset($skip)) . '"' : '';
    ?>
            <div class="tile-group" data-group="<?= e($name) ?>"<?= $skipAttr ?>>
<?php if ($title): ?>
              <h3 class="tile-group__title"><?= e($group['question']) ?></h3>
<?php endif; ?>
              <div class="tiles<?= !empty($group['compact']) ? ' tiles--compact' : '' ?>">
<?php foreach ($group['options'] as $value => [$label, $iconName]): ?>
                <label class="tile">
                  <input type="radio" name="<?= e($name) ?>" value="<?= e($value) ?>" required<?= ($preselect[$name] ?? '') === $value ? ' checked' : '' ?>>
                  <span class="tile__icon"><?= icon($iconName) ?></span>
                  <span class="tile__label"><?= e($label) ?></span>
                  <span class="tile__check"><?= icon('check-lg') ?></span>
                </label>
<?php endforeach; ?>
              </div>
            </div>
<?php
}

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
          In einer Minute zum unverbindlichen Angebot – egal in welchem Zustand.
          Kostenlose Abholung in ganz Österreich.
        </p>
        <div class="btn-row">
          <a class="btn btn--primary" href="#angebot"><?= icon('arrow-right') ?> Jetzt starten</a>
          <a class="btn btn--whatsapp" href="<?= e(whatsapp_url('Hallo Ku-Le Cars, ich möchte mein Fahrzeug verkaufen. Hier die Daten und Fotos:')) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> Lieber per WhatsApp</a>
        </div>
      </div>
    </div>
  </section>

  <section class="section section--soft" id="angebot">
    <div class="container grid grid--form">

      <div class="form-card funnel-card">
<?php if (isset($_GET['fehler'])): ?>
        <p class="form-status is-error">Die Anfrage konnte nicht gesendet werden. Bitte prüfen Sie Ihre Eingaben oder rufen Sie uns an.</p>
<?php endif; ?>
        <form class="funnel" action="/send.php" method="post" enctype="multipart/form-data" data-funnel novalidate>
          <input type="hidden" name="form" value="ankauf">
          <input type="hidden" name="ts" value="<?= time() ?>">
          <div class="hp" aria-hidden="true">
            <label for="a-website">Website</label>
            <input type="text" id="a-website" name="website" tabindex="-1" autocomplete="off">
          </div>

          <!-- Fortschritt (nur mit JavaScript sichtbar) -->
          <div class="funnel__progress" data-funnel-progress hidden>
            <div class="funnel__bar"><span data-funnel-bar></span></div>
            <p class="funnel__count" data-funnel-count aria-live="polite"></p>
          </div>

          <!-- Schritt 1 -->
          <fieldset class="funnel__step" data-step>
            <legend class="funnel__title" tabindex="-1"><?= e($funnel['fahrzeugart']['question']) ?></legend>
<?php tiles('fahrzeugart', $funnel['fahrzeugart'], $preselect); ?>
          </fieldset>

          <!-- Schritt 2 -->
          <fieldset class="funnel__step" data-step>
            <legend class="funnel__title" tabindex="-1"><?= e($funnel['zustand']['question']) ?></legend>
<?php tiles('zustand', $funnel['zustand'], $preselect); ?>
          </fieldset>

          <!-- Schritt 3 -->
          <fieldset class="funnel__step" data-step>
            <legend class="funnel__title" tabindex="-1"><?= e($funnel['pickerl']['question']) ?></legend>
<?php tiles('pickerl', $funnel['pickerl'], $preselect); ?>
          </fieldset>

          <!-- Schritt 4 -->
          <fieldset class="funnel__step" data-step>
            <legend class="funnel__title" tabindex="-1">Baujahr &amp; Kilometerstand</legend>
<?php tiles('baujahr', $funnel['baujahr'], $preselect, true); ?>
<?php tiles('kmstand', $funnel['kmstand'], $preselect, true); ?>
          </fieldset>

          <!-- Schritt 5 -->
          <fieldset class="funnel__step" data-step>
            <legend class="funnel__title" tabindex="-1">Welches Fahrzeug ist es?</legend>
            <div class="form-row">
              <div class="field">
                <label for="a-marke">Marke</label>
                <input type="text" id="a-marke" name="marke" placeholder="z. B. VW, Steyr, KTM" required maxlength="60" autocomplete="off">
              </div>
              <div class="field">
                <label for="a-modell">Modell <span class="optional">(optional)</span></label>
                <input type="text" id="a-modell" name="modell" placeholder="z. B. Golf" maxlength="60" autocomplete="off">
              </div>
            </div>

            <div class="field">
              <span class="field__label">Fotos <span class="optional">(optional, max. 5 – beschleunigt das Angebot)</span></span>
              <label class="upload" for="a-fotos">
                <span class="upload__icon"><?= icon('camera') ?></span>
                <span><strong>Fotos auswählen</strong><br><small>Außen rundum, Innenraum, Tacho, Schäden</small></span>
              </label>
              <input class="upload__input" type="file" id="a-fotos" name="fotos[]" accept="image/jpeg,image/png,image/webp,image/heic,image/heif" multiple data-photos>
              <ul class="thumbs" data-thumbs></ul>
            </div>

            <div class="field">
              <label for="a-wunschpreis">Wunschpreis in € <span class="optional">(optional)</span></label>
              <input type="text" id="a-wunschpreis" name="wunschpreis" placeholder="z. B. 8000" inputmode="numeric" pattern="[0-9 .]*" maxlength="9">
            </div>
            <div class="field">
              <label for="a-nachricht">Anmerkungen <span class="optional">(optional)</span></label>
              <textarea id="a-nachricht" name="nachricht" maxlength="3000" rows="3" placeholder="z. B. Pickerl bis 05/2027, neue Reifen, Betriebsstunden bei Traktoren …"></textarea>
            </div>
          </fieldset>

          <!-- Schritt 6 -->
          <fieldset class="funnel__step" data-step>
            <legend class="funnel__title" tabindex="-1">Wohin dürfen wir das Angebot schicken?</legend>
            <div class="field">
              <label for="a-name">Name</label>
              <input type="text" id="a-name" name="name" autocomplete="name" required maxlength="100">
            </div>
            <div class="form-row">
              <div class="field">
                <label for="a-telefon">Telefon / WhatsApp</label>
                <input type="tel" id="a-telefon" name="telefon" autocomplete="tel" required maxlength="40" placeholder="+43 …">
              </div>
              <div class="field">
                <label for="a-email">E-Mail <span class="optional">(optional)</span></label>
                <input type="email" id="a-email" name="email" autocomplete="email" maxlength="150">
              </div>
            </div>
            <label class="checkbox">
              <input type="checkbox" name="datenschutz" value="1" required>
              <span>Ich habe die <a href="/datenschutz" target="_blank">Datenschutzerklärung</a> gelesen und bin einverstanden, dass meine Angaben und Fotos zur Erstellung eines Angebots verwendet werden.</span>
            </label>
            <button type="submit" class="btn btn--primary btn--block" data-funnel-submit><?= icon('send') ?> Kostenloses Angebot anfordern</button>
            <p class="funnel__hint"><?= icon('shield') ?> Unverbindlich &amp; kostenlos. Wir melden uns schnell bei Ihnen.</p>
          </fieldset>

          <p class="form-status" data-form-status role="status" tabindex="-1"></p>

          <!-- Navigation (nur mit JavaScript sichtbar) -->
          <div class="funnel__nav" data-funnel-nav hidden>
            <button type="button" class="btn btn--light btn--sm" data-funnel-back><?= icon('arrow-left') ?> Zurück</button>
            <button type="button" class="btn btn--primary btn--sm" data-funnel-next>Weiter <?= icon('arrow-right') ?></button>
          </div>
        </form>
      </div>

      <aside class="aside-info">
        <h2>So läuft der Ankauf ab</h2>
        <ol class="steps">
          <li class="step">
            <h3>Fragen beantworten</h3>
            <p>Ein paar Klicks – dauert etwa eine Minute.</p>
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
          <div class="card__icon"><?= icon('phone') ?></div>
          <h3>Lieber persönlich?</h3>
          <p>Rufen Sie uns an oder schreiben Sie per WhatsApp – gerne auch mit Fotos.</p>
          <div class="btn-row mt-1">
            <a class="btn btn--primary btn--sm" href="tel:<?= e(cfg('contact.phone')) ?>"><?= icon('phone') ?> Anrufen</a>
            <a class="btn btn--whatsapp btn--sm" href="<?= e(whatsapp_url('Hallo Ku-Le Cars, ich möchte mein Fahrzeug verkaufen.')) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> WhatsApp</a>
          </div>
        </div>
      </aside>
    </div>
  </section>

</main>

<?php require __DIR__ . '/partials/footer.php'; ?>
