# Changelog

## 2.0.0 (upcoming release)

Supports TYPO3 13.4 and 14.3. TYPO3 12 is no longer supported. Requires operations 9 in TYPO3 14 and operations 8.2.2 or newer in TYPO3 13, news 12.3, 13 or 14, and now also the system extension fluid_styled_content.

### Breaking changes

* **og:image is no longer rendered from the page media.** Pages that used the page media as og:image have no og:image after the update. Install the system extension seo (`typo3/cms-seo`) and set the image in the *Social Media* tab of the page properties.
* **`lib.dynamicContent` is removed.** Own templates that render content with `<f:cObject typoscriptObjectPath="lib.dynamicContent" … />` need their own TypoScript for it, or use the `PageContentFetchingProcessor` of TYPO3.
* **The RTE preset `fire_department` is removed.** It was an old configuration for CKEditor 4 and not active by default. If you use `RTE.default.preset = fire_department` in your page TSconfig, remove this line or register your own preset in your site package.

### Further changes

* og:site_name uses the website title of the site configuration. Set *Website Title* in the module *Sites > Setup* if it is empty.
* The page cache works again. `config.no_cache`, `config.admPanel` and `config.removeDefaultJS` used constants that did not exist, which disabled the page cache on every page.
* The admin panel is no longer enabled by the site package. Set `config.admPanel = 1` in your own TypoScript to enable it.
* The backend layouts are available again when the site set is used.
* The operations route enhancer uses the plugin namespace `tx_operations_pi1`. It is only needed with operations 8. If you use operations 9, remove the import of `EXT:fire_department/Configuration/Yaml/Routes/Operations.yaml` from your site configuration, because the site set of operations 9 contains its own route enhancer.
* The news templates of the site package are used with the news site set.
* The off-canvas menu, the dropdowns and the responsive toggle work again.
* The logo has its alt text again.
* The frontend build moved to `Resources/Private/FrontendBuild` and uses Dart Sass and esbuild instead of gulp. See the README.
* Removed: the language menu `kanow.menu.language` (used the `L` parameter), the Google tracking constants, the `X-UA-Compatible` meta tag, `config.linkVars = L` and TypoScript config options that TYPO3 no longer supports.

# Changelog (Deutsch)

## 2.0.0 (kommendes Release)

Unterstützt TYPO3 13.4 und 14.3. TYPO3 12 wird nicht mehr unterstützt. Benötigt unter TYPO3 14 operations 9 und unter TYPO3 13 operations ab 8.2.2, news 12.3, 13 oder 14 und jetzt auch die Systemextension fluid_styled_content.

### Breaking Changes

* **og:image wird nicht mehr aus den Medien der Seite ausgegeben.** Seiten, die bisher die Seitenmedien als og:image hatten, haben nach dem Update kein og:image mehr. Installiert die Systemextension seo (`typo3/cms-seo`) und setzt das Bild im Reiter *Social Media* der Seiteneigenschaften.
* **`lib.dynamicContent` wurde entfernt.** Eigene Templates, die Inhalte mit `<f:cObject typoscriptObjectPath="lib.dynamicContent" … />` ausgeben, brauchen dafür jetzt eigenes TypoScript oder nutzen den `PageContentFetchingProcessor` von TYPO3.
* **Das RTE-Preset `fire_department` wurde entfernt.** Es war eine alte Konfiguration für CKEditor 4 und nicht von sich aus aktiv. Wenn ihr in eurem Page TSconfig `RTE.default.preset = fire_department` nutzt, entfernt die Zeile oder registriert ein eigenes Preset in eurem Site Package.

### Weitere Änderungen

* og:site_name nutzt den Website-Titel der Site-Konfiguration. Tragt im Modul *Sites > Setup* einen *Website Title* ein, falls er leer ist.
* Der Seitencache funktioniert wieder. `config.no_cache`, `config.admPanel` und `config.removeDefaultJS` nutzten Konstanten, die es nicht gab. Dadurch war der Seitencache auf jeder Seite ausgeschaltet.
* Das Admin Panel wird nicht mehr vom Site-Package eingeschaltet. Setzt `config.admPanel = 1` in eurem eigenen TypoScript, um es zu aktivieren.
* Die Backend-Layouts sind mit dem Site Set wieder verfügbar.
* Der Route Enhancer für operations nutzt den Plugin-Namespace `tx_operations_pi1`. Er wird nur noch mit operations 8 gebraucht. Wenn ihr operations 9 nutzt, entfernt den Import von `EXT:fire_department/Configuration/Yaml/Routes/Operations.yaml` aus eurer Site-Konfiguration, denn das Site Set von operations 9 bringt einen eigenen Route Enhancer mit.
* Die News-Templates des Site-Packages werden auch mit dem Site Set von news genutzt.
* Das Off-Canvas-Menü, die Dropdowns und der Menü-Umschalter für Mobilgeräte funktionieren wieder.
* Das Logo hat wieder seinen Alternativtext.
* Der Frontend-Build liegt jetzt in `Resources/Private/FrontendBuild` und nutzt Dart Sass und esbuild statt gulp. Siehe README.
* Entfernt: das Sprachmenü `kanow.menu.language` (nutzte den Parameter `L`), die Google-Tracking-Konstanten, das Meta-Tag `X-UA-Compatible`, `config.linkVars = L` und TypoScript-Optionen, die TYPO3 nicht mehr unterstützt.
