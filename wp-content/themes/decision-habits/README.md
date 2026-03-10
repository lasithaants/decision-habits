Decision Habits Theme — Quick Start

This theme implements the "Ryan Cole" style layout (hero, services, overlapping images) and is intended as a standalone theme.

Activation
- Copy the `decision-habits` folder into `wp-content/themes/` if it's not already there.
- In WP Admin go to Appearance → Themes and activate "Decision Habits".
- Create a static front page: Pages → Add New → Title: "Home" → Publish. Then Settings → Reading → Your homepage displays: A static page → choose "Home".

Images & Assets
- Place hero portrait at `wp-content/themes/decision-habits/assets/images/hero-portrait.jpg` (recommended 1600×2000 px).
- Overlap large image: `assets/images/overlap-large.jpg` (recommended 1400×900 px).
- Overlap small image: `assets/images/overlap-small.jpg` (recommended 600×800 px).
- Blog thumbnails: 800×600 px.
- For best performance, provide WebP versions alongside JPGs.

Styling & Typography
- Fonts are enqueued in `functions.php` (Cormorant Garamond + Jost). To change fonts, update the Google Fonts URL in `functions.php` and adjust CSS in `assets/css/main.css`.
- Global colors and variables are in `assets/css/main.css` under the `:root` variables: `--bg`, `--accent`, `--text`.
- Buttons use zero border-radius; adjust `.btn` / `.btn-primary` in `assets/css/main.css`.

Templates
- `front-page.php` assembles the page using template parts in `template-parts/`:
  - `hero.php` — top hero section
  - `services.php` — services icon grid
  - `overlap.php` — overlapping images + text
- Edit those files to change static content, or convert them to use dynamic data (custom fields, widgets) as needed.

Responsive Notes
- The overlapping image uses absolute positioning within a positioned parent. On mobile the CSS falls back to static flow; adjust `assets/css/main.css` media queries for different breakpoints.

Further Enhancements
- Register widget areas and theme customizer options if you want editable content areas.
- Add `single.php` and `page.php` templates for complete coverage.

Support
- If you want, I can add sample images to `assets/images/`, create `single.php`/`page.php`, or convert static sections to use Custom Fields (ACF).
