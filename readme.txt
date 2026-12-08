=== EMdotNET ===
Contributors: erikdmitchell
Requires at least: 6.6
Tested up to: 6.8
Requires PHP: 7.4
Stable tag: 2.0.0
License: GPLv2 or later

Block theme for erikmitchell.net: a single-page showcase of WordPress and web development skills.

== Structure ==

theme.json          Design system: palette (light-dark() for automatic dark mode), type, spacing.
style.css           Theme header + global CSS theme.json can't express (sticky header, Gravity Forms).
templates/          front-page, page, index, 404.
parts/              header, footer.
patterns/           Homepage sections: hero, about, skills, contact (+ footer), and
                    "Homepage" (all four) for the front page's content.
src/blocks/         Custom blocks (source). Compiled to build/blocks — build/ is committed.
assets/             Fonts (Inter, JetBrains Mono), logo + favicon SVGs, skill-icons.json.
bin/                Generators for skill icons and fonts.

== Homepage ==

The front page template renders the static front page's content (Settings > Reading).
Edit the homepage in Pages > Home. To start fresh, replace its content with the
"Homepage" pattern (EMdotNet category).

== Custom blocks ==

* emdotnet/skills — grid container (Monochrome or Brand colors style, label toggle).
* emdotnet/skill  — one skill: pick a bundled logo, edit the label, or upload a custom logo.
* emdotnet/logo   — the <em/> mark + wordmark, linked home.

== Development ==

npm install
npm start            Watch + rebuild blocks.
npm run build        Production build (run before committing).
npm run lint:js

Add a skill logo: add its simpleicons.org slug to bin/build-skill-icons.mjs, run `npm run build`.

Local: set define( 'WP_DEVELOPMENT_MODE', 'theme' ); in wp-config.php so pattern and
theme.json changes aren't cached.

== Changelog ==

= 2.0.0 =
* Rebuilt as a block theme. Single-page layout with contact form on the homepage,
  Skills block, new <em/> logo, automatic dark mode. Blog templates removed.
