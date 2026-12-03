<?php
require __DIR__ . '/inc/init.php';

$page = [
    'title'       => 'Datenschutzerklärung | Ku-Le Cars Kufstein',
    'description' => 'Datenschutzerklärung von Ku-Le Cars: welche Daten wir verarbeiten, warum und welche Rechte Sie haben. Keine Cookies, kein Tracking, keine Drittanbieter.',
    'path'        => '/datenschutz',
];

$hostingUs = cfg('hosting.region') !== 'eu';
$hostingPlace = $hostingUs ? 'einem Rechenzentrum in Phoenix (Arizona, USA)' : 'einem Rechenzentrum in Amsterdam (Niederlande)';
$months = (int) cfg('retention.inquiry_months');
$years = (int) cfg('retention.contract_years');

require __DIR__ . '/partials/head.php';

/*
 * Hinweise für die Pflege:
 *  - Serverstandort: inc/config.php → hosting.region ('us' oder 'eu')
 *  - Aufbewahrungsfristen: inc/config.php → retention
 *  - Neue Dienste (z. B. Google-Bewertungen einbinden, Analytics, Karten-iFrame) MÜSSEN hier ergänzt werden.
 */
?>

<main id="inhalt" tabindex="-1">
  <header class="page-head">
    <div class="container">
      <h1>Datenschutzerklärung</h1>
      <p>Der Schutz Ihrer persönlichen Daten ist uns wichtig. Hier erfahren Sie, welche Daten wir verarbeiten, wofür und welche Rechte Sie haben.</p>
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
      <p>Ein Datenschutzbeauftragter ist für unser Unternehmen gesetzlich nicht vorgeschrieben.</p>

      <h2>2. Das Wichtigste in Kürze</h2>
      <ul>
        <li>Diese Website setzt <strong>keine Cookies</strong> und verwendet <strong>kein Tracking</strong> und keine Analyse-Tools.</li>
        <li>Schriften, Bilder, Videos, die Karte und alle Scripts kommen von unserem eigenen Webspace – beim Besuch werden <strong>keine Daten an Google, Meta oder andere Drittanbieter</strong> übertragen.</li>
        <li>Was Sie uns über ein Formular, per E-Mail, Telefon oder WhatsApp senden, verwenden wir nur zur Bearbeitung Ihrer Anfrage. Wir verkaufen keine Daten und geben sie nicht für Werbung weiter.</li>
      </ul>

      <h2>3. Hosting und Server-Logfiles</h2>
      <p>
        Website und E-Mail-Postfächer werden bei <?= e(cfg('hosting.provider')) ?> auf einem Server in
        <?= e($hostingPlace) ?> betrieben. Namecheap verarbeitet die Daten als Auftragsverarbeiter
        ausschließlich in unserem Auftrag (Art. 28 DSGVO).
      </p>
<?php if ($hostingUs): ?>
      <p>
        Da sich der Server in den USA befindet, werden Daten in ein Land außerhalb der EU übermittelt.
        Grundlage dafür sind die von der EU-Kommission beschlossenen Standardvertragsklauseln im
        Auftragsverarbeitungsvertrag mit Namecheap (Art. 46 Abs. 2 lit. c DSGVO). Wir weisen darauf hin, dass in den USA
        ein niedrigeres Datenschutzniveau als in der EU bestehen kann und US-Behörden unter Umständen Zugriff auf Daten
        verlangen können.
      </p>
<?php endif; ?>
      <p>
        Bei jedem Aufruf der Website speichert der Server automatisch technische Daten (Server-Logfiles):
        IP-Adresse, Datum und Uhrzeit, aufgerufene Adresse, Statuscode, übertragene Datenmenge, Browser und Betriebssystem
        sowie die zuvor besuchte Seite (Referrer). Diese Daten brauchen wir, um die Website sicher und stabil zu betreiben
        und Angriffe zu erkennen (Art. 6 Abs. 1 lit. f DSGVO – berechtigtes Interesse). Sie werden nicht mit anderen Daten
        zusammengeführt und nach kurzer Zeit automatisch gelöscht.
      </p>
      <p>Die Verbindung zur Website ist durchgehend verschlüsselt (HTTPS).</p>

      <h2>4. Ankauf-Anfrage und Kontaktformular</h2>
      <p>
        Wenn Sie uns über ein Formular eine Anfrage senden, verarbeiten wir die Angaben, die Sie eingeben:
        Name, Telefonnummer, E-Mail-Adresse (falls angegeben), Fahrzeugdaten (z. B. Art, Marke, Modell, Baujahr,
        Kilometerstand, Zustand, Wunschpreis), Ihre Nachricht und – falls Sie welche hochladen – Fotos.
        Die Daten werden von unserem Server direkt per verschlüsselter E-Mail an unser Postfach übermittelt.
        Es ist kein externer Formular-Dienst beteiligt.
      </p>
      <p>
        <strong>Zweck:</strong> Bearbeitung Ihrer Anfrage und Erstellung eines Angebots.<br>
        <strong>Rechtsgrundlage:</strong> Art. 6 Abs. 1 lit. b DSGVO (Anfrage vor einem möglichen Vertrag) sowie
        Ihre Einwilligung, die Sie mit dem Häkchen beim Absenden geben (Art. 6 Abs. 1 lit. a DSGVO). Sie können die
        Einwilligung jederzeit per E-Mail widerrufen.<br>
        <strong>Pflichtangaben:</strong> Ohne Name und Telefonnummer bzw. E-Mail-Adresse können wir Ihre Anfrage nicht
        beantworten. Alle anderen Angaben sind freiwillig.
      </p>
      <p>
        <strong>Fotos:</strong> Bitte laden Sie nur Fotos des Fahrzeugs hoch – möglichst ohne erkennbare Personen und
        ohne lesbares Kennzeichen, falls nicht nötig. Bei aktiviertem JavaScript werden Fotos vor dem Senden in Ihrem
        Browser verkleinert; dabei werden auch eingebettete Zusatzdaten wie der Aufnahmeort (GPS) entfernt.
      </p>
      <p>
        <strong>Zwischenspeicher im Browser:</strong> Damit Ihre Eingaben im Ankauf-Formular beim Neuladen der Seite
        nicht verloren gehen, werden sie im Speicher Ihres Browsers (sessionStorage) abgelegt. Diese Daten verlassen Ihr
        Gerät nicht, sind kein Cookie und werden beim Schließen des Tabs bzw. nach dem Absenden automatisch gelöscht.
        Dies ist für die von Ihnen gewünschte Funktion technisch erforderlich (§ 165 Abs. 3 TKG 2021).
      </p>
      <p>
        <strong>Schutz vor Missbrauch:</strong> Um massenhafte Spam-Anfragen zu verhindern, speichern wir Ihre
        IP-Adresse in unkenntlich gemachter (gehashter) Form für höchstens 10 Minuten
        (Art. 6 Abs. 1 lit. f DSGVO).
      </p>

      <h2>5. Kontakt per E-Mail, Telefon und WhatsApp</h2>
      <p>
        Wenn Sie uns per E-Mail oder telefonisch kontaktieren, verarbeiten wir Ihre Angaben zur Bearbeitung Ihrer
        Anfrage (Art. 6 Abs. 1 lit. b DSGVO bzw. lit. f DSGVO bei allgemeinen Anfragen).
      </p>
      <p>
        Unsere Website enthält Links zu WhatsApp. Erst wenn Sie einen solchen Link anklicken, öffnet sich WhatsApp
        (WhatsApp Ireland Limited, Irland – ein Unternehmen der Meta-Gruppe). Ab dann gilt die
        Datenschutzerklärung von WhatsApp; Meta kann Daten dabei auch in die USA übermitteln. Ohne Klick werden keine
        Daten an WhatsApp übertragen. Wenn Sie das nicht möchten, erreichen Sie uns jederzeit per Telefon, E-Mail oder
        Formular.
      </p>

      <h2>6. Speicherdauer</h2>
      <ul>
        <li>Anfragen, aus denen kein Geschäft entsteht: Löschung spätestens <?= $months ?> Monate nach der letzten Nachricht.</li>
        <li>Kommt ein Kauf oder Verkauf zustande: Aufbewahrung der Unterlagen für <?= $years ?> Jahre, weil wir gesetzlich dazu verpflichtet sind (§ 132 BAO, § 212 UGB).</li>
        <li>Server-Logfiles und gehashte IP-Adressen: siehe oben (kurzfristig, automatische Löschung).</li>
      </ul>

      <h2>7. Empfänger Ihrer Daten</h2>
      <p>
        Ihre Daten erhalten nur wir selbst und unser Hosting-Anbieter Namecheap als Auftragsverarbeiter (siehe Punkt 3).
        Falls für ein Geschäft nötig, geben wir Daten an Steuerberater oder Behörden (z. B. für die Ab- oder Ummeldung
        eines Fahrzeugs) weiter, soweit wir dazu gesetzlich verpflichtet sind oder es zur Vertragserfüllung braucht.
        Eine automatisierte Entscheidungsfindung oder Profiling findet nicht statt.
      </p>

      <h2>8. Links zu Facebook, Instagram und Google Maps</h2>
      <p>
        Die Links zu Facebook, Instagram und Google Maps („Route planen“) sind einfache Links. Inhalte dieser Anbieter
        sind nicht eingebunden – die Karte auf unserer Startseite ist ein Bild auf unserem eigenen Server
        (Kartendaten © OpenStreetMap-Mitwirkende). Erst wenn Sie einen Link anklicken, gelangen Sie zum jeweiligen Anbieter;
        dann gilt dessen Datenschutzerklärung.
      </p>

      <h2>9. Ihre Rechte</h2>
      <p>Sie haben jederzeit das Recht auf:</p>
      <ul>
        <li>Auskunft über Ihre gespeicherten Daten (Art. 15 DSGVO)</li>
        <li>Berichtigung unrichtiger Daten (Art. 16 DSGVO)</li>
        <li>Löschung (Art. 17 DSGVO)</li>
        <li>Einschränkung der Verarbeitung (Art. 18 DSGVO)</li>
        <li>Datenübertragbarkeit (Art. 20 DSGVO)</li>
        <li>Widerspruch gegen eine Verarbeitung auf Grundlage berechtigter Interessen (Art. 21 DSGVO)</li>
        <li>Widerruf einer Einwilligung mit Wirkung für die Zukunft (Art. 7 Abs. 3 DSGVO)</li>
      </ul>
      <p>
        Eine kurze Nachricht an <a href="mailto:<?= e(cfg('contact.email')) ?>"><?= e(cfg('contact.email')) ?></a> genügt.
      </p>
      <p>
        Wenn Sie meinen, dass wir Ihre Daten nicht rechtmäßig verarbeiten, können Sie sich bei der Österreichischen
        Datenschutzbehörde beschweren: Barichgasse 40–42, 1030 Wien,
        <a href="https://www.dsb.gv.at" target="_blank" rel="noopener">www.dsb.gv.at</a>.
      </p>

      <h2>10. Änderungen</h2>
      <p>
        Wir passen diese Datenschutzerklärung an, wenn sich die Website oder die rechtlichen Vorgaben ändern.
        Stand: Dezember 2026
      </p>
    </div>
  </section>
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>
