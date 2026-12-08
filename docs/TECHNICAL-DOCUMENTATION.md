# TECH5 USA — Technical Documentation

Comprehensive engineering guide for the **TECH5 USA** WordPress platform: architecture, local installation, custom Tailwind CSS v4 theme, modular Gutenberg & Secure Custom Fields (SCF) authoring, shared remote MySQL database workflow, Private Site Mode, and production migration.

---

## 1. Architecture Overview

The repository versions the complete WordPress application alongside the custom `tech5` theme and required plugins (`secure-custom-fields`) to guarantee **100% code parity** between local machines and remote environments:

```text
tech5_us/
├── Dockerfile                        # Production/staging image (wordpress:php8.2-apache)
├── docker/
│   ├── railway-entrypoint.sh         # Dynamic $PORT binding & single mpm_prefork guard
│   └── local-router.php              # Local PHP 8.2 built-in server router
├── docker-compose.yml                # Local Docker stack (connects to remote DB via .env)
├── blueprint.json                    # Offline WordPress Playground CLI blueprint
├── wp-config.php                     # Secret-free, 100% env-driven multi-environment config
├── package.json                      # Root scripts (local server, Tailwind build, DB export/import)
├── docs/                             # Technical, Figma, and Asset documentation
└── wp-content/
    ├── plugins/
    │   └── secure-custom-fields/     # Versioned SCF plugin for custom fields
    └── themes/
        └── tech5/                    # Custom TECH5 USA WordPress theme (Tailwind CSS v4)
```

### Core Architectural Principles
1. **Immutable Code in Remote Environments:** Remote staging runs with `WP_ENV=staging`, automatically enabling `DISALLOW_FILE_MODS` and `DISALLOW_FILE_EDIT` in `wp-config.php`. Plugins and theme code can **only** be added or updated via Git commits (`git push origin main` triggers automatic Railway deployment).
2. **Mutable Content & Plugin Settings:** Editors, clients, and the SEO team have full `WP Admin` access on staging to edit pages, SCF fields, menus, media uploads (persisted on Railway's `wp-uploads` volume), and SEO plugin settings.
3. **Single Shared Database Across Environments:** Both Railway staging and local development connect to the **same Railway MySQL 8 instance**. Dynamic `WP_HOME` and `WP_SITEURL` resolution in `wp-config.php` prevents URL conflicts between `https://wordpress-staging-*.up.railway.app` and `http://127.0.0.1:8080`.

---

## 2. Local Development Setup

### Prerequisites
- **Git** and **Node.js 20+** (`npm`)
- **One PHP runtime** (choose whichever fits your machine):
  - **Option A (Fastest on macOS with MAMP installed):** Native PHP 8.2 (`npm run local`).
  - **Option B (Container parity):** Docker Desktop 4.25+ (`docker compose up -d --build`).
  - **Option C (Offline sandbox without MySQL):** WordPress Playground CLI (`npm run playground`).

### Step-by-Step Installation
1. **Clone the repository:**
   ```bash
   git clone https://github.com/marcogit/tech5_us.git
   cd tech5_us
   ```
2. **Create your local `.env` file** (ignored by Git):
   ```bash
   cp .env.example .env
   ```
   Set `WORDPRESS_DB_PASSWORD` in `.env` to the `MYSQLPASSWORD` value from the Railway `MySQL` service:
   ```ini
   WP_ENV=local
   WP_PORT=8080
   WORDPRESS_DEBUG=true

   WORDPRESS_DB_HOST=mainline.proxy.rlwy.net:25148
   WORDPRESS_DB_NAME=railway
   WORDPRESS_DB_USER=root
   WORDPRESS_DB_PASSWORD=<RAILWAY_MYSQL_PASSWORD>
   ```
3. **Install Tailwind CSS dependencies:**
   ```bash
   npm run theme:install
   ```
4. **Start the local server and Tailwind watcher:**
   ```bash
   # Terminal 1 — WordPress server on http://127.0.0.1:8080
   npm run local
   # (or via Docker: docker compose up -d --build)

   # Terminal 2 — Tailwind CSS v4 live watch mode
   npm run theme:dev
   ```
   Because `WP_ENV=local` in `.env`, `DISALLOW_FILE_MODS` is **disabled locally**, allowing developers to install new plugins on their machine, commit them to Git, and push them to Railway.

---

## 3. Theme Architecture & Tailwind CSS v4 (`wp-content/themes/tech5`)

### Directory Layout
```text
wp-content/themes/tech5/
├── style.css                         # WordPress theme metadata
├── theme.json                        # Gutenberg editor tokens (palette, fonts, 1184px/1280px widths)
├── package.json                      # Tailwind CSS v4 (@tailwindcss/cli) scripts
├── functions.php                     # Theme setup, asset enqueuing, tech5_icon() & tech5_graphic_url()
├── header.php / footer.php           # Global HTML shell
├── front-page.php                    # Static HOME page template
├── page.php                          # Default Gutenberg page template
├── page-*.php                        # 11 Figma interior templates + Design Foundations template
├── assets/
│   ├── src/css/main.css              # Source CSS: @theme tokens, typography, buttons, block styles
│   ├── dist/css/main.css             # Compiled & minified Tailwind bundle (versioned in Git)
│   ├── js/navigation.js              # Accessible mobile drawer & dropdown interactions
│   ├── icons/                        # Phase A SVGs: ui/ (42), domain/ (11), social/ (5)
│   ├── graphics/                     # Phase B SVGs: biometrics/ (12), hero/ (6), backgrounds/ (6), infographics/ (9)
│   └── images/                       # Brand logos & Phase C @2x page illustrations
├── inc/
│   ├── private-site.php              # Private Site Mode login gate & branded wp-login.php
│   ├── block-patterns.php            # Native Gutenberg Block Styles & 2-tier Block Patterns
│   ├── scf-home.php                  # SCF field group for HOME
│   ├── scf-pages.php                 # SCF field group for interior pages + tech5_page_url()
│   └── guide-page.php                # Idempotent seeder for SCF activation & all 14 pages
└── template-parts/
    ├── site-header.php               # Dark production header (white logo, outline CTAs, search)
    ├── site-footer.php               # Responsive desktop & 2x3 mobile footer
    ├── home/                         # Modular sections used on HOME (and reused across pages)
    └── sections/                     # Reusable interior sections (page-hero, capabilities, steps, modalities)
```

### Design Tokens & Breakpoints
Audited directly from Figma `00 Source Website` production screens:
- **Typography:** `Montserrat` primary family (`16px / 1.5` body default, `40px / 1.2 Bold` H1, `40px / 1.2 ExtraBold` CTA headings, `16px Bold` buttons, `16px Regular` dark-header outline buttons).
- **Buttons:** `8px` border radius, `40px` minimum height, `150ms ease-in-out` transitions (`.btn-primary`, `.btn-secondary`, `.btn-header-outline`, `.btn-outline`, `.btn-outline-orange`, `.btn-white`, `.btn-ghost`).
- **Containers:**
  - Mobile (`390px`): `24px` horizontal padding (`342px` inner content).
  - Tablet (`768px`): `32px` horizontal padding (`704px` inner content).
  - Desktop (`1280px`): `max-width: 1280px`, `48px` horizontal padding (`1184px` inner content; `.tech5-container-footer` uses `60px` → `1160px`).

### Compiling Styles Before Committing
Always build the minified production bundle before pushing CSS/template changes to Git:
```bash
npm run theme:build
```

### Using Local Icons & Vector Graphics in Templates
```php
// Inline SVG icon (supports Tailwind color/sizing classes via currentColor on UI icons)
echo tech5_icon( 'ui/shield-check', 'w-6 h-6 text-accent' );
echo tech5_icon( 'domain/officer', 'w-10 h-10' );

// URL for larger Phase B vector illustrations
$graphic = tech5_graphic_url( 'hero/biometric-ecosystem' );
```

---

## 4. Content Editing: Gutenberg Patterns & Secure Custom Fields (SCF)

### Native Gutenberg Modular System (No Custom Fields Required)
For flexible content pages (documented live on the **`Guía de Bloques y Secciones Modulares`** page at `/guia-bloques/`), open the Gutenberg Block Inserter (**`+` → Patterns**):
1. **`Tech5 · Componentes Reutilizables`** — Atomic building blocks (`Icon + Text`, `Credential Badge`, `Section Header`).
2. **`Tech5 · Secciones Modulares`** — Complete sections composed from those atoms (`Credentials Grid`, `Capabilities Grid`, `2-Column Split Feature`, `Corporate CTA Banner`).
- Any block group can be converted into a **WordPress Synced Pattern** so edits propagate site-wide automatically.

### Structured Template Fields via SCF
- **`HOME` (`front-page.php`):** Edit **Pages → Home** in WP Admin to modify any of the 6 organized SCF tabs (*Hero & Highlights*, *Workflow*, *Core Products*, *Solutions*, *Technology & Scale*, *CTA Banner*).
- **Interior Pages (`page-*.php`):** Edit any interior page in WP Admin to override its *Hero*, *Introduction*, or *CTA Banner* fields via SCF. When an SCF field is left blank, templates gracefully render the audited Figma production copy.

---

## 5. Database Management & Production Migration

### How the Shared Remote Database Works
- **Host:** Railway MySQL 8 (`MYSQLHOST` internally on Railway; `mainline.proxy.rlwy.net:25148` externally via TCP Proxy with automatic TLS `MYSQLI_CLIENT_SSL` enabled in `wp-config.php`).
- **Dynamic Site URLs:** `wp-config.php` computes `WP_HOME` and `WP_SITEURL` dynamically from the incoming request's `HTTP_HOST` and `HTTPS` / `X-Forwarded-Proto` headers (unless explicitly pinned via `WP_HOME` env var). Do **not** hardcode domain URLs inside post content; use relative paths or `tech5_page_url( 'slug' )` in templates.

### Exporting & Migrating the Database to Final Production
When moving from Railway staging to the final production database server:

1. **Export a consistent SQL dump from the shared Railway MySQL database:**
   ```bash
   npm run db:export
   ```
   This generates `backups/tech5_us.sql` (ignored by Git) using `mariadb-dump --single-transaction --routines --triggers`.

2. **Import into the target production MySQL database:**
   Update `.env` (or pass connection flags) pointing to the production database and run:
   ```bash
   npm run db:import
   ```
   *(If any absolute staging URLs were saved inside post body HTML, run `wp search-replace 'https://wordpress-staging-a43357b3.up.railway.app' 'https://www.tech5-usa.com' --all-tables` once after import).*

---

## 6. Private Site Mode & Staging SEO Controls

### Private Site Mode (`inc/private-site.php`)
- **Enabled by default:** Unauthenticated visitors attempting to access any frontend page or `/wp-json/` endpoint are redirected to the TECH5-branded WordPress login screen (`wp-login.php`).
- **How to toggle from WP Admin:** Go to **Settings → Reading → Private Site Mode** and uncheck *"Require WordPress login to view the frontend website"* when ready to go public.
- **How to override via Environment Variable:** Set `WP_PRIVATE_SITE=false` on the production server to force public access regardless of the database option.

### Search Engine Indexing Protection
- While `WP_ENV=staging` (configured on Railway), `wp-config.php` automatically sends the HTTP header:
  ```http
  X-Robots-Tag: noindex, nofollow
  ```
- When launching production, set `WP_ENV=production` (and optionally `WP_HOME=https://your-production-domain.com`) in your hosting environment variables.
