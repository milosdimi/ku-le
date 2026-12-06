<?php
/** Seitenfuß + Mobile-Leiste + "Nach oben"-Button. Schließt </body></html>. */
?>
  <footer class="site-footer">
    <div class="container site-footer__grid">
      <div>
        <img class="site-footer__logo" src="/assets/img/brand/logo-text-360.webp" srcset="/assets/img/brand/logo-text-360.webp 360w, /assets/img/brand/logo-text-720.webp 720w" sizes="220px" alt="Ku-Le Cars" width="960" height="130" loading="lazy">
        <p>Ihr Autohändler in Kufstein für Ankauf und Verkauf von Autos, Nutzfahrzeugen, Motorrädern und Landmaschinen – in jedem Zustand.</p>
      </div>

      <div>
        <h2 class="site-footer__title">Kontakt</h2>
        <ul class="contact-list">
          <li><?= icon('phone') ?> <a href="tel:<?= e(cfg('contact.phone')) ?>"><?= e(cfg('contact.phone_display')) ?></a></li>
          <li><?= icon('mail') ?> <a href="mailto:<?= e(cfg('contact.email')) ?>"><?= e(cfg('contact.email')) ?></a></li>
          <li><?= icon('pin') ?> <span><?= e(cfg('address.street')) ?>, <?= e(cfg('address.zip')) ?> <?= e(cfg('address.city')) ?></span></li>
        </ul>
      </div>

      <div>
        <h2 class="site-footer__title">Autoankauf in der Region</h2>
        <ul class="link-list">
<?php require_once __DIR__ . '/../inc/orte.php'; foreach (ORTE as $footerSlug => $footerOrt): ?>
          <li><a href="<?= e(ort_url($footerSlug)) ?>"><?= e($footerOrt['name']) ?></a></li>
<?php endforeach; ?>
        </ul>
      </div>

      <div>
        <h2 class="site-footer__title">Folgen Sie uns</h2>
        <div class="social">
<?php if (cfg('social.facebook')): ?>
          <a href="<?= e(cfg('social.facebook')) ?>" target="_blank" rel="noopener"><?= icon('facebook', 'Facebook') ?></a>
<?php endif; ?>
<?php if (cfg('social.instagram')): ?>
          <a href="<?= e(cfg('social.instagram')) ?>" target="_blank" rel="noopener"><?= icon('instagram', 'Instagram') ?></a>
<?php endif; ?>
          <a href="<?= e(whatsapp_url()) ?>" target="_blank" rel="noopener"><?= icon('whatsapp', 'WhatsApp') ?></a>
        </div>

        <h2 class="site-footer__title">Rechtliches</h2>
        <ul class="link-list">
          <li><a href="/impressum">Impressum</a></li>
          <li><a href="/datenschutz">Datenschutz</a></li>
        </ul>
      </div>
    </div>

    <div class="container site-footer__bottom">
      <p>© <?= date('Y') ?> <?= e(cfg('company.legal_name')) ?></p>
      <p>Webdesign: <a href="https://www.dimit.at/" target="_blank" rel="noopener">dimit</a></p>
    </div>
  </footer>

<?php if (empty($page['admin'])): ?>
  <!-- Schnellkontakt am Handy (nicht in der Verwaltung) -->
  <nav class="mobile-bar" aria-label="Schnellkontakt">
    <a href="tel:<?= e(cfg('contact.phone')) ?>"><?= icon('phone') ?><span>Anrufen</span></a>
    <a href="<?= e(whatsapp_url('Hallo Ku-Le Cars, ich habe eine Frage:')) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?><span>WhatsApp</span></a>
    <a href="/ankauf"><?= icon('car') ?><span>Auto verkaufen</span></a>
  </nav>
<?php endif; ?>

  <button class="to-top" type="button" data-to-top hidden>
    <?= icon('arrow-up') ?><span class="visually-hidden">Nach oben</span>
  </button>
</body>
</html>
