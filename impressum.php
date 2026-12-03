<?php
require __DIR__ . '/inc/init.php';

$page = [
    'title'       => 'Impressum | Ku-Le Cars Kufstein',
    'description' => 'Impressum und Offenlegung von Ku-Le Cars Autohandel e.U., Münchner Str. 21, 6330 Kufstein.',
    'path'        => '/impressum',
];

// Zeilen ohne Wert (null) werden automatisch ausgeblendet → Werte in inc/config.php pflegen.
$companyRows = array_filter([
    'Firma'             => cfg('company.legal_name'),
    'Inhaber'           => cfg('company.owner'),
    'Rechtsform'        => cfg('company.legal_form'),
    'Firmenbuchnummer'  => cfg('company.register_no'),
    'Firmenbuchgericht' => cfg('company.register_court'),
    'UID-Nummer'        => cfg('company.vat_id'),
    'Gewerbe'           => cfg('company.trade'),
    'Kammer'            => cfg('company.chamber'),
    'Gewerbebehörde'    => cfg('company.authority'),
]);

require __DIR__ . '/partials/head.php';
?>

<main id="inhalt" tabindex="-1">
  <header class="page-head">
    <div class="container">
      <h1>Impressum</h1>
      <p>Informationen gemäß § 5 E-Commerce-Gesetz, § 14 Unternehmensgesetzbuch, § 63 Gewerbeordnung und Offenlegung gemäß § 25 Mediengesetz.</p>
    </div>
  </header>

  <section class="section">
    <div class="container prose">
      <h2>Medieninhaber &amp; Betreiber</h2>
      <dl>
<?php foreach ($companyRows as $label => $value): ?>
        <dt><?= e($label) ?></dt>
        <dd><?= e($value) ?></dd>
<?php endforeach; ?>
        <dt>Anschrift</dt>
        <dd><?= e(cfg('address.street')) ?>, <?= e(cfg('address.zip')) ?> <?= e(cfg('address.city')) ?>, Österreich</dd>
        <dt>Telefon</dt>
        <dd><a href="tel:<?= e(cfg('contact.phone')) ?>"><?= e(cfg('contact.phone_display')) ?></a></dd>
        <dt>E-Mail</dt>
        <dd><a href="mailto:<?= e(cfg('contact.email')) ?>"><?= e(cfg('contact.email')) ?></a></dd>
      </dl>

      <h2>Berufsrecht</h2>
      <p>
        Gewerbeordnung (GewO), abrufbar unter
        <a href="https://www.ris.bka.gv.at" target="_blank" rel="noopener">www.ris.bka.gv.at</a>.
      </p>

      <h2>Grundlegende Richtung (Blattlinie)</h2>
      <p>Information über das Unternehmen Ku-Le Cars sowie über den Ankauf und Verkauf von Fahrzeugen.</p>

      <h2>Haftung für Inhalte</h2>
      <p>
        Alle Inhalte dieser Website wurden mit größtmöglicher Sorgfalt erstellt. Für die Richtigkeit,
        Vollständigkeit und Aktualität der Inhalte übernehmen wir jedoch keine Gewähr.
      </p>

      <h2>Haftung für Links</h2>
      <p>
        Diese Website enthält Links zu externen Websites (z. B. WhatsApp, Facebook, Instagram, Google Maps).
        Für deren Inhalte sind ausschließlich die jeweiligen Betreiber verantwortlich.
      </p>

      <h2>Urheberrecht</h2>
      <p>
        Die Inhalte und Werke auf dieser Website unterliegen dem österreichischen Urheberrecht.
        Vervielfältigung, Bearbeitung und Verbreitung außerhalb der Grenzen des Urheberrechts bedürfen
        der schriftlichen Zustimmung des Medieninhabers.
      </p>
    </div>
  </section>
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>
