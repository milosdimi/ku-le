# Ku-Le Cars – Relaunch-Plan (Stand: 03.12.2026)

Ziel: Seite modernisieren, schneller machen, rechtlich sauber, besser in Google (SEO),
in Antwort-Boxen (AEO) und in KI-Antworten wie ChatGPT/Gemini/Perplexity (GEO).

**Leitprinzip: null externe Verbindungen.** Keine CDNs, kein Google Fonts, kein Google-Maps-iFrame,
kein Formspree. Alles liegt auf dem eigenen Server.

---

## 0. Fakten, Entscheidungen, offene Fragen

### Geklärt
- **Hosting + Domain:** Namecheap, cPanel, Server LiteSpeed (`.htaccess` funktioniert, PHP vorhanden)
- **Deployment:** cPanel *Git™ Version Control* → Repo `milosdimi/ku-le`, Branch `main`
- **Repository Path = Webroot:** `/home/dimiogei/ku-le.cc` → **jede Datei im Repo ist öffentlich!**
  → interne Dateien (`*.md`, `.cpanel.yml`, `partials/`, `config` …) per `.htaccess` sperren
- **Geschäft:** Ankauf **und** Verkauf – Autos, Mopeds/Motorräder, Landmaschinen, Nutzfahrzeuge ("Allrounder")
- Live-Check 03.12.2026: `.git/` gesperrt (403) ✅ · `ku-le.cc` und `www.ku-le.cc` beide 200, kein Redirect ❌ ·
  keine Security-Header ❌ · `index.html` seit 26.03.2025 nicht geändert

### Entscheidungen (03.12.2026)
| Thema | Entscheidung | Warum |
|---|---|---|
| Bootstrap | **Komplett ersetzen** durch eigenes, schlankes CSS + ~20 Zeilen JS | keine Fremd-Abhängigkeit, ~200 KB weniger; Carousel fällt eh weg |
| Bootstrap Icons | **Inline-SVG** (nur die ~15 benötigten Icons) | keine Icon-Font, kein CDN |
| Fonts | Josefin Sans **lokal** als `woff2` | DSGVO, Speed |
| Header/Footer | **PHP-Includes** (`partials/header.php`, `partials/footer.php`) | einmal pflegen, serverseitig = SEO-sicher, kein Build nötig |
| URLs | Saubere URLs: `/ankauf`, `/fahrzeuge`, `/impressum`, `/datenschutz` + **301** von alten `.html` | modern, SEO-freundlich |
| Formulare | **Eigenes `send.php`**: SMTP-Login über `web@ku-le.cc` (eigener Mini-Client `inc/smtp.php`), Fallback `mail()` | keine Daten an Dritte; ohne SMTP setzt Exim eine `Sender: dimiogei@…`-Zeile. Passwort in `/home/dimiogei/ku-le-mail.php` (außerhalb Webroot, nie im Git) |
| Karte | **Statisches Kartenbild (lokal) + Link** "Route in Google Maps öffnen" | null externe Verbindung, kein Consent |
| Fahrzeugbestand | `data/fahrzeuge.json`, **von PHP serverseitig** gerendert | Google & KI-Crawler sehen alle Fahrzeuge |
| Cookie-Banner | **entfällt** (keine Cookies, keine externen Dienste) | ehrlicher, schneller, kein Consent nötig |
| Ankauf-Formular | **Multi-Step-Funnel mit Klick-Kacheln** (Icons) statt langem Formular | Leute brechen bei langen Formularen nach 2–3 Feldern ab |
| PHP-Version | Code läuft ab **8.1** (Server aktuell 8.1, gilt für alle 36 Domains) | 8.1 ist seit 12/2025 ohne Security-Updates → später global auf 8.3 heben, vorher alte Projekte prüfen |

### Noch offen
- [ ] **Echte Firmendaten fürs Impressum** (Milos besorgt: FN, Firmenbuchgericht, UID, Gewerbe) → in `inc/config.php` eintragen
- [x] Richtige E-Mail: **`info@ku-le.cc`**
- [x] PHP-Version am Server: 8.1 (Account-Standard)
- [x] Postfach **`web@ku-le.cc`** angelegt (Absender der Formular-Mails, fängt Bounces)
- [ ] cPanel → *Email Deliverability* → bei ku-le.cc müssen **SPF und DKIM grün** sein
- [ ] Hosting-Standort Namecheap (USA/EU?) + Auftragsverarbeitungsvertrag → Datenschutz Abschnitt 3
- [ ] Logo als Vektor (SVG/AI/PDF) vom Kunden? Aktuell nur JPEG mit weißem Hintergrund
- [ ] Öffnungszeiten / Termin nur nach Vereinbarung?
- [ ] Wo werden Fahrzeuge aktuell inseriert? (willhaben.at? mobile.de? autoscout24?)
- [ ] Echte Fotos: Platz, Team, Fahrzeuge
- [ ] Google-Unternehmensprofil vorhanden? Link + Bewertungen?
- [ ] Geschäftliche Facebook-/Instagram-Seite? (aktuell private Profile verlinkt)
- [ ] Einzugsgebiet: nur Tirol oder ganz Österreich (+ Bayern)?
- [ ] Domain `ku-le.cc` verlängern + Auto-Renew; zusätzlich `ku-le.at` sichern?

---

## 1. Kritisch – Fehler & Recht

### 1.1 Recht / DSGVO
- [ ] **Impressum hat Fake-Daten**: `FN 123456a`, `ATU12345678`, `Handelsgericht Wien`
      (für Kufstein: Landesgericht Innsbruck) → echte Daten
- [ ] Impressum ergänzen: WKO Tirol, Gewerbe, Berufsrecht (GewO)
- [ ] Absatz EU-OS-Plattform entfernen (Plattform 2025 eingestellt)
- [ ] Datenschutzerklärung neu: Hosting (Namecheap), Server-Logs, Kontaktformular (eigener Server),
      WhatsApp-/Telefon-Links, Speicherdauer, Betroffenenrechte, Beschwerde bei dsb.gv.at
- [ ] Formulare: Pflicht-Hinweis/Checkbox Datenschutz

### 1.2 Bugs (werden beim Umbau automatisch behoben)
- [x] Hero-Titel doppelt (Typewriter hängt Text an vorhandenen `<h1>` an)
- [x] **Canonical auf allen Seiten = Startseite** → Unterseiten werden nicht indexiert
- [x] `og:image` → `img/ku-le-preview.jpg` existiert nicht
- [x] www / ohne www / andere Hostnamen uneinheitlich + kein 301
- [x] Formular zeigt bei Fehler nichts an
- [x] Unterseiten: Cookie-Banner & Scroll-Top ohne JS, Navi immer "Home" aktiv
- [x] `send_mail.html`: doppeltes `<h1>`, indexierbar
- [x] SVG-Wellen: `fill: linear-gradient()` ungültig → schwarz
- [x] © 2024 fest im Footer
- [x] Impressum/Datenschutz: `bg-light` + weißer Text = schlecht lesbar
- [x] Bild `hero2.jpg` mit Kennzeichen „NICE ASS“ entfernt, Dollar-Bild entfernt

---

## 2. Neue Ordnerstruktur

```
ku-le.cc/                      (= Repo = Webroot)
├── index.php                  Startseite
├── ankauf.php                 Auto verkaufen (Formular)
├── fahrzeuge.php              Bestand (aus data/fahrzeuge.json)
├── kontakt.php                Kontakt (optional, sonst Sektion auf Startseite)
├── impressum.php
├── datenschutz.php
├── danke.php                  Bestätigung nach Formular (noindex)
├── 404.php
├── send.php                   Formular-Handler (POST) → SMTP
├── .htaccess                  Redirects, saubere URLs, Header, Sperren
├── robots.txt
├── sitemap.xml
├── llms.txt
├── site.webmanifest
├── partials/                  (per .htaccess gesperrt)
│   ├── head.php               <head>: Meta, OG, Canonical, Schema – pro Seite per Variablen
│   ├── header.php             Navigation (aktiver Link automatisch)
│   ├── footer.php
│   ├── icons.php              SVG-Icon-Funktion icon('phone')
│   └── mobile-bar.php         Sticky-Leiste Anrufen/WhatsApp/Anfrage
├── inc/                       (gesperrt)
│   ├── config.php             Firmendaten an EINER Stelle (Name, Tel, Adresse, Öffnungszeiten)
│   └── init.php               Hilfsfunktionen (e(), cfg(), asset(), Schema)
├── dev/router.php             nur lokal: saubere URLs für php -S (am Server gesperrt)
├── data/
│   └── fahrzeuge.json         Fahrzeugbestand – Milos pflegt nur diese Datei
└── assets/
    ├── css/style.css          eigenes CSS (CSS-Variablen, Grid, kein Bootstrap)
    ├── js/main.js             Navi-Toggle, Scroll-Top, Animationen, Fahrzeug-Filter
    ├── js/form.js             Validierung, Ladezustand, Fehlermeldungen
    ├── fonts/josefin-sans/*.woff2
    ├── img/                   hero/, fahrzeuge/, og/, map/ (AVIF/WebP + srcset)
    └── icons/                 favicon.ico, favicon.svg, apple-touch-icon.png, 192/512
```

**Keine Geheimnisse im Repo:** SMTP-Passwort liegt nur am Server in `/home/dimiogei/ku-le-mail.php`
(Vorlage: `inc/ku-le-mail.example.php`). SMTP-Host = Namecheap-Servername (`premium55.web-hosting.com`),
**nicht** `mail.ku-le.cc` (Zertifikat lautet auf `*.web-hosting.com`).

**Lokal entwickeln:** `php -S localhost:8000 dev/router.php` im Projektordner → http://localhost:8000
(Router ersetzt lokal die `.htaccess`; Formular-Mails landen in `dev/mails.log` statt im Postfach.)

---

## 3. Performance
- [ ] Bilder → AVIF/WebP + `srcset`, `width`/`height`, `loading="lazy"`, Hero `fetchpriority="high"`
- [ ] `car-9031576_640.png` (323 KB) → WebP
- [ ] Font preload (`woff2`), `font-display: swap`, nur benötigte Schnitte (Subset Latin)
- [ ] Logo als SVG/PNG (Dateiendung `.JPEG` groß geschrieben = riskant)
- [ ] Caching + Kompression in `.htaccess`
- [ ] Ziel: Lighthouse ≥ 95 überall (mobil)

---

## 4. SEO
- [ ] Pro Seite eigener `<title>`, `description`, Canonical, OG/Twitter (über `partials/head.php`)
- [ ] Keywords: *Autoankauf Kufstein, Auto verkaufen Tirol, Gebrauchtwagen Kufstein, Gebrauchtwagenhändler Tirol,
      Unfallauto verkaufen, Auto ohne Pickerl verkaufen, Motorrad Ankauf Tirol, Traktor/Landmaschinen Ankauf*
- [ ] Beschreibende Alt-Texte, saubere Überschriften-Hierarchie
- [ ] Mehr echter Text-Inhalt auf der Startseite
- [ ] Optional später: lokale Seiten (Wörgl, Kitzbühel, Innsbruck) – nur mit eigenem Text
- [ ] `sitemap.xml` neu (www, saubere URLs, inkl. `/fahrzeuge`), `robots.txt` aufräumen
      (`Disallow: /*.json$` raus, Sitemap-URL mit www)
- [ ] `lang="de-AT"`
- [ ] Google Search Console + Bing Webmaster Tools, Sitemap einreichen
- [ ] NAP (Name, Adresse, Telefon) überall identisch – kommt aus `inc/config.php`

---

## 5. AEO & GEO
- [ ] Schema.org **`AutoDealer`** (Adresse, `geo`, Öffnungszeiten, `areaServed`, `sameAs`, `priceRange`)
- [ ] **FAQ** + `FAQPage`-Schema (ohne Pickerl? Abholung? Bezahlung? Unterlagen? Abmeldung?)
- [ ] Ablauf "In 3 Schritten verkaufen" (`HowTo`)
- [ ] Pro Fahrzeug `Car`/`Vehicle` + `Offer` (serverseitig aus JSON)
- [ ] `BreadcrumbList`, `WebSite`, `ContactPage`
- [ ] **`llms.txt`**: Wer, Was, Wo, Kontakt, Leistungen – kurz & faktisch
- [ ] Eindeutige Fakten-Sätze im Text ("Ku-Le Cars ist ein Autohändler in Kufstein, Tirol, …")
- [ ] Verzeichnisse: Google Unternehmensprofil, Bing Places, Apple Business Connect, Herold, WKO Firmen A-Z
- [ ] Echte Google-Bewertungen verlinken/zitieren (kein Fake-`AggregateRating`)
- [ ] KI-Crawler in robots.txt erlauben (GPTBot, ClaudeBot, PerplexityBot, Google-Extended)

---

## 6. Design & Inhalt
- [ ] Ruhigeres, modernes Design, Dark-Blue beibehalten, Farben über CSS-Variablen vereinheitlichen
- [ ] Hero: **ein** starkes Bild, Botschaft "Ankauf & Verkauf", 2 Buttons (Fahrzeuge ansehen / Auto verkaufen)
- [ ] Kein Typewriter, keine Slider; dezente Einblend-Animationen mit `prefers-reduced-motion`
- [ ] Startseite-Sektionen: Vorteile · Was wir kaufen & verkaufen (Karten) · Neueste Fahrzeuge (3–6 aus JSON) ·
      Ablauf 3 Schritte · Bewertungen · FAQ · Kontakt + Kartenbild
- [ ] Navigation: Home | Fahrzeuge | Ankauf | Kontakt
- [ ] Impressum/Datenschutz im gleichen Design

---

## 7. Features
- [ ] **Fahrzeugbestand** `/fahrzeuge`:
  - [ ] Karten (Bild, Marke/Modell, Baujahr, km, Kraftstoff, Leistung, Preis), Badges "Neu" / "Verkauft"
  - [ ] Filter nach Kategorie (Auto / Moped & Motorrad / Landmaschine / Nutzfahrzeug) – funktioniert auch ohne JS
  - [ ] "Anfragen"-Button → WhatsApp mit Fahrzeugname vorausgefüllt
  - [ ] Optional: Detailseite `/fahrzeuge/<slug>` mit Bildergalerie
  - [ ] Kurze Anleitung `data/README` wie man ein Fahrzeug einträgt
- [ ] **Ankauf-Formular** neu (mehrstufig, Handy-freundlich): Fahrzeugart, Marke, Modell, Baujahr, km,
      Kraftstoff, Getriebe, Zustand, Pickerl bis, Unfall, PLZ, Wunschpreis, Nachricht,
      **Foto-Upload** (max. 5 Bilder, Größe/Typ geprüft, als Mail-Anhang)
- [ ] **PHP-Mailer** (`send.php`): Validierung, Honeypot + Zeitprüfung gegen Spam, Rate-Limit,
      Schutz vor Header-Injection, Antwort-Mail an Kunden (optional)
- [ ] **Sticky Mobile-Leiste**: 📞 Anrufen | 💬 WhatsApp | ✉️ Anfrage
- [ ] WhatsApp-Links mit vorausgefülltem Text
- [x] Kartenbild + "Route planen"-Link (assets/img/karte/standort.webp, OSM einmalig gerendert)
- [ ] 404-Seite, Favicon-Set, Web-Manifest
- [ ] Optional: Statistik ohne Cookies & ohne Fremdserver (z. B. selbst gehostetes Umami oder nur Server-Logs/AWStats in cPanel)

---

## 8. Barrierefreiheit
- [ ] `aria-label` für Icon-Links, deutsche Labels
- [ ] Kontrast ≥ 4.5:1, sichtbarer Fokus, Skip-Link, `<main>` überall
- [ ] `prefers-reduced-motion`

---

## 9. `.htaccess` / Sicherheit
- [ ] HTTPS erzwingen + **301 `ku-le.cc` → `www.ku-le.cc`**
- [ ] Saubere URLs: `/ankauf` → `ankauf.php`; 301 von `ankauf.html`, `impressum.html`,
      `datenschutzerklaerung.html` → `/datenschutz`, `send_mail.html` → `/`
- [ ] Sperren: `.git`, `*.md`, `partials/`, `inc/`, `.cpanel.yml`, `.editorconfig`, `.gitignore`
- [ ] `ErrorDocument 404 /404.php`
- [ ] Header: CSP `default-src 'self'` (ohne `'unsafe-inline'`), HSTS, `X-Content-Type-Options`,
      `Referrer-Policy`, `Permissions-Policy`, `X-Frame-Options`
- [ ] Caching + Kompression
- [ ] Nach Push: cPanel → Git → *Update from Remote* (prüfen ob nötig)

---

## 10. Test & Launch
- [ ] Lokal mit `php -S` testen, `php -l` auf alle Dateien
- [ ] Handy (iOS Safari, Android Chrome) + Desktop
- [ ] Lighthouse, Rich Results Test, Schema Validator
- [ ] Beide Formulare live testen (Mail kommt an? Spam-Ordner?)
- [ ] Alle alten URLs → 301 prüfen, keine 404
- [ ] Sitemap in Search Console neu einreichen

---

## Reihenfolge

1. ✅ **Phase 1 – Fundament** (03.12.2026): Ordnerstruktur, PHP-Partials + `config.php`, Fonts lokal,
   SVG-Icons, eigenes CSS (Bootstrap raus), `.htaccess`, `send.php`, robots/sitemap/llms.txt, Favicons
2. ✅ **Phase 2 – Design & Inhalt** (03.12.2026): neue Startseite (Hero, Ankauf/Verkauf, Fahrzeugarten,
   Ablauf, Vorteile, FAQ mit Schema, Kontakt), Ankauf, Impressum, Datenschutz, Danke, 404
   - [ ] Texte mit dem Kunden prüfen (v. a. FAQ, Vorteile – nichts versprechen, was nicht stimmt)
   - [ ] Echte Fotos statt Stockbilder
   - [x] Kartenbild (statisch, OpenStreetMap mit Quellenangabe) im Kontaktbereich – bei Umzug neu erzeugen lassen
3. **Phase 3 – Ankauf-Funnel** ✅ erledigt (Dezember 2026)
   - 6 Schritte: Fahrzeugart → Zustand → Pickerl → Baujahr & km → Marke/Modell/Fotos → Kontakt
   - Kacheln zentral in `inc/funnel.php` (neue Kachel = eine Zeile), Prüfung in `send.php` gegen dieselbe Liste
   - km wird bei Landmaschinen übersprungen (`skip_if`), Vorauswahl per Link `/ankauf?art=landmaschine`
   - Fotos: max. 5, im Browser auf 1600 px verkleinert, kommen als Mail-Anhang
   - Fortschrittsbalken, Zurück/Weiter, Auswahl bleibt bei Reload (sessionStorage; Fotos müssen neu gewählt werden → Hinweis)
   - Ohne JavaScript: alle Schritte untereinander als normales Formular
   - ✅ Startseiten-Kacheln verlinken auf `/ankauf?art=…`
   - ✅ Upload-Größe: Fotos werden im Browser auf 1600 px verkleinert (5 Fotos ≈ 2–3 MB) – Test-Mail mit Fotos kam an
4. **Phase 4 – Fahrzeugbestand** ✅ erledigt (Dezember 2026)
   - `/fahrzeuge` (Liste mit Filter nach Art), `/fahrzeuge/<id>` (Detail mit Fotogalerie, Eckdaten, Anrufen/WhatsApp/E-Mail)
   - Daten in `data/fahrzeuge.json` (gesperrt per .htaccess, nicht im Git), Fotos in `assets/img/fahrzeuge/<id>/`
   - Schema.org `Car`/`Vehicle` mit Angebot, `/sitemap.xml` wird automatisch erzeugt (sitemap.php)
   - Startseite: "Aktuelle Fahrzeuge" (nur wenn welche eingetragen sind), Karten "Was wir ankaufen" verlinken auf den Funnel
   - Leer = freundlicher Hinweis + "Suchwunsch per WhatsApp"
   - Lokal (php -S) erscheinen Beispiel-Fahrzeuge aus `dev/fahrzeuge.demo.json`, solange die echte Liste leer ist
   - ✅ Verwaltung `/verwaltung` (Dezember 2026) – siehe Abschnitt „Fahrzeuge pflegen“
   - ✅ Ortsseiten (Dezember 2026) – siehe Abschnitt „Ortsseiten“
5. **Phase 5 – Recht:** Impressum (echte Daten), Datenschutz
6. **Phase 6 – SEO/AEO/GEO:** Schema, FAQ, llms.txt, Sitemap, Search Console
7. **Phase 7 – Test & Launch**


---

## Fahrzeuge pflegen – Verwaltung `/verwaltung` (Dezember 2026)

Fahrzeuge werden **direkt am Server** gepflegt: https://www.ku-le.cc/verwaltung (Handy oder PC).
Kein Git, kein JSON von Hand.

### Einmalig einrichten (Milos)
1. Im Projektordner: `php dev/passwort.php` → Passwort eingeben (mind. 12 Zeichen).
2. Die Ausgabe zwischen „Ab hier kopieren“ und „Bis hier“ am Server speichern als
   **`/home/dimiogei/ku-le-verwaltung.php`** (cPanel → Dateimanager, eine Ebene ÜBER dem Website-Ordner,
   gleich wie `ku-le-mail.php`). Nie ins Git!
3. https://www.ku-le.cc/verwaltung öffnen → anmelden. Passwort Nikola persönlich geben (nicht per Mail/WhatsApp-Gruppe).
4. Passwort ändern = Schritt 1–2 wiederholen → alle Geräte sind automatisch abgemeldet.

### So arbeitet Nikola
- **Neues Fahrzeug** → Daten eintragen → Speichern → **Fotos hinzufügen** (mehrere auf einmal, werden im Handy
  verkleinert) → Status auf **Verfügbar** stellen. Neue Fahrzeuge starten als **Entwurf** (nicht online).
- Liste: Status direkt umstellen (Verfügbar / Reserviert / Verkauft / Entwurf), mit ↑ ↓ sortieren (oben = zuerst).
- Fotos: erstes Foto = Titelbild, mit ← → sortieren, Mülleimer = löschen.
- **Verkauft** → verschwindet aus der Liste, Link bleibt mit „verkauft“-Hinweis (für geteilte Links).
  Erst nach ein paar Wochen **löschen** (löscht auch alle Fotos).

### Technik / Sicherheit
- Daten: `data/fahrzeuge.json` (gesperrt per .htaccess), Sicherungen: `data/backup/fahrzeuge-1.json` … `-30.json` (die letzten 30 Speicherungen, im Kreis überschrieben; welche die neueste ist, sieht man am Datum im Dateimanager).
- Fotos: `assets/img/fahrzeuge/<id>/` – je Foto groß (1600 px) + klein (`-640`, für Listen/Vorschau). In `assets/` wird nie PHP ausgeführt.
- `data/*` und `assets/img/fahrzeuge/*` sind **nicht im Git** → „Update from Remote“ überschreibt nichts.
  Gesichert werden sie über das Namecheap-Backup (bei Bedarf über cPanel → Backup herunterladen).
- Anmeldung: signiertes Cookie (30 Tage, nur für `/verwaltung`), Schutz gegen fremde Formulare (CSRF),
  max. 5 Fehlversuche pro IP in 15 Minuten, Seite ist `noindex`.
  Das Cookie betrifft nur die Verwaltung, nicht die Besucher → Datenschutzerklärung („keine Cookies“) bleibt richtig.
- Lokal (`php -S`): Passwort **`test`**, solange es keine Zugangsdatei gibt. Beispiel-Fahrzeuge (`dev/fahrzeuge.demo.json`)
  erscheinen nur, solange lokal keine echten gespeichert sind.

---

## Ortsseiten – Autoankauf in der Region (Dezember 2026)

- Übersicht `/autoankauf`, je Ort `/autoankauf/<slug>`: Kufstein, Wörgl, Kirchbichl, Ebbs & Niederndorf,
  Söll/Scheffau/Ellmau, Kundl & Radfeld, Kramsach/Brixlegg/Rattenberg, Thiersee & Langkampfen
- **Alle Inhalte an einer Stelle:** `inc/orte.php` (Texte, Entfernungen, eigene Fragen, Nachbarorte). Vorlage: `ort.php`
- Jede Seite hat eigenen Text (sonst wertet Google sie als Kopie ab), Schema.org `Service` + `FAQPage` + Breadcrumb
- Footer-Spalte „Autoankauf in der Region“, Sitemap + llms.txt automatisch/ergänzt
- Neuer Ort: Eintrag in `inc/orte.php` ergänzen – Seite, Footer, Übersicht und Sitemap kommen automatisch
- [ ] **Nikola gegenlesen lassen:** stimmen die Ortsbeschreibungen? Entfernungen/Fahrzeiten sind ungefähre Werte
- [ ] Nach dem Launch: Sitemap in der Google Search Console einreichen, nach 4–8 Wochen prüfen, welche Orte Aufrufe bringen
- [ ] Später möglich: echte Fotos aus der Region statt des Ankauf-Bildes (eigenes Bild je Ort = noch besser für Google)

---

## Abschluss-Test live (06.12.2026) ✅

- 17 Seiten (Sitemap + Danke + 404): Status, genau eine h1, Canonical, noindex nur bei Danke/404, alle Bilder mit alt + Größe
- Keine doppelten Titel/Beschreibungen, 50 interne Links/Dateien ohne Fehler, externe Links (Facebook, Instagram, Maps, DSB, RIS, dimit) erreichbar
- Alte Adressen (`.html`, `/img/…`, `style.css`, `.php`, Slash am Ende) → 301 auf neue Seiten; ohne www / http → https://www
- Gesperrt (403): `inc/`, `partials/`, `dev/`, `data/`, `.git/`, `.htaccess`, `TODO.md`, `error_log`
- Sicherheits-Header (HSTS, CSP, X-Frame-Options …) aktiv, Brotli-Kompression, 1 Jahr Cache für CSS/JS/Bilder
- Echter Browser (Handy + PC): alle Seiten ohne JavaScript-Fehler, nichts zu breit, **keine einzige Anfrage an fremde Server**
- Ankauf-Formular: Vorauswahl per Link springt zu Schritt 2, Weiter-Logik funktioniert (nicht abgeschickt)
- Kleinigkeit (bewusst so gelassen): `http://ku-le.cc` braucht 2 Weiterleitungen (http→https→www), für Google unproblematisch

---

## Hero-Video & Bilder austauschen

**Jetzt:** `assets/video/hero.mp4` ist ein **Beispiel** (aus den 3 Hero-Fotos erzeugt, 15 s, ~1 MB).

- Video wird nur am Desktop geladen (Handy/Datensparmodus/"Bewegung reduzieren" → Foto)
- Video löschen = Startseite zeigt automatisch wieder das Foto
- Echtes Video: Original in `_roh/` legen (wird nicht hochgeladen) → Claude verkleinert es mit ffmpeg
  (Ziel: 1280×720 oder 1920×1080, ohne Ton, 10–20 s, 2–4 MB, `-movflags +faststart`) und ersetzt `assets/video/hero.mp4`

**Hero-Fotos** (`assets/img/hero/`): je Seite 3 Größen `-640`, `-1024`, `-1280` als WebP
(`home-*` Startseite, `ankauf-*` Auto verkaufen, `fahrzeuge-*` Fahrzeuge). Echte Fotos → `_roh/` → Claude erzeugt die Größen.
Hinweis: `home` wird per CSS gespiegelt (Auto schaut nach links) – bei neuem Foto prüfen.

---

## Datenschutz – Stand Dezember 2026

- [x] Text überarbeitet (Hosting USA + Standardvertragsklauseln, Fotos/GPS, sessionStorage § 165 TKG, Speicherdauer, Empfänger, WhatsApp, OSM-Karte)
- [ ] **Milos:** Serverstandort bestätigen (Namecheap-Support/Live-Chat fragen: "In which datacenter is server premium55?").
      IP 198.54.120.151 = US-Netz von Namecheap, Ping ~200 ms → sehr wahrscheinlich Phoenix (USA).
- [ ] **Milos:** DPA im Browser öffnen (namecheap.com/legal/universal/data-processing-addendum) und nach
      "Standard Contractual Clauses" suchen – der Text verweist darauf. Falls nicht enthalten → Bescheid geben.
- [ ] **Empfehlung:** Umzug ins EU-Rechenzentrum Amsterdam (Billing per Live-Chat, kleiner Aufpreis) →
      kein Drittlandtransfer mehr, Seite schneller für Österreich. Danach in `inc/config.php` `hosting.region` auf `'eu'`.
      Achtung: SMTP-Host in `/home/dimiogei/ku-le-mail.php` kann sich dabei ändern.
- [ ] **Nikola:** Speicherdauer bestätigen (jetzt: Anfragen 6 Monate, Geschäftsunterlagen 7 Jahre) → `inc/config.php` `retention`

---

## Lighthouse (Dezember 2026)

Live vorher (Handy): Start 71 · Ankauf 83 · Fahrzeuge 72 · Datenschutz 93 · Impressum 92 — Barrierefreiheit/Best Practices/SEO 96–100.
Behoben:
- [x] Hero-Animationen ohne `filter: blur` / `background-position` → alles über Grafikkarte (translate/opacity)
- [x] Einblenden beim Scrollen jetzt reines CSS (`animation-timeline: view()`), kein JS mehr → keine erzwungenen Layouts
- [x] Wortwechsel im Hero ohne erzwungenes Layout
- [x] Header deckender (Kontrast Menü ≥ 4.5:1), Blur nur am Desktop
- [x] Logo in passender Größe (360/720 px statt 960 px)
- [x] /fahrzeuge: Überschriften-Reihenfolge (verstecktes h2)
