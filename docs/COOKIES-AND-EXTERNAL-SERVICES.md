# TECH5 USA — Cookies & External Services Reference

Last updated: December 22, 2026

Technical inventory of all browser cookies, local storage, and external/third-party services used by the **TECH5 USA** website (`tech5` theme and active plugins), prepared for the copywriting and legal/compliance team to draft the Cookie Policy page.

---

## 1. Browser Cookies Used by the Website

### A. Strictly Necessary / Technical Cookies (Always Active)

| Cookie Name | Provider / Plugin | Purpose | Scope |
| :--- | :--- | :--- | :--- |
| `moove_gdpr_popup` | **GDPR Cookie Compliance** (`gdpr-cookie-compliance`) | Stores the visitor's cookie consent preferences selected in the cookie banner. | All public visitors |
| `moove_gdpr_geo_cache` | **GDPR Cookie Compliance** (`gdpr-cookie-compliance`) | Temporary geolocation cache used to determine regional banner display *(only set if geolocation is enabled in plugin settings)*. | All public visitors (when enabled) |
| `wordpress_test_cookie`, `wordpress_logged_in_*`, `wordpress_*`, `wp-settings-*` | **WordPress Core** | Strictly necessary session and authentication cookies to verify cookie support and maintain logged-in sessions. | Authenticated WordPress / Admin users only (not set for anonymous visitors) |

> **Note:** The custom `tech5` theme, **WP Fastest Cache**, **Yoast SEO**, **Safe SVG**, and **Performance Lab** do **not** set tracking cookies in visitors' browsers.

### B. Security / Anti-Spam Cookies (Support Form Only)

| Cookie / Storage | Provider / Plugin | Purpose | Scope |
| :--- | :--- | :--- | :--- |
| `_GRECAPTCHA` (and reCAPTCHA local storage) | **Google reCAPTCHA v2** (`wpcf7-recaptcha` + Contact Form 7) | Protects the **Technical Support** form (`/technical-support/`) against automated spam and bot submissions. *(Note: requires Google reCAPTCHA API keys to be configured under Contact → Integration).* | Visitors on `/technical-support/` once keys are active |

### C. Analytics, Advertising & Marketing Cookies

- **None currently installed:** No Google Analytics (GA4), Google Tag Manager, Meta Pixel, or advertising scripts are currently configured in the theme or in **GDPR Cookie Compliance**.
- **Future additions:** If analytics or marketing tags (e.g., GA4) are added later, they must be configured inside **GDPR Cookie Compliance → Third-Party / Advanced Cookies** so they remain blocked until explicit user consent is granted, and their cookie names (e.g., `_ga`, `_ga_*`) must be added to the Cookie Policy.

---

## 2. External & Third-Party Services

| Service | Domain / Endpoint | Where Used | Data & Cookie Behavior |
| :--- | :--- | :--- | :--- |
| **Google Fonts** | `fonts.googleapis.com`, `fonts.gstatic.com` | Global (`functions.php` enqueues *Inter*, *Montserrat*, and *Roboto*) | Does **not** set cookies. The visitor's browser requests font files from Google servers, transmitting the visitor's IP address and User-Agent header. |
| **Google reCAPTCHA v2** | `google.com/recaptcha` / `recaptcha.net` | **Technical Support** (`/technical-support/`) | Anti-spam verification on form submission. Sets security cookies/storage (`_GRECAPTCHA`) and processes browser interaction data under Google's Privacy Policy and Terms. |
| **BambooHR** | `https://tech5usa.bamboohr.com/careers` | **Careers at TECH5 USA** (`/careers/`, `inc/careers.php`) | Job openings are fetched **server-side** via PHP (`wp_remote_get` with a 1-hour transient cache). Visiting `/careers/` does **not** load BambooHR scripts or set BambooHR cookies. Users are only subject to BambooHR's own cookies/privacy policy after clicking an opening and leaving to `tech5usa.bamboohr.com`. |
| **WP Mail SMTP & Flamingo** | Configured SMTP relay + WP database | **Technical Support** (`/technical-support/`) | Server-side transactional email delivery and WP Admin ticket storage (*Flamingo → Inbound Messages*) for submitted support fields (name, email, phone, product, subject, description). Sets **no** browser cookies. |
