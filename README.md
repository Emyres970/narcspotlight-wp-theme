# Sagely Chic — WordPress Block Theme (Prototype)

Native WordPress 6.7+ / 6.9+ Full Site Editing (FSE) Block Theme cloned structurally from the Sagely Chic editorial homepage and inner templates, ready to be customized in the next phase for the NarcSpotlight brand.

## Structure
- `style.css` — Theme header metadata and layout CSS for tilted frames, overlapping buttons, and Polaroid stack
- `theme.json` — Version 3 schema with color palette, fluid typography, spacing, and block presets
- `functions.php` — Theme setup, Google Fonts (`Montserrat`, `Caveat`), custom block styles, and REST newsletter endpoint
- `parts/` — `header.html`, `footer.html`
- `templates/` — `front-page.html`, `index.html`, `single.html`, `archive.html`, `page.html`, `search.html`, `404.html`
- `patterns/` — Modular homepage section patterns editable in **Appearance → Editor**
- `.github/workflows/build-theme.yml` — Lints PHP, validates `theme.json`, and builds `sagely-chic.zip` on push
