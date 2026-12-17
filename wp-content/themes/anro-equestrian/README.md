# Wordpress Starter Theme
A starter theme for kicking off WP projects. It's based upon the [Timber framework](https://www.upstatement.com/timber/) for speeding up the development process.

## Download
Download this theme and add it to the "wp-content/themes" folder.

## Installation
Navigate to the theme folder and install npm packages. This will also install [composer](https://getcomposer.org/), a package manager for PHP. Install composer packages in the next step.
```
npm install or npm i
```
Wait for npm to finish installing, then:
```
composer install
```

## Development
Run the dev command
```
npm run dev
```
The development evironment uses Webpack to handle CSS, JS, SVG,... . [Browsersync](https://github.com/Browsersync/browser-sync) is included to reload the page automatically after a change has been made to CSS, JS, PHP & Twig files.

## Production
Make sure there is a .babelrc file in the root, this has options that will compile ES6 to ES5.
```
npm run build
```

## Documentation
[Timber](https://timber.github.io/docs/)

[composer](https://getcomposer.org/)

---

# Anro Equestrian — thema-specifiek

Omzetting van het "liquid glass"-ontwerp (repo `anro-equestrian`, map `site/`) naar dit starter theme.

## Pagina's: Gutenberg met ACF-blokken
Gewone pagina's worden opgebouwd met blokken in de categorie **Anro Equestrian** (enkel deze blokken + herbruikbare blokken zijn toegelaten):

| Blok | Gebruik |
|---|---|
| Hero | Grote foto met glazen paneel, H1 en 2 knoppen (homepage) |
| Intro met cijfers | Tekst + kerncijfers + optionele kaart |
| Uitgelichte paarden | X paardkaarten (uitgelicht eerst) + knop |
| Afbeelding + tekst | Foto links/rechts naast tekst (optioneel als H1) |
| Kaarten | Genummerde kaarten, bv. "Waar we voor staan" |
| Team | Kaart per contactpersoon (uit de opties) |
| Call to action | Gecentreerde banner met knoppen |
| Contact | Contactformulier + bedrijfsgegevens (optioneel als H1) |
| Tekst | Vrije tekst (optioneel als H1) — standaard eerste blok van een nieuwe pagina |

- Registratie: `functions/gutenberg.php` (`anro_blocks()`), templates: `views/blocks/block-<naam>.twig`, velden: `acf-json/`.
- In de editor zien de blokken eruit zoals op de site (`src/css/app-admin.scss`).
- `page.php` → `views/page.twig` toont de blokken rechtstreeks. Een pagina zonder ACF-blokken (bv. de standaard privacyverklaring) krijgt een eenvoudige tekstopmaak met de titel als H1.
- **Startinhoud** voor Home, Over ons en Contact (zoals in het ontwerp) staat in `docs/startinhoud/*.html`: open de pagina, kies ⋮ → *Code-editor*, plak de inhoud en sla op. Kies daarna bij Over ons de foto in het blok "Afbeelding + tekst".
- Zet **Home** als statische voorpagina (Instellingen → Lezen). Zonder menu op locatie *Main* toont de header een standaardmenu (Home, Paarden, Over ons). Een menu-item naar de contactpagina (slug `contact`) staat enkel in de footer; in de header staat de knop "Contacteer ons".

## Paarden (CPT `cpt_paard`)
- Classic editor (zie `functions/gutenberg.php`), geen vrije editor: alle inhoud zit in de vaste ACF-groep **Paard** (`acf-json/group_anro_paard.json`) met tabs Algemeen · Over dit paard · Beelden · Afstamming · Resultaten.
- **Uitgelichte afbeelding = kaartfoto.** Hero-afbeelding is optioneel (valt terug op de kaartfoto). Galerij-onderschriften = bijschrift van de afbeelding in de mediabibliotheek. mp4 in de galerij wordt als video getoond.
- Volgorde op de site = veld **Volgorde** (Berichtattributen).
- Filterchips op `/paarden/` worden opgebouwd uit geslacht + rol van de paarden die bestaan.
- In Twig is elk paard een `AnroPaard` (`functions/class-anro-paard.php`): `post.jaar`, `post.badges`, `post.data_rows`, `post.pedigree`, `post.gallery_items`, `post.results`, …
- Na deploy: **ACF → Veldgroepen → Synchroniseren** (of `wp acf sync`) en **Instellingen → Permalinks → Opslaan** (rewrite voor `/paarden/`).

## Opties (ACF-optiepagina "Website")
Company Info: adres, e-mail, btw-nummer, **contactpersonen** (repeater: voornaam, naam, telefoon) en **contactformulier-shortcode**. Footer: korte omschrijving. Lege velden vallen terug op de huidige gegevens van Anro Equestrian (`functions/anro.php`).

## Contactformulier
Contact Form 7. Plak de code uit `docs/contactformulier-cf7.txt` in het formulier — die gebruikt de opmaakklassen van het ontwerp. Automatische `<p>`/`<br>` van CF7 staat uit. Mailverzending via FluentSMTP.

## Styling & scripts
- SCSS per onderdeel in `src/css/anro/` (tokens, componenten, header, footer, home, horses, horse, about, contact, content). De oude starter-blokstijlen (`src/css/blocks/`) zijn verwijderd. Bootstrap blijft beschikbaar voor grid/utilities; de Bootstrap-`.btn` is uitgeschakeld.
- Breakpoints via de bestaande mixin: `@include media(lg, max)` (< 1024px: uitschuifmenu, gestapelde hero/afstamming), `md` (< 768px), `sm` (< 576px: 1 kolom).
- JS in `src/js/anro/`: `nav` (mobiel menu), `subnav` (sectienavigatie paard), `lightbox` (galerij, toetsenbord + swipe), `filter` (paardenoverzicht).
- Merkfonts en -beelden: `src/fonts/`, `src/img/anro/`.
- **Let op:** `VolkoSansText-Medium` is een *demo*-versie (FSP DEMO, Wraith Types): koppeltekens, `&`, `'`, `*` en het cijfer 4 tonen een "DEMO"-teken. Vervang de `.woff2`/`.otf` in `src/fonts/` door de gelicentieerde versie en voer `yarn build` uit.
- Timber 2: gebruik `Timber::get_post()`, `Timber::get_posts()`, `Timber::get_menu()` (de constructors zijn protected in v2).
