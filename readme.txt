=== Shop Foundation Mega Menu ===
Tags:              block, navigation, menu
Requires at least: 7.1
Tested up to:      7.1
Stable tag:        0.1.0
License:           GPL-2.0-or-later
License URI:       https://www.gnu.org/licenses/gpl-2.0.html

A Navigation block item that opens a wide panel. Each panel is a template part in the Menu area.

== Description ==

Adds a "Mega Menu" block that can only be placed inside the Navigation block.

* Label, optional link, and a panel: any template part in the "Menu" area.
* Horizontal menus: the panel opens below the header, as wide as the header.
  Opens on hover (mouse only), on click or with Enter. Closes on mouse leave,
  Escape, a click outside or when focus leaves the item. One panel at a time.
* Vertical menus (the mobile overlay menu): the panel opens as an accordion.
* Built with the Interactivity API (build/mega-menu/view.js).

The theme's header must be positioned (sticky, fixed or relative): the panel
is placed against it.

== Adding a panel ==

In a theme: add a template part with "area": "menu" to theme.json
"templateParts", plus its file in parts/. Without code: Site Editor > Patterns >
Add new > Template part, area "Menu". Then pick it in the block's Panel setting.

== Development ==

    npm install
    npm start        # rebuild on save
    npm run build    # production build into build/
    npm run lint:js
    npm run lint:css

== Translations ==

Text domain: shop-foundation-mega-menu. Files are in languages/, loaded with
load_plugin_textdomain(). A pack in wp-content/languages/plugins/ wins over them.

* {domain}.pot: template with every string (PHP, block.json, editor JS).
* {domain}-sl_SI.po: Slovenian source. Edit this one.
* {domain}-sl_SI.mo / .l10n.php: compiled, used by PHP (.l10n.php is faster).
* {domain}-sl_SI-{md5}.json: editor script strings. The md5 is of the script
  path, build/mega-menu/index.js, so keep that path when renaming things.

After changing strings, run npm run build first (make-pot reads build/), then
from the plugin folder:

    wp i18n make-pot . languages/shop-foundation-mega-menu.pot --domain=shop-foundation-mega-menu --exclude=src
    wp i18n update-po languages/shop-foundation-mega-menu.pot languages/
    # translate the new strings in the .po (Poedit, Loco Translate, any editor)
    wp i18n make-mo languages/
    wp i18n make-php languages/
    wp i18n make-json languages/ --no-purge

--exclude=src: otherwise the .po also points at src/ files, and make-json
writes JSON files for them that WordPress never loads.
--no-purge: without it, make-json deletes the JS strings from the .po you edit.

== Changelog ==

= 0.1.0 =
* First version.
