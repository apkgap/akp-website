# Akegapol — Portfolio Website

Personal portfolio & technical showcase website built with WordPress, Tailwind CSS, Alpine.js, and custom Elementor widgets.

**Live Website:** [https://akegapol.languages-als-communication.com/](https://akegapol.languages-als-communication.com/)

---

## Tech Stack

- **CMS:** WordPress
- **Theme:** `apk-theme` (Tailwind CSS v4, Alpine.js, Swiper, esbuild)
- **Custom Plugins:**
  - `custom-portfolio-showcase` — Portfolio & Work Process custom post types, centralized `tech_stack` taxonomy with icon manager, Select2 meta box, REST API filtering, and Elementor widgets
  - `starter-elementor-addon` — Custom Elementor UI widgets

## Project Structure

```text
app/public/wp-content/
├── themes/
│   └── apk-theme/                   # Active custom theme
└── plugins/
    ├── custom-portfolio-showcase/   # Portfolio, Work Process & Tech Stack plugin
    └── starter-elementor-addon/     # Custom Elementor widgets
```

## Local Development

```bash
cd app/public/wp-content/themes/apk-theme
npm install
npm run dev      # Watch Tailwind CSS, JS & BrowserSync
npm run build    # Production build (dist/)
```

## Deployment

Pushing to `main` triggers `.github/workflows/deploy.yml`, which builds `apk-theme` assets (`npm ci && npm run build`) and deploys the theme and custom plugins via FTP.
