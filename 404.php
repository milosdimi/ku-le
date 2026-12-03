<?php
require_once __DIR__ . '/inc/init.php';

http_response_code(404);

$page = [
    'title'       => 'Seite nicht gefunden | Ku-Le Cars',
    'description' => 'Diese Seite gibt es leider nicht.',
    'path'        => '/404',
    'noindex'     => true,
];

require __DIR__ . '/partials/head.php';
?>

<main id="inhalt" tabindex="-1">
  <section class="page-head page-head--center">
    <div class="container">
      <span class="eyebrow">Fehler 404</span>
      <h1>Diese Seite gibt es leider nicht</h1>
      <p>Vielleicht wurde sie verschoben. Hier geht es weiter:</p>
      <div class="btn-row btn-row--center mt-2">
        <a class="btn btn--primary" href="/">Zur Startseite</a>
        <a class="btn btn--ghost" href="/ankauf">Fahrzeug verkaufen</a>
      </div>
    </div>
  </section>
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>
