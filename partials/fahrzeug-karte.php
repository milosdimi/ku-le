<?php
/**
 * Eine Fahrzeug-Karte (Liste /fahrzeuge + Startseite).
 * @var array $v Fahrzeug aus inc/fahrzeuge.php
 */
$images = vehicle_images($v);
$cover = $images[0] ?? null;
$facts = array_slice(array_filter([
    $v['erstzulassung'] ? 'EZ ' . $v['erstzulassung'] : '',
    format_number($v['km'], 'km') ?: format_number($v['betriebsstunden'], 'h'),
    $v['kraftstoff'],
]), 0, 3);
?>
          <article class="vehicle-card" data-reveal>
            <a class="vehicle-card__link" href="<?= e(vehicle_url($v)) ?>">
              <div class="vehicle-card__media">
<?php if ($cover): ?>
                <img src="<?= e($cover['thumb']) ?>"<?php if ($cover['srcset']): ?> srcset="<?= e($cover['srcset']) ?>" sizes="(min-width: 1180px) 370px, (min-width: 640px) 50vw, 100vw"<?php endif; ?> width="<?= $cover['width'] ?>" height="<?= $cover['height'] ?>" alt="<?= e($v['titel']) ?>" loading="lazy" decoding="async">
<?php else: ?>
                <span class="vehicle-card__placeholder"><?= icon(VEHICLE_TYPES[$v['art']][1]) ?></span>
<?php endif; ?>
<?php if ($v['status'] !== 'verfuegbar'): ?>
                <span class="vehicle-badge vehicle-badge--<?= e($v['status']) ?>"><?= e(VEHICLE_STATUS[$v['status']]) ?></span>
<?php endif; ?>
              </div>
              <div class="vehicle-card__body">
                <h3><?= e($v['titel']) ?></h3>
<?php if ($facts): ?>
                <p class="vehicle-card__facts"><?= e(implode(' · ', $facts)) ?></p>
<?php endif; ?>
                <p class="vehicle-card__price"><?= e(format_price($v['preis'])) ?></p>
              </div>
            </a>
          </article>
