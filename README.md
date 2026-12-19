# TYPO3 Sitepackage for fire departments!

This is a site package for a TYPO3 website optimized for fire departments. It should be a solution to setup a TYPO3 website for fire departments in an easy way.

 * Add the site set "Fire Department Site Package" (`kanow/fire-department`) to your site, in the module *Sites > Setup* or in `config/sites/<identifier>/config.yaml`. It includes the site sets of fluid_styled_content, operations and news.
 * Optional: import the route enhancer for speaking URLs of news in your site configuration:

   ```yaml
   imports:
     - { resource: 'EXT:fire_department/Configuration/Yaml/Routes/News.yaml' }
   ```

   **Only with operations 8** (TYPO3 13), also import the route enhancer for operations:

   ```yaml
     - { resource: 'EXT:fire_department/Configuration/Yaml/Routes/Operations.yaml' }
   ```

   operations 9 contains its own route enhancer in its site set. Do not import this file there and remove an existing import, otherwise the routes are added twice. See [Speaking URLs](https://docs.typo3.org/p/kanow/operations/9.0/en-us/Configuration/SpeakingUrl/Index.html) in the documentation of operations.
 * Set the *Website Title* of your site in the module *Sites > Setup*. It is used for the og:site_name tag.
 * Check the TypoScript constants in `fire_department/Configuration/TypoScript/Page/constants.typoscript` and override settings in your own TypoScript if needed.

## Update

Read the [changelog](CHANGELOG.md) before you update, especially the breaking changes of version 2.0.0.

Version 2.0.0 also fixes some bugs that probably occur with TYPO3 13 for a while already: the page cache was disabled on every page, the backend layouts were missing with the site set, the off-canvas menu and the dropdowns did not work and the news templates of the site package were not used with the news site set. So the update is worth it on TYPO3 13, too.

## Features

* Complete webpage layout optimized for mobile devices
* Show operation data with the TYPO3 extension "operations"
* Templating is also prepared to show latest news with the TYPO3 extension "news"

## Dependencies

* typo3/cms-core: ^13.4 || ^14.3
* typo3/cms-fluid-styled-content: ^13.4 || ^14.3
* kanow/operations: ^8.2.2 || ^9 (version 9 for TYPO3 14, version 8 for TYPO3 13)
* georgringer/news: ^12.3 || ^13 || ^14
* optional typo3/cms-seo: renders og:image from the social media image of the page properties

# Frontend build

The layout is based on [Foundation for Sites](https://get.foundation/sites/docs/). The sources are in the folder `Resources/Private/FrontendBuild/src/assets` (SCSS and JavaScript). The compiled files are part of the extension in `Resources/Public/Build/`, so you only need the build if you want to change the layout.

Fork the repository to keep your changes in your project.

The build uses [Dart Sass](https://sass-lang.com/dart-sass/) for the CSS and [esbuild](https://esbuild.github.io/) for the JavaScript. It writes `Resources/Public/Build/css/app.css` and `Resources/Public/Build/js/app.js`. The images in `Resources/Public/Build/img/` are not built, change them there directly.

## With ddev

The recommended way is to run the build in the web container of your [ddev](https://ddev.com/) project, which already contains Node.js. Adjust the path to the folder where fire_department is located in your project (here `packages/fire_department`):

    ddev exec --dir /var/www/html/packages/fire_department/Resources/Private/FrontendBuild npm ci
    ddev exec --dir /var/www/html/packages/fire_department/Resources/Private/FrontendBuild npm run build

While you work on the SCSS, `npm run watch:css` compiles the CSS on every change.

## Without ddev

You can also build the frontend without ddev. You need [Node.js](https://nodejs.org/) 20 or newer with npm on your system:

    cd Resources/Private/FrontendBuild
    npm ci
    npm run build

## Available scripts

* `npm run build` – CSS and JavaScript
* `npm run build:css` – only the CSS
* `npm run build:js` – only the JavaScript
* `npm run watch:css` – compile the CSS on every change


# TYPO3 Website für Feuerwehren

Diese Extension ist ein TYPO3 Site-Package um ohne größere Vorkenntnisse schnell eine TYPO3 Webseite für Feuerwehren zu erstellen.

  * Fügt das Site Set „Fire Department Site Package“ (`kanow/fire-department`) zu eurer Site hinzu, im Modul *Sites > Setup* oder in `config/sites/<identifier>/config.yaml`. Es bindet die Site Sets von fluid_styled_content, operations und news mit ein.
  * Optional: Importiert den Route Enhancer für sprechende URLs von news in eurer Site-Konfiguration:

    ```yaml
    imports:
      - { resource: 'EXT:fire_department/Configuration/Yaml/Routes/News.yaml' }
    ```

    **Nur mit operations 8** (TYPO3 13) importiert ihr zusätzlich den Route Enhancer für operations:

    ```yaml
      - { resource: 'EXT:fire_department/Configuration/Yaml/Routes/Operations.yaml' }
    ```

    operations 9 bringt in seinem Site Set einen eigenen Route Enhancer mit. Importiert die Datei dort nicht und entfernt einen vorhandenen Import, sonst sind die Routen doppelt vorhanden. Siehe [Speaking URLs](https://docs.typo3.org/p/kanow/operations/9.0/en-us/Configuration/SpeakingUrl/Index.html) in der Dokumentation von operations (englisch).
  * Tragt im Modul *Sites > Setup* den *Website Title* eurer Site ein. Er wird für das Tag og:site_name genutzt.
  * Schaut euch die TypoScript Konstanten in `fire_department/Configuration/TypoScript/Page/constants.typoscript` für die verschiedenen Einstellungen an und überschreibt diese bei Bedarf in eurem eigenen TypoScript.

## Update

Lest vor einem Update das [Changelog](CHANGELOG.md), vor allem die Breaking Changes von Version 2.0.0.

Version 2.0.0 behebt außerdem einige Fehler, die wahrscheinlich auch unter TYPO3 13 schon eine Weile auftreten: Der Seitencache war auf jeder Seite ausgeschaltet, mit dem Site Set fehlten die Backend-Layouts, das Off-Canvas-Menü und die Dropdowns funktionierten nicht und die News-Templates des Site-Packages wurden mit dem Site Set von news nicht genutzt. Das Update lohnt sich also auch unter TYPO3 13.

## Das bietet diese Extension

* Ein komplettes Seiten-Layout, optimiert auch für Mobilgeräte
* Für die Darstellung und Verwaltung der Einsätze wird die TYPO3 Extension "operations" verwendet.
* Außerdem ist das Templating für die Darstellung von aktuellen Meldungen mit Hilfe der TYPO3 Extension "news" ebenfalls vorbereitet und passt sich in die Webseite ein

## Systemvoraussetzungen

* typo3/cms-core: ^13.4 || ^14.3
* typo3/cms-fluid-styled-content: ^13.4 || ^14.3
* kanow/operations: ^8.2.2 || ^9 – für die Einsatzverwaltung (Version 9 für TYPO3 14, Version 8 für TYPO3 13)
* georgringer/news: ^12.3 || ^13 || ^14 – für aktuelle Meldungen
* optional typo3/cms-seo – gibt og:image aus dem Social-Media-Bild der Seiteneigenschaften aus

# Das Frontend – Aussehen der Webseite

Das Layout basiert auf [Foundation for Sites](https://get.foundation/sites/docs/). Die Quellen liegen im Ordner `Resources/Private/FrontendBuild/src/assets` (SCSS und JavaScript). Die fertig gebauten Dateien sind in `Resources/Public/Build/` Teil der Extension. Den Build braucht ihr also nur, wenn ihr das Layout ändern wollt.

Damit Änderungen nach einem Update nicht verloren gehen, solltet ihr die Extension „forken“, also eine Kopie davon erstellen. Wenn ihr wollt, könnt ihr das direkt auf GitHub tun. Dann habt ihr gleich die Versionierung dabei.

Der Build nutzt [Dart Sass](https://sass-lang.com/dart-sass/) für das CSS und [esbuild](https://esbuild.github.io/) für das JavaScript. Er schreibt `Resources/Public/Build/css/app.css` und `Resources/Public/Build/js/app.js`. Die Bilder in `Resources/Public/Build/img/` werden nicht gebaut, die ändert ihr direkt dort.

## Mit ddev

Am einfachsten lasst ihr den Build im Web-Container eures [ddev](https://ddev.com/)-Projekts laufen, dort ist Node.js schon installiert. Passt den Pfad an den Ordner an, in dem fire_department in eurem Projekt liegt (hier `packages/fire_department`):

    ddev exec --dir /var/www/html/packages/fire_department/Resources/Private/FrontendBuild npm ci
    ddev exec --dir /var/www/html/packages/fire_department/Resources/Private/FrontendBuild npm run build

Während ihr am SCSS arbeitet, baut `npm run watch:css` das CSS bei jeder Änderung neu.

## Ohne ddev

Ihr könnt das Frontend auch ohne ddev bauen. Dafür braucht ihr [Node.js](https://nodejs.org/) ab Version 20 mit npm auf eurem System:

    cd Resources/Private/FrontendBuild
    npm ci
    npm run build

## Verfügbare Skripte

* `npm run build` – CSS und JavaScript
* `npm run build:css` – nur das CSS
* `npm run build:js` – nur das JavaScript
* `npm run watch:css` – baut das CSS bei jeder Änderung neu

Extension Icon by Diky Setiawan from the Noun Project https://thenounproject.com/ykid
