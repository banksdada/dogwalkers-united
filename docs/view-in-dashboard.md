# Viewing Pawstride in the WordPress dashboard

Because this is a WordPress **theme** (not a hosted site), you view it inside your own WordPress install. I can't log into your staging dashboard for you (no credentials, and I won't touch your database), but here are the exact steps.

## 1. Install the theme

Download or clone the repo into your themes folder:

```bash
# In your WordPress install
cd wp-content/themes
git clone https://github.com/banksdada/dogwalkers-united.git pawstride
```

Or download the ZIP from GitHub → Code → Download ZIP, then upload via **Appearance → Themes → Add New → Upload Theme**.

## 2. Activate

**Appearance → Themes → Pawstride Microsite → Activate.**

## 3. (Optional) Import filler/demo content

The theme includes `demo-content.json` with 10 sample dog walkers, 10 sample dogs and 10 sample walking routes. It does **not** import automatically on production.

To import on staging, add this to your `wp-config.php` (above `/* That's all, stop editing! */`):

```php
define( 'PAWSTRIDE_DEMO_CONTENT', true );
```

Then load any admin page. The walkers, dogs and routes will be created once (items with the same title are skipped if re-run), and a flag (`pawstride_demo_content_imported_v2`) prevents re-imports.

Remove the line from `wp-config.php` after importing if you don't want the importer active.

## 4. Create the microsite page

**Pages → Add New.**
- Title: `Home` (or whatever you want)
- In the **Template** dropdown (right sidebar), choose **Microsite (full width)**
- Publish

## 5. Add the content blocks

In the block editor, add these blocks in order:

| Block | What it shows |
|---|---|
| **Hero Video** | Cinematic full-bleed video with title/subtitle/CTA |
| **Moving Marquee** | Infinite scrolling walker images |
| **Stats Dashboard** | Animated number tickers, circular progress, bento stats |
| **Route Map** | Interactive Leaflet walking-route map |
| **Cartoon Illustrations** | SVG paw/bone/leash graphics + "every detail matters" section |

Each block has editable fields in the block inspector sidebar.

## 6. Set as homepage

**Settings → Reading → Your homepage displays → A static page → Homepage: Home.**

Visit your site — you'll see the full microsite with all features.

## What you'll see in the dashboard

- **Posts → Dog Walkers** — 10 sample walker profiles (after demo import)
- **Posts → Dogs** — 10 sample dogs, each linked to a walker (after demo import)
- **Posts → Walking Routes** — 10 sample routes with distances/durations (after demo import)
- **Appearance → Customize → Pawstride Brand** — accent colour + map tile URL
- **Appearance → Editor** — the microsite page with all blocks

## Preview without WordPress

Open `preview/index.html` directly in a browser — it's a standalone copy of the microsite with all features, no install needed.
