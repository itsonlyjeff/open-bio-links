# Open Bio Links

Repository: [https://github.com/itsonlyjeff/open-bio-links](https://github.com/itsonlyjeff/open-bio-links)

Gratis, open-source WordPress-plugin als Linktree-alternatief voor één organisatie. Bezoekers zien één publieke bio-pagina met logo, naam, tekst, links en social icons.

## Functies

- Publieke pagina op een instelbaar pad, standaard `/links`
- Optioneel dezelfde pagina als homepage
- Beheer in WordPress: links, profiel, uiterlijk, statistieken, QR-code en instellingen
- Vier thema’s: light, dark, brand en minimal
- Privacyvriendelijke statistieken: paginaweergaven, clicks, doorklikratio en herkomst
- Uitgelichte link, planning per link en een aankondigingsbanner
- UTM-tags op uitgaande links en CSV-export van statistieken
- Deelvoorvertoning met Open Graph, favicon en meta description
- QR-code als SVG of PNG
- Shortcode `[open_bio_links]` en een Gutenberg-blok **Bio Links**

## Lokale ontwikkeling

Vereisten: Docker en Docker Compose.

```bash
docker compose up -d
```

- WordPress: [http://localhost:8088](http://localhost:8088)
- phpMyAdmin: [http://localhost:8089](http://localhost:8089)

De pluginmap is gemount in de WordPress-container.

1. Activeer **Open Bio Links** onder Plugins.
2. Zet permalinks op een andere optie dan “Gewoon” via Instellingen → Permalinks.
3. Open **Bio Links** in het adminmenu, vul profiel en links in.
4. Bekijk de publieke pagina op [http://localhost:8088/links/](http://localhost:8088/links/).

## Gebruik

- Links gaan via `/links/go/{id}` zodat clicks geteld worden en daarna doorsturen naar de doel-URL.
- Uitgeschakelde links blijven bewaard, maar zijn niet zichtbaar op de publieke pagina.
- Toegestane URL-schema’s: `http`, `https`, `mailto` en `tel`. Alleen geldige hosts worden geaccepteerd.
- Herhaalde clicks op dezelfde link binnen één minuut tellen één keer. Clicks ouder dan twee jaar worden verwijderd.
- Een link met een start- of einddatum verschijnt alleen in dat tijdvak.
- De QR-code opent de pagina met `utm_source=qr`, zodat scans apart in de statistieken staan.

## Updates via GitHub

WordPress controleert GitHub-releases van deze plugin. Een gewone push is niet genoeg.

1. Verhoog `Version` in `open-bio-links.php` en `OBL_VERSION`.
2. Zet dezelfde versie in `readme.txt` en `CHANGELOG.md`.
3. Commit en push.
4. Maak een tag met dezelfde versie, bijvoorbeeld `v0.1.12`, en push die tag.

GitHub Actions bouwt dan `open-bio-links.zip` en maakt een release. WordPress toont daarna een update.

Voor een private repository: zet in `wp-config.php`:

```php
define('OBL_GITHUB_TOKEN', 'github_pat_...');
```

## Licentie

GPL-2.0-or-later. De QR-codegenerator in `includes/lib/barcode.php` is MIT-gelicenseerd werk van Kreative Software. Plugin Update Checker is MIT-gelicenseerd werk van Yahnis Elsts.
