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

== Changelog ==

= 0.1.0 =
* First version.
