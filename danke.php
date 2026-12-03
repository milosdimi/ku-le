<?php
require __DIR__ . '/inc/init.php';

$page = [
    'title'       => 'Vielen Dank! | Ku-Le Cars',
    'description' => 'Ihre Nachricht wurde erfolgreich gesendet.',
    'path'        => '/danke',
    'noindex'     => true,
];

require __DIR__ . '/partials/head.php';
?>

<main id="inhalt" tabindex="-1">
  <section class="page-head page-head--center">
    <div class="container">
      <div class="card__icon card__icon--lg"><?= icon('check') ?></div>
      <h1>Vielen Dank!</h1>
      <p>Ihre Nachricht ist bei uns angekommen. Wir melden uns so schnell wie möglich bei Ihnen.</p>
      <p>Eilig? Rufen Sie uns an: <a href="tel:<?= e(cfg('contact.phone')) ?>"><?= e(cfg('contact.phone_display')) ?></a></p>
      <div class="btn-row btn-row--center mt-2">
        <a class="btn btn--primary" href="/">Zur Startseite</a>
        <a class="btn btn--whatsapp" href="<?= e(whatsapp_url('Hallo Ku-Le Cars, ich habe gerade eine Anfrage gesendet. Hier noch Fotos:')) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> Fotos nachsenden</a>
      </div>
    </div>
  </section>
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>
