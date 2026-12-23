# TECH5 USA — WordPress Website

Official WordPress codebase and custom **Tailwind CSS v4** theme for **TECH5 USA** (`wp-content/themes/tech5`), engineered from the `Tech5-Website2026` Figma design system with modular native Gutenberg block patterns, **Secure Custom Fields (SCF)**, and a shared remote **Railway MySQL 8** staging architecture.

---

## Key Features

- **Custom Tailwind CSS v4 Theme (`tech5`):** Zero-bloat CSS-first design tokens (`@theme`) audited directly against Figma production screens (`390px` / `768px` / `1280px` containers, `Montserrat` typography, `8px` button radius, dark header, responsive footer).
- **Complete Page Coverage:** Static `HOME` (`front-page.php`) + all 11 Figma interior templates (`Law Enforcement`, `T5-Capture`, `T5-Identify`, `T5-Investigative`, `Civil Applicant`, `About TECH5 USA`, `Technical Support`, `Careers`, `Certifications`, `Events`, `News & Blog`) + living `Design Foundations` and `Modular Blocks Guide`.
- **Hybrid Editing Model:**
  - **Native Gutenberg Patterns & Block Styles:** Two-tier modular library (*Tech5 Components* and *Tech5 Sections*) requiring zero custom fields.
  - **Secure Custom Fields (SCF):** Tabbed custom field groups registered in code (`inc/scf-home.php`, `inc/scf-pages.php`) for structured template sections.
- **Git-First & Shared Remote Database:**
  - Single shared **Railway MySQL 8** database across remote staging and local development, powered by dynamic `WP_HOME` / `WP_SITEURL` resolution in `wp-config.php`.
  - Remote staging enforces `DISALLOW_FILE_MODS` and `DISALLOW_FILE_EDIT` (code and plugins change strictly via Git; content and plugin configuration are managed in WP Admin).
  - **Private Site Mode** enabled by default (`inc/private-site.php`) so only authenticated WordPress users can view the staging site.

---

## Quick Start (Local Development)

### 1. Configure `.env`
```bash
cp .env.example .env
```
Paste the `MYSQLPASSWORD` from the Railway `MySQL` service into `WORDPRESS_DB_PASSWORD` inside `.env`.

### 2. Install Theme Dependencies & Start Local Server
```bash
# Install Tailwind CSS v4 CLI (first time only)
npm run theme:install

# Start local PHP 8.2 WordPress server on http://127.0.0.1:8080 (connects to shared Railway MySQL)
npm run local

# In a second terminal: watch and recompile Tailwind CSS on save
npm run theme:dev
```
*(Alternative local runtimes: `docker compose up -d --build` for full Docker container parity, or `npm run playground` for isolated offline SQLite testing).*

### 3. Build Production CSS
```bash
npm run theme:build
```

---

## Documentation

All project documentation is centralized below and also browsable in [`docs/`](docs/README.md):

| Document | Description |
| :--- | :--- |
| **[New Pages, Blocks & Features](docs/SITE-PAGES-AND-FEATURES.md)** | Summary of Blog, Events, Certifications, Careers (BambooHR sync), Technical Support (CF7 + Flamingo + WP Mail SMTP), Privacy Policy, Menus, Favicons, normalized group styles, and Figma SVG module icons. |
| **[Tech5 Team Hub — User Guide](docs/TEAM-HUB-USER-GUIDE.md)** | How to use the internal Team Hub plugin: team chat (`@` mentions, `/` task references, keyword search), page-note task tracking with traffic-light statuses, and the shared Project Board. |
| **[Installed Plugins & Purpose](docs/PLUGINS.md)** | Complete catalog of all `20` active WordPress plugins, installed versions, functional purpose, and PHP 8.2 compatibility notes. |
| **[Cookies & External Services](docs/COOKIES-AND-EXTERNAL-SERVICES.md)** | Inventory of browser cookies, local storage, and external services (GDPR banner, Google Fonts, reCAPTCHA v2, BambooHR, WP Mail SMTP) for Cookie Policy drafting ([PDF](docs/COOKIES-AND-EXTERNAL-SERVICES.pdf)). |
| **[Custom Blocks & Hero Banner Guide](BLOCKS-AND-HERO-GUIDE.md)** | Reference for every custom `Tech5` Gutenberg block (`glass-card`, `header-box`, `quote-box`, `certification-card`, `contact-flash`, `timeline`, `cta`, etc.) and Hero Banner management. |
| **[Media Library Assets Inventory](ASSETS-LIBRARY-INVENTORY.md)** | Complete catalog of all 86 deduplicated Figma assets organized under `wp-content/uploads/tech5-assets/` with WordPress Media Library IDs. |
| **[Technical Documentation](docs/TECHNICAL-DOCUMENTATION.md)** | Full architecture guide: local setup, theme structure, Tailwind CSS v4 tokens, shared Railway MySQL database, Private Site Mode, and Railway CI/CD. |
| **[Figma Design System Tokens](docs/FIGMA-DESIGN-SYSTEM.md)** | Color palette, typography scale, buttons, spacing, radii, and elevation tokens. |
| **[Figma Design Audit & Discrepancies](docs/FIGMA-AUDIT-INCONSISTENCIES.md)** | Audit comparing Figma documentation frames vs. production screens. |
| **[Theme Assets Inventory](docs/ASSETS-INVENTORY.md)** | Organized theme SVG/PNG icon and graphic catalog. |

> **Internal Credentials (Local Only):** `docs/INTERNAL-ACCESS.local.md` *(excluded from Git via `*.local.md` in `.gitignore`)*.
