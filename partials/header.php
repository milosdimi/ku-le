<?php
/** Navigation. Aktiver Menüpunkt kommt aus $page['nav']. */

$navItems = [
    'home'    => ['label' => 'Start',   'href' => '/'],
    'fahrzeuge' => ['label' => 'Fahrzeuge', 'href' => '/fahrzeuge'],
    'ankauf'  => ['label' => 'Auto verkaufen', 'href' => '/ankauf'],
    'kontakt' => ['label' => 'Kontakt', 'href' => '/#kontakt'],
];
?>
  <header class="site-header" data-header>
    <div class="container site-header__inner">
      <a class="brand" href="/" aria-label="Ku-Le Cars – zur Startseite">
        <img src="/assets/img/brand/logo-text-360.webp" srcset="/assets/img/brand/logo-text-360.webp 360w, /assets/img/brand/logo-text-720.webp 720w" sizes="170px" alt="Ku-Le Cars" width="960" height="130">
      </a>

      <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="hauptmenue" data-nav-toggle>
        <span class="nav-toggle__open"><?= icon('menu') ?></span>
        <span class="nav-toggle__close"><?= icon('close') ?></span>
        <span class="visually-hidden">Menü</span>
      </button>

      <nav id="hauptmenue" class="main-nav" aria-label="Hauptmenü" data-nav>
        <ul>
<?php foreach ($navItems as $key => $item): ?>
          <li><a href="<?= e($item['href']) ?>"<?= $page['nav'] === $key ? ' aria-current="page"' : '' ?>><?= e($item['label']) ?></a></li>
<?php endforeach; ?>
        </ul>
        <a class="btn btn--primary btn--sm main-nav__cta" href="tel:<?= e(cfg('contact.phone')) ?>">
          <?= icon('phone') ?> <?= e(cfg('contact.phone_display')) ?>
        </a>
      </nav>
    </div>
  </header>
