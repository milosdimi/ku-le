<?php
require __DIR__ . '/inc/init.php';

$page = [
    'title'       => 'Datenschutzerklärung | Ku-Le Cars Kufstein',
    'description' => 'Datenschutzerklärung von Ku-Le Cars: welche Daten wir verarbeiten, warum und welche Rechte Sie haben. Keine Cookies, kein Tracking.',
    'path'        => '/datenschutz',
];

require __DIR__ . '/partials/head.php';

/*
 * TODO Milos – vor Veröffentlichung prüfen:
 *  - Hosting: Standort des Namecheap-Servers (USA oder EU?) → Abschnitt "Hosting" anpassen;
 *    bei USA: Rechtsgrundlage Drittlandtransfer ergänzen (DPF-Zertifizierung / Standardvertragsklauseln),
 *    Auftragsverarbeitungsvertrag (DPA) bei Namecheap prüfen/abschließen
 *  - Speicherdauer der Server-Logs bei Namecheap
 *  - Wie lange Anfragen im Postfach aufbewahrt werden (mit Kunden klären)
 *  - Text am besten einmal mit einem Generator (z. B. WKO-Muster) abgleichen
 */
?>

<main id="inhalt" tabindex="-1">
  <header class="page-head">
    <div class="container">
      <h1>Datenschutzerklärung</h1>
      <p>Der Schutz Ihrer persönlichen Daten ist uns wichtig. Hier erfahren Sie, welche Daten wir verarbeiten und welche Rechte Sie haben.</p>
    </div>
  </header>

  <section class="section">
    <div class="container prose">

      <h2>1. Verantwortlicher</h2>
      <p>
        <?= e(cfg('company.legal_name')) ?><br>
        Inhaber: <?= e(cfg('company.owner')) ?><br>
        <?= e(cfg('address.street')) ?>, <?= e(cfg('address.zip')) ?> <?= e(cfg('address.city')) ?>, Österreich<br>
        Telefon: <a href="tel:<?= e(cfg('contact.phone')) ?>"><?= e(cfg('contact.phone_display')) ?></a><br>
        E-Mail: <a href="mailto:<?= e(cfg('contact.email')) ?>"><?= e(cfg('contact.email')) ?></a>
      </p>

      <h2>2. Das Wichtigste in Kürze</h2>
      <ul>
        <li>Diese Website verwendet <strong>keine Cookies</strong> und <strong>kein Tracking</strong>.</li>
        <li>Alle Schriften, Bilder und Scripts werden von unserem eigenen Server geladen – es werden <strong>keine Daten an Google oder andere Drittanbieter</strong> übertragen.</li>
        <li>Daten, die Sie uns über ein Formular, per E-Mail, Telefon oder WhatsApp senden, verwenden wir ausschließlich zur Bearbeitung Ihrer Anfrage.</li>
      </ul>

      <h2>3. Hosting und Server-Logfiles</h2>
      <p>
        Diese Website wird beim Anbieter Namecheap, Inc. (USA) gehostet.
        Beim Aufruf der Website speichert der Server automatisch technische Daten in sogenannten Logfiles:
        IP-Adresse, Datum und Uhrzeit, aufgerufene Seite, übertragene Datenmenge, Browser und Betriebssystem sowie
        die zuvor besuchte Seite (Referrer).
      </p>
      <p>
        Diese Daten sind für den sicheren und stabilen Betrieb der Website erforderlich (Rechtsgrundlage:
        Art. 6 Abs. 1 lit. f DSGVO – berechtigtes Interesse) und werden nach kurzer Zeit automatisch gelöscht.
      </p>

      <h2>4. Kontakt- und Ankaufsformular</h2>
      <p>
        Wenn Sie uns über ein Formular eine Anfrage senden, verarbeiten wir die von Ihnen eingegebenen Daten
        (z. B. Name, E-Mail-Adresse, Telefonnummer, Fahrzeugdaten, Fotos, Nachricht). Die Daten werden direkt von unserem
        Server per E-Mail an uns übermittelt – es ist kein externer Formular-Dienst beteiligt.
      </p>
      <p>
        Zweck ist die Bearbeitung Ihrer Anfrage bzw. die Erstellung eines Angebots (Rechtsgrundlage: Art. 6 Abs. 1
        lit. b DSGVO – vorvertragliche Maßnahmen, sowie Art. 6 Abs. 1 lit. a DSGVO – Ihre Einwilligung).
        Die Daten werden gelöscht, sobald Ihre Anfrage erledigt ist und keine gesetzlichen Aufbewahrungspflichten
        (z. B. bei Abschluss eines Kaufvertrags) bestehen.
      </p>
      <p>
        Zum Schutz vor Missbrauch wird Ihre IP-Adresse in verschlüsselter (gehashter) Form für höchstens
        10 Minuten gespeichert, um zu viele Anfragen in kurzer Zeit zu verhindern.
      </p>

      <h2>5. Kontakt per E-Mail, Telefon und WhatsApp</h2>
      <p>
        Wenn Sie uns per E-Mail oder telefonisch kontaktieren, verarbeiten wir Ihre Angaben zur Bearbeitung
        Ihrer Anfrage (Art. 6 Abs. 1 lit. b bzw. f DSGVO).
      </p>
      <p>
        Unsere Website enthält Links zu WhatsApp. Erst wenn Sie einen solchen Link anklicken, werden Sie zu
        WhatsApp (WhatsApp Ireland Limited, Meta) weitergeleitet. Für die Verarbeitung Ihrer Daten durch WhatsApp
        gilt die Datenschutzerklärung von WhatsApp. Ohne Klick werden keine Daten an WhatsApp übertragen.
      </p>

      <h2>6. Links zu Social Media und Google Maps</h2>
      <p>
        Die Links zu Facebook, Instagram und Google Maps sind einfache Links. Es werden keine Inhalte dieser Anbieter
        auf unserer Website eingebunden und keine Daten übertragen, solange Sie den Link nicht anklicken.
      </p>

      <h2>7. Ihre Rechte</h2>
      <p>Sie haben jederzeit das Recht auf:</p>
      <ul>
        <li>Auskunft über Ihre gespeicherten Daten (Art. 15 DSGVO)</li>
        <li>Berichtigung unrichtiger Daten (Art. 16 DSGVO)</li>
        <li>Löschung (Art. 17 DSGVO)</li>
        <li>Einschränkung der Verarbeitung (Art. 18 DSGVO)</li>
        <li>Datenübertragbarkeit (Art. 20 DSGVO)</li>
        <li>Widerspruch gegen die Verarbeitung (Art. 21 DSGVO)</li>
        <li>Widerruf einer Einwilligung mit Wirkung für die Zukunft (Art. 7 Abs. 3 DSGVO)</li>
      </ul>
      <p>
        Wenden Sie sich dazu einfach an <a href="mailto:<?= e(cfg('contact.email')) ?>"><?= e(cfg('contact.email')) ?></a>.
      </p>
      <p>
        Wenn Sie der Meinung sind, dass die Verarbeitung Ihrer Daten gegen das Datenschutzrecht verstößt, können Sie
        sich bei der Österreichischen Datenschutzbehörde beschweren: Barichgasse 40–42, 1030 Wien,
        <a href="https://www.dsb.gv.at" target="_blank" rel="noopener">www.dsb.gv.at</a>.
      </p>

      <h2>8. Änderungen</h2>
      <p>
        Wir passen diese Datenschutzerklärung an, wenn sich die Website oder die rechtlichen Vorgaben ändern.
        Stand: Dezember 2026
      </p>
    </div>
  </section>
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>
