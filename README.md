# WordPress Theme — Pawstride Microsite

## What's included

- `style.css` — theme header + design tokens (custom properties)
- `functions.php` — theme setup, nav menus, custom post types, block registration, asset enqueueing
- `inc/theme-setup.php` — theme supports & registers
- `inc/custom-post-types.php` — `dog_walker` and `walking_route` CPTs
- `blocks/` — Gutenberg blocks: `hero-video`, `moving-marquee`, `route-map`, `stats-dashboard`, `cartoon-illustrations`
- `templates/page-microsite.php` — full-width microsite page template
- `template-parts/` — header, footer, hero-video, marquee, route-map, stats-dashboard, cartoon-illustrations
- `assets/css/microsite.css` — all component styles (mirrors the preview)
- `assets/js/microsite.js` — Leaflet map init, number tickers, scroll reveals, confetti
- `preview/index.html` — standalone premium preview (open in browser to sign off design)

## Installation

1. Copy the `wordpress/` folder contents into `wp-content/themes/pawstride/`.
   ```
   wp-content/themes/pawstride/
   ├── style.css
   ├── functions.php
   ├── inc/
   ├── blocks/
   ├── templates/
   ├── template-parts/
   ├── assets/
   └── preview/        # (optional — the standalone preview, not required on the server)
   ```
2. Activate the theme in WordPress Admin → Appearance → Themes.
3. Create a page, set its template to **Microsite (full width)**, and publish.
4. Add the Gutenberg blocks (Hero Video, Moving Marquee, Route Map, Stats Dashboard, Cartoon Illustrations) to build the page, or import the demo content from `template-parts/`.
5. Set a featured video URL and Leaflet map API key / tile source in Customizer → Pawstride.

## Requirements

- WordPress 6.5+
- PHP 7.4+ (8.1+ recommended)
- Gutenberg block editor
- Leaflet map tiles (CDN or your own tile source) — configured via Customizer

## Design tokens

Edit `:root` variables in `style.css` to rebrand:
- `--paw-ink` — near-black text/background
- `--paw-paper` — off-white page background
- `--paw-gold` — accent (amber)
- `--paw-stone` — borders / muted
- `--paw-mist` — muted text

## Preview

Open `wordpress/preview/index.html` in any browser. It is a complete standalone microsite that demonstrates every required feature and shares the same CSS as the theme.

## Next (Copy 2)

The stable tech stack copy is planned in `stable-stack/PLAN.md` and will be built after this WordPress version is signed off.
