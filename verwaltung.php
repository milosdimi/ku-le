<?php
/**
 * Fahrzeug-Verwaltung: /verwaltung
 *   – Anmeldung mit Passwort (Zugangsdatei außerhalb des Webordners, siehe inc/verwaltung.php)
 *   – Fahrzeuge anlegen, bearbeiten, Status ändern, sortieren, löschen
 *   – Fotos hochladen (im Browser verkleinert), sortieren, löschen
 */
require __DIR__ . '/inc/init.php';
require __DIR__ . '/inc/fahrzeuge.php';
require __DIR__ . '/inc/verwaltung.php';

header('Cache-Control: no-store');
header('X-Robots-Tag: noindex, nofollow');

const ADMIN_URL = '/verwaltung';

$wantsJson = str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json');

function admin_redirect(string $query = ''): never
{
    header('Location: ' . ADMIN_URL . ($query !== '' ? '?' . $query : ''), true, 303);
    exit;
}

function admin_json(array $data, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

$view = 'login';
$error = '';
$errors = [];
$form = null;     // Werte im Formular nach Fehler

/* =========================================================
   1. Aktionen (POST)
   ========================================================= */
if (admin_credentials() && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = (string) ($_POST['action'] ?? '');

    if (!admin_same_origin()) {
        http_response_code(403);
        exit('Ungültige Anfrage.');
    }

    if ($action === 'login') {
        if (admin_login_blocked()) {
            $error = 'Zu viele Fehlversuche. Bitte in 15 Minuten erneut versuchen.';
        } elseif (password_verify((string) ($_POST['passwort'] ?? ''), admin_credentials()['password_hash'])) {
            admin_login_reset();
            admin_login();
            admin_redirect();
        } else {
            admin_login_failed();
            usleep(700000); // bremst automatisches Durchprobieren
            $error = 'Das Passwort stimmt nicht.';
        }
    } else {
        // Alle anderen Aktionen: nur angemeldet + mit gültigem Formular-Token
        if (!admin_logged_in() || !hash_equals(admin_csrf(), (string) ($_POST['csrf'] ?? ''))) {
            if ($wantsJson) {
                admin_json(['ok' => false, 'error' => 'Bitte neu anmelden (Seite neu laden).'], 401);
            }
            admin_redirect('hinweis=abgemeldet');
        }

        $id = (string) ($_POST['id'] ?? '');

        try {
            switch ($action) {
                case 'logout':
                    admin_logout();
                    admin_redirect('hinweis=abgemeldet');

                case 'save':
                    $existing = $id !== '' ? (admin_vehicles()[$id] ?? null) : null;
                    if ($id !== '' && !$existing) {
                        admin_redirect('hinweis=nicht-gefunden');
                    }
                    [$vehicle, $errors] = vehicle_from_post($_POST, $existing);
                    if ($errors) {
                        $form = $vehicle;
                        $view = 'edit';
                        break;
                    }
                    $isNew = !$existing;
                    admin_update_vehicles(function (array $list) use (&$vehicle, $isNew): array {
                        if ($isNew) {
                            $vehicle['id'] = vehicle_slug($vehicle['titel'], $list);
                            return [$vehicle['id'] => $vehicle] + $list;   // neue Fahrzeuge oben
                        }
                        $vehicle['bilder'] = $list[$vehicle['id']]['bilder'] ?? $vehicle['bilder'];
                        $list[$vehicle['id']] = $vehicle;
                        return $list;
                    });
                    admin_redirect($isNew
                        ? 'id=' . rawurlencode($vehicle['id']) . '&ok=neu#fotos'
                        : 'ok=gespeichert');

                case 'status':
                    $status = (string) ($_POST['status'] ?? '');
                    if (isset(VEHICLE_STATUS[$status])) {
                        admin_update_vehicles(function (array $list) use ($id, $status): array {
                            if (isset($list[$id])) {
                                $list[$id]['status'] = $status;
                            }
                            return $list;
                        });
                    }
                    admin_redirect('ok=status');

                case 'move':
                    $up = ($_POST['richtung'] ?? '') === 'hoch';
                    admin_update_vehicles(function (array $list) use ($id, $up): array {
                        $ids = array_map('strval', array_keys($list));
                        $pos = array_search($id, $ids, true);
                        $swap = $pos === false ? false : ($up ? $pos - 1 : $pos + 1);
                        if ($swap === false || !isset($ids[$swap])) {
                            return $list;
                        }
                        [$ids[$pos], $ids[$swap]] = [$ids[$swap], $ids[$pos]];
                        $sorted = [];
                        foreach ($ids as $k) {
                            $sorted[$k] = $list[$k];
                        }
                        return $sorted;
                    });
                    admin_redirect('ok=sortiert#v-' . rawurlencode($id));

                case 'delete':
                    $deleted = null;
                    admin_update_vehicles(function (array $list) use ($id, &$deleted): array {
                        $deleted = $list[$id] ?? null;
                        unset($list[$id]);
                        return $list;
                    });
                    if ($deleted) {
                        photo_delete_all($deleted);
                    }
                    admin_redirect('ok=geloescht');

                case 'upload':
                    $result = admin_update_vehicles(function (array $list) use ($id): array {
                        if (!isset($list[$id])) {
                            throw new InvalidArgumentException('Fahrzeug nicht gefunden.');
                        }
                        if (count($list[$id]['bilder']) >= PHOTO_MAX) {
                            throw new InvalidArgumentException('Maximal ' . PHOTO_MAX . ' Fotos pro Fahrzeug.');
                        }
                        $list[$id]['bilder'][] = photo_store($id, $_FILES['foto'] ?? [], $_FILES['klein'] ?? null);
                        return $list;
                    });
                    admin_json(['ok' => true, 'fotos' => photo_list($result[$id])]);

                case 'fotos':
                    // Neue Reihenfolge; Fotos, die fehlen, werden gelöscht
                    $wanted = array_map('strval', (array) ($_POST['bilder'] ?? []));
                    $result = admin_update_vehicles(function (array $list) use ($id, $wanted): array {
                        if (!isset($list[$id])) {
                            throw new InvalidArgumentException('Fahrzeug nicht gefunden.');
                        }
                        $current = $list[$id]['bilder'];
                        $keep = array_values(array_unique(array_intersect($wanted, $current)));
                        foreach (array_diff($current, $keep) as $removed) {
                            photo_delete($id, $removed);
                        }
                        $list[$id]['bilder'] = $keep;
                        return $list;
                    });
                    admin_json(['ok' => true, 'fotos' => photo_list($result[$id])]);

                default:
                    admin_redirect();
            }
        } catch (InvalidArgumentException $ex) {
            if ($wantsJson) {
                admin_json(['ok' => false, 'error' => $ex->getMessage()], 422);
            }
            $error = $ex->getMessage();
        } catch (Throwable $ex) {
            error_log('[ku-le verwaltung] ' . $ex->getMessage());
            if ($wantsJson) {
                admin_json(['ok' => false, 'error' => 'Speichern fehlgeschlagen. Bitte noch einmal versuchen.'], 500);
            }
            $error = 'Speichern fehlgeschlagen. Bitte noch einmal versuchen.';
        }
    }
}

/* =========================================================
   2. Welche Ansicht?
   ========================================================= */
$loggedIn = admin_logged_in();
$vehicles = $loggedIn ? admin_vehicles() : [];
$editing = null;

if (!admin_credentials()) {
    $view = 'setup';
} elseif (!$loggedIn) {
    $view = 'login';
} elseif ($view !== 'edit') {
    if (isset($_GET['neu'])) {
        $view = 'edit';
    } elseif (isset($_GET['id'])) {
        $editing = $vehicles[(string) $_GET['id']] ?? null;
        $view = $editing ? 'edit' : 'list';
        if (!$editing) {
            $error = 'Dieses Fahrzeug gibt es nicht (mehr).';
        }
    } else {
        $view = 'list';
    }
}
if ($view === 'edit' && $form === null) {
    $form = $editing ?? vehicle_normalize(['id' => 'neu', 'titel' => '-', 'status' => 'entwurf']);
    if (!$editing) {
        $form['id'] = '';
        $form['titel'] = '';
    }
}
if ($view === 'edit' && $form['id'] !== '' && isset($vehicles[$form['id']])) {
    $editing = $vehicles[$form['id']];
}

$messages = [
    'gespeichert' => 'Gespeichert. Die Änderung ist sofort online.',
    'neu'         => 'Fahrzeug angelegt. Jetzt Fotos hinzufügen – und danach den Status auf „Verfügbar“ setzen, damit es online erscheint.',
    'status'      => 'Status geändert.',
    'sortiert'    => 'Reihenfolge geändert.',
    'geloescht'   => 'Fahrzeug gelöscht.',
];
$success = $messages[$_GET['ok'] ?? ''] ?? '';
$info = ($_GET['hinweis'] ?? '') === 'abgemeldet' && !$loggedIn && !$error ? 'Sie sind abgemeldet.' : '';

$csrf = $loggedIn ? admin_csrf() : '';

$page = [
    'title'       => 'Verwaltung | Ku-Le Cars',
    'description' => 'Interne Fahrzeug-Verwaltung.',
    'path'        => ADMIN_URL,
    'noindex'     => true,
    'admin'       => true,
    'scripts'     => $loggedIn ? ['js/verwaltung.js'] : [],
];

require __DIR__ . '/partials/head.php';

/** Kleine Hilfe: Formularfeld mit Label + Fehlertext. */
function admin_field(string $name, string $label, array $form, array $errors, array $attrs = []): void
{
    $value = $form[$name] ?? '';
    $value = is_int($value) ? number_format($value, 0, ',', '.') : (string) $value;
    $hint = $attrs['hint'] ?? '';
    unset($attrs['hint']);
    $extra = '';
    foreach ($attrs + ['type' => 'text'] as $key => $val) {
        $extra .= ' ' . $key . '="' . e((string) $val) . '"';
    }
    $invalid = isset($errors[$name]) ? ' aria-invalid="true" aria-describedby="f-' . $name . '-err"' : '';
    ?>
          <div class="field">
            <label for="f-<?= e($name) ?>"><?= e($label) ?><?= $hint ? ' <span class="optional">' . e($hint) . '</span>' : '' ?></label>
            <input id="f-<?= e($name) ?>" name="<?= e($name) ?>" value="<?= e($value) ?>"<?= $extra ?><?= $invalid ?>>
<?php if (isset($errors[$name])): ?>
            <p class="field__error" id="f-<?= e($name) ?>-err"><?= e($errors[$name]) ?></p>
<?php endif; ?>
          </div>
<?php
}
?>

<main id="inhalt" tabindex="-1" class="admin">
  <header class="page-head page-head--admin">
    <div class="container admin-head">
      <div>
        <span class="eyebrow">Intern</span>
        <h1>Fahrzeug-Verwaltung</h1>
      </div>
<?php if ($loggedIn): ?>
      <form method="post" action="<?= ADMIN_URL ?>">
        <input type="hidden" name="action" value="logout">
        <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
        <button class="btn btn--ghost btn--sm" type="submit">Abmelden</button>
      </form>
<?php endif; ?>
    </div>
  </header>

  <section class="section section--soft section--tight">
    <div class="container">

<?php if ($success): ?>
      <p class="form-status is-success" role="status"><?= e($success) ?></p>
<?php endif; ?>
<?php if ($info): ?>
      <p class="form-status is-info" role="status"><?= e($info) ?></p>
<?php endif; ?>
<?php if ($error): ?>
      <p class="form-status is-error" role="alert"><?= e($error) ?></p>
<?php endif; ?>

<?php if ($view === 'setup'): ?>
      <div class="form-card admin-narrow">
        <h2>Noch nicht eingerichtet</h2>
        <p>Die Zugangsdatei fehlt. Anleitung: <code>TODO.md</code> → „Fahrzeug-Verwaltung einrichten“.</p>
      </div>

<?php elseif ($view === 'login'): ?>
      <form class="form-card form admin-narrow" method="post" action="<?= ADMIN_URL ?>">
        <h2>Anmelden</h2>
        <input type="hidden" name="action" value="login">
        <div class="field">
          <label for="f-passwort">Passwort</label>
          <input id="f-passwort" name="passwort" type="password" autocomplete="current-password" required autofocus>
        </div>
        <button class="btn btn--primary btn--block" type="submit">Anmelden</button>
      </form>

<?php elseif ($view === 'list'): ?>
      <div class="admin-toolbar">
        <h2><?= count($vehicles) ?> <?= count($vehicles) === 1 ? 'Fahrzeug' : 'Fahrzeuge' ?></h2>
        <a class="btn btn--primary" href="<?= ADMIN_URL ?>?neu"><span aria-hidden="true">+</span> Neues Fahrzeug</a>
      </div>

<?php if (!$vehicles): ?>
      <div class="empty-state">
        <h2>Noch keine Fahrzeuge</h2>
        <p>Mit „Neues Fahrzeug“ das erste eintragen.</p>
      </div>
<?php else: ?>
      <ul class="admin-list">
<?php $ids = array_keys($vehicles); foreach (array_values($vehicles) as $i => $v): $cover = vehicle_images($v)[0] ?? null; ?>
        <li class="admin-item" id="v-<?= e($v['id']) ?>">
          <a class="admin-item__media" href="<?= ADMIN_URL ?>?id=<?= e($v['id']) ?>" tabindex="-1" aria-hidden="true">
<?php if ($cover): ?>
            <img src="<?= e($cover['thumb']) ?>" alt="" width="120" height="90" loading="lazy">
<?php else: ?>
            <?= icon(VEHICLE_TYPES[$v['art']][1]) ?>
<?php endif; ?>
          </a>
          <div class="admin-item__body">
            <a class="admin-item__title" href="<?= ADMIN_URL ?>?id=<?= e($v['id']) ?>"><?= e($v['titel']) ?></a>
            <p class="admin-item__meta">
              <?= e(format_price($v['preis'])) ?> · <?= count($v['bilder']) ?> Fotos
<?php if (!in_array($v['status'], ['entwurf'], true)): ?>
              · <a href="<?= e(vehicle_url($v)) ?>" target="_blank" rel="noopener">ansehen ↗</a>
<?php endif; ?>
            </p>
          </div>
          <form class="admin-item__status" method="post" action="<?= ADMIN_URL ?>" data-autosubmit>
            <input type="hidden" name="action" value="status">
            <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
            <input type="hidden" name="id" value="<?= e($v['id']) ?>">
            <label class="visually-hidden" for="s-<?= e($v['id']) ?>">Status von <?= e($v['titel']) ?></label>
            <select id="s-<?= e($v['id']) ?>" name="status" class="status-select status-select--<?= e($v['status']) ?>">
<?php foreach (VEHICLE_STATUS as $key => $label): ?>
              <option value="<?= e($key) ?>"<?= $v['status'] === $key ? ' selected' : '' ?>><?= e($label) ?></option>
<?php endforeach; ?>
            </select>
            <noscript><button class="btn btn--light btn--sm" type="submit">OK</button></noscript>
          </form>
          <div class="admin-item__actions">
<?php foreach (['hoch' => ['Nach oben', 'arrow-up', $i === 0], 'runter' => ['Nach unten', 'chevron-down', $i === count($ids) - 1]] as $dir => [$label, $iconName, $disabled]): ?>
            <form method="post" action="<?= ADMIN_URL ?>">
              <input type="hidden" name="action" value="move">
              <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
              <input type="hidden" name="id" value="<?= e($v['id']) ?>">
              <input type="hidden" name="richtung" value="<?= $dir ?>">
              <button class="icon-btn" type="submit" aria-label="<?= e($label) ?>: <?= e($v['titel']) ?>"<?= $disabled ? ' disabled' : '' ?>><?= icon($iconName) ?></button>
            </form>
<?php endforeach; ?>
            <a class="btn btn--primary btn--sm" href="<?= ADMIN_URL ?>?id=<?= e($v['id']) ?>">Bearbeiten</a>
          </div>
        </li>
<?php endforeach; ?>
      </ul>
<?php endif; ?>

<?php elseif ($view === 'edit'): ?>
      <p class="admin-back"><a href="<?= ADMIN_URL ?>"><?= icon('arrow-left') ?> Zurück zur Liste</a></p>

<?php if ($editing): ?>
      <section class="form-card admin-photos" id="fotos" aria-labelledby="fotos-title"
               data-photos data-id="<?= e($editing['id']) ?>" data-csrf="<?= e($csrf) ?>" data-max="<?= PHOTO_MAX ?>">
        <div class="admin-toolbar">
          <h2 id="fotos-title">Fotos <span class="muted" data-photo-count>(<?= count(vehicle_images($editing)) ?>)</span></h2>
          <label class="btn btn--primary btn--sm admin-upload">
            <?= icon('camera') ?> Fotos hinzufügen
            <input type="file" accept="image/*" multiple data-photo-input class="visually-hidden">
          </label>
        </div>
        <p class="muted">Das erste Foto ist das Titelbild. Fotos werden automatisch verkleinert. Tipp: Querformat, ohne Kennzeichen.</p>
        <p class="form-status" data-photo-status role="status" aria-live="polite"></p>
        <ol class="admin-photos__grid" data-photo-grid>
<?php foreach (photo_list($editing) as $photo): ?>
          <li class="admin-photo" data-name="<?= e($photo['name']) ?>"><img src="<?= e($photo['src']) ?>" alt=""></li>
<?php endforeach; ?>
        </ol>
        <noscript><p class="form-status is-error">Zum Hochladen von Fotos bitte JavaScript aktivieren.</p></noscript>
        <template data-photo-tools>
          <div class="admin-photo__tools">
            <button class="icon-btn" type="button" data-photo-left aria-label="Nach vorne"><?= icon('arrow-left') ?></button>
            <button class="icon-btn" type="button" data-photo-right aria-label="Nach hinten"><?= icon('arrow-right') ?></button>
            <button class="icon-btn icon-btn--danger" type="button" data-photo-delete aria-label="Foto löschen"><?= icon('trash') ?></button>
          </div>
        </template>
      </section>
<?php endif; ?>

      <form class="form-card form admin-form" method="post" action="<?= ADMIN_URL ?>" novalidate>
        <h2><?= $editing ? 'Daten bearbeiten' : 'Neues Fahrzeug' ?></h2>
<?php if (!$editing): ?>
        <p class="muted">Nach dem Speichern können Sie Fotos hinzufügen.</p>
<?php endif; ?>
        <input type="hidden" name="action" value="save">
        <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
        <input type="hidden" name="id" value="<?= e($editing['id'] ?? '') ?>">

<?php admin_field('titel', 'Titel', $form, $errors, ['required' => 'required', 'maxlength' => 120, 'placeholder' => 'z. B. VW Golf 7 Variant 1.6 TDI']); ?>

        <div class="form-row">
          <div class="field">
            <label for="f-art">Fahrzeugart</label>
            <select id="f-art" name="art">
<?php foreach (VEHICLE_TYPES as $key => [$label]): ?>
              <option value="<?= e($key) ?>"<?= $form['art'] === $key ? ' selected' : '' ?>><?= e($label) ?></option>
<?php endforeach; ?>
            </select>
          </div>
          <div class="field">
            <label for="f-status">Status</label>
            <select id="f-status" name="status">
<?php foreach (VEHICLE_STATUS as $key => $label): ?>
              <option value="<?= e($key) ?>"<?= $form['status'] === $key ? ' selected' : '' ?>><?= e($label) ?></option>
<?php endforeach; ?>
            </select>
          </div>
<?php admin_field('preis', 'Preis in €', $form, $errors, ['inputmode' => 'numeric', 'hint' => '(leer = auf Anfrage)', 'placeholder' => '11.900']); ?>
        </div>

        <div class="form-row">
<?php admin_field('marke', 'Marke', $form, $errors, ['maxlength' => 60, 'hint' => '(optional)']); ?>
<?php admin_field('modell', 'Modell', $form, $errors, ['maxlength' => 60, 'hint' => '(optional)']); ?>
<?php admin_field('erstzulassung', 'Erstzulassung', $form, $errors, ['maxlength' => 20, 'placeholder' => '03/2017', 'hint' => '(optional)']); ?>
        </div>

        <div class="form-row">
<?php admin_field('km', 'Kilometerstand', $form, $errors, ['inputmode' => 'numeric', 'placeholder' => '128.500', 'hint' => '(optional)']); ?>
<?php admin_field('betriebsstunden', 'Betriebsstunden', $form, $errors, ['inputmode' => 'numeric', 'hint' => '(Landmaschinen)']); ?>
<?php admin_field('leistung_ps', 'Leistung in PS', $form, $errors, ['inputmode' => 'numeric', 'hint' => '(optional)']); ?>
        </div>

        <div class="form-row">
<?php admin_field('kraftstoff', 'Kraftstoff', $form, $errors, ['list' => 'l-kraftstoff', 'maxlength' => 40, 'hint' => '(optional)']); ?>
<?php admin_field('getriebe', 'Getriebe', $form, $errors, ['list' => 'l-getriebe', 'maxlength' => 40, 'hint' => '(optional)']); ?>
<?php admin_field('farbe', 'Farbe', $form, $errors, ['maxlength' => 40, 'hint' => '(optional)']); ?>
<?php admin_field('pickerl_bis', 'Pickerl bis', $form, $errors, ['maxlength' => 20, 'placeholder' => '05/2027', 'hint' => '(optional)']); ?>
        </div>
        <datalist id="l-kraftstoff"><option value="Benzin"><option value="Diesel"><option value="Elektro"><option value="Hybrid (Benzin/Elektro)"><option value="Plug-in-Hybrid"><option value="Autogas (LPG)"></datalist>
        <datalist id="l-getriebe"><option value="Schaltgetriebe"><option value="Automatik"></datalist>

        <div class="field">
          <label for="f-beschreibung">Beschreibung <span class="optional">(optional – Leerzeile = neuer Absatz)</span></label>
          <textarea id="f-beschreibung" name="beschreibung" rows="6" maxlength="5000"><?= e($form['beschreibung']) ?></textarea>
        </div>
        <div class="field">
          <label for="f-ausstattung">Ausstattung <span class="optional">(optional – eine Zeile pro Punkt)</span></label>
          <textarea id="f-ausstattung" name="ausstattung" rows="6" placeholder="Klimaautomatik&#10;Tempomat&#10;Sitzheizung"><?= e(implode("\n", $form['ausstattung'])) ?></textarea>
        </div>

        <div class="btn-row">
          <button class="btn btn--primary" type="submit"><?= icon('check') ?> Speichern</button>
          <a class="btn btn--light" href="<?= ADMIN_URL ?>">Abbrechen</a>
        </div>
      </form>

<?php if ($editing): ?>
      <form class="admin-delete" method="post" action="<?= ADMIN_URL ?>"
            data-confirm="„<?= e($editing['titel']) ?>“ mit allen Fotos endgültig löschen? Tipp: Für verkaufte Fahrzeuge besser den Status „Verkauft“ wählen.">
        <input type="hidden" name="action" value="delete">
        <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
        <input type="hidden" name="id" value="<?= e($editing['id']) ?>">
        <button class="btn btn--danger btn--sm" type="submit"><?= icon('trash') ?> Fahrzeug löschen</button>
      </form>
<?php endif; ?>
<?php endif; ?>

    </div>
  </section>
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>
