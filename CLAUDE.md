# EMdotNET theme

Block theme for erikmitchell.net: a single page covering WordPress and web development skills.

## Where things live

- **Work only in this folder:** `~/LocalSites/emdotnet/app/public/wp-content/themes/emdotnet`, served by Local at https://emdotnet.local. There is no other working copy.
- **Remote:** `erikdmitchell/emdotnet-theme`, default branch `master`.
- **Local dev config:** `wp-config.php` sets `WP_DEVELOPMENT_MODE` to `'theme'`. Without it, WordPress caches patterns and `theme.json`, and the homepage can render empty after changes.

## WP-CLI: use the right database

Plain `wp` connects to the default MySQL socket, which belongs to a *different* Local site (boomi.local). Always pass emdotnet's socket, from `~/LocalSites/emdotnet/app/public`:

```sh
SOCK="$HOME/Library/Application Support/Local/run/njEp0k3NS/mysql/mysqld.sock"
php -d mysqli.default_socket="$SOCK" -d pdo_mysql.default_socket="$SOCK" "$(which wp)" option get home
```

The `option get home` check should return `https://emdotnet.local` before you run anything that writes.

## Build

```sh
npm install
npm start          # watch
npm run build      # production build; build/ is committed, so run this before committing block changes
npm run lint:js
```

Custom blocks live in `src/blocks/*`, compile to `build/blocks/*`, and are auto-registered by `functions.php`.

## Architecture

- `theme.json`: design system. Palette values use CSS `light-dark()`, and `style.css` sets `color-scheme: light dark`, so the site follows the OS dark-mode setting. Don't hard-code hex colors in templates or patterns; use presets.
- `templates/front-page.html` renders **post content**. The homepage content lives in the database (Pages → Home, ID 4 locally), not in the template.
- `patterns/`: `hero`, `about`, `skills`, `contact`, `footer`, plus `home`, which combines the first four. To rebuild the Home page from the patterns, write the `emdotnet/home` pattern's content into page 4 (WordPress keeps the old content as a revision). First check that the page hasn't been edited by hand since the last write.
- **Contact form:** Gravity Forms form #1 (`gravityforms/form` block). It's styled in `style.css` under `.em-contact`.
- **Hero portrait:** found by filename (`profile-pic.png`), because its attachment ID differs between local and live.

### Custom blocks

- `emdotnet/skills`: grid container with Monochrome and Brand-color styles and a label toggle.
- `emdotnet/skill`: rendered in PHP (`render.php`). Logos come from `assets/skill-icons.json`, which is generated from the CC0 `simple-icons` package. To add a logo, add its slug in `bin/build-skill-icons.mjs` and run `npm run build`. Simple Icons has no PHPUnit, Playwright, PHPStan or AWS logos; use the block's "Custom logo" upload for those.
- `emdotnet/logo`: the `<em/>` mark. `assets/images/logo-mark.svg` and `src/blocks/logo/mark.js` must stay in sync.

## Gotchas

- **Don't put grid-layout blocks inside a vertical flex group.** Core gives grid layouts `container-type: inline-size`, and inside a column flexbox Chrome inflates the row height (skill tiles came out about 1,200px tall). Use flow (`"layout":{"type":"default"}`) wrappers instead.
- **Hand-written block markup** in patterns and templates must match each block's `save()` output exactly, or the editor shows "unexpected content". Check it with Gutenberg's validator (`@wordpress/blocks` `validateBlock`) before shipping.
- **Image blocks with `aspectRatio`** also save `height:auto` in the image's inline style.

## Content rules

- **Keep Boomi generic.** Erik's work repos are private: describe the work without naming internal projects or tools.
- **Back every claim with the repos.** The stats in `patterns/about.php` (19k+ commits, 125+ REST routes, 450+ PHPUnit test classes, 70+ CI workflows) are verified floors from a December 2026 audit of repos Erik has committed to. Re-verify before raising them.
