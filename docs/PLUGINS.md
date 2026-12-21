# TECH5 USA — Installed Plugins & Purpose

Last updated: December 22, 2026

All active WordPress plugins in this project (`20` total), grouped by functional area, with their installed version and role in the TECH5 USA platform.

---

## 1. Forms, Mail Delivery & Security

| Plugin | Version | Purpose |
| :--- | :--- | :--- |
| **Contact Form 7** (`contact-form-7`) | `6.0.6` | Powers the **Technical Support** form (`/technical-support/`) with custom two-column layout, product selector, privacy policy acceptance checkbox, and global `.wpcf7` styling. *(Pinned at `6.0.6` for PHP 8.2 compatibility.)* |
| **Flamingo** (`flamingo`) | `2.5` | Stores all inbound Contact Form 7 submissions directly inside WordPress Admin (*Flamingo → Inbound Messages*) as an auditable support ticket log. *(Pinned at `2.5` for PHP 8.2 compatibility.)* |
| **WP Mail SMTP** (`wp-mail-smtp`) | `4.11.0` | Ensures reliable transactional email delivery from WordPress and Contact Form 7 via authenticated SMTP instead of PHP `mail()`. |
| **ReCaptcha v2 for Contact Form 7** (`wpcf7-recaptcha`) | `1.6.0` | Adds Google reCAPTCHA v2 (`I'm not a robot` checkbox) anti-spam protection to the Technical Support form. |

---

## 2. Content Modeling & Media

| Plugin | Version | Purpose |
| :--- | :--- | :--- |
| **Secure Custom Fields** (`secure-custom-fields`) | `6.9.12.1` | Provides structured custom field groups (`tech5_scf()`) for custom post types and modular template metadata. |
| **Safe SVG** (`safe-svg`) | `2.5.2` | Enables sanitized SVG uploads and Media Library previews, preventing malicious XML/script payloads when editors upload SVG assets. |

---

## 3. SEO, Compliance & Redirects

| Plugin | Version | Purpose |
| :--- | :--- | :--- |
| **Yoast SEO** (`wordpress-seo`) | `29.1` | Manages search engine metadata (titles, descriptions, Open Graph/social previews, XML sitemaps, and canonical URLs) across all pages, blog posts, and events. |
| **GDPR Cookie Compliance** (`gdpr-cookie-compliance`) | `5.3.2` | Displays and manages the cookie consent banner and user privacy preferences in alignment with the **TECH5 Privacy and Cookies Policy** (`/privacy-policy/`). |
| **Redirection** (`redirection`) | `5.10.1` | Manages 301/302 URL redirects and 404 monitoring cleanly from WordPress Admin without modifying server `.htaccess` or code. |

---

## 4. Caching & Performance Optimization

| Plugin | Version | Purpose |
| :--- | :--- | :--- |
| **WP Fastest Cache** (`wp-fastest-cache`) | `1.5.7` | Generates static HTML cache files, minifies assets, and improves Time to First Byte (TTFB) for anonymous visitors. |
| **Performance Lab** (`performance-lab`) | `4.2.0` | Official WordPress Performance Team hub managing modular Core Web Vitals optimization plugins. |
| **Optimization Detective** (`optimization-detective`) | `1.0.0-beta7` | Collects real-user viewport/LCP metrics to power intelligent resource prioritization plugins. |
| **Image Prioritizer** (`image-prioritizer`) | `1.0.0-beta4` | Automatically applies `fetchpriority="high"` to above-the-fold LCP images and optimizes lazy-loading behavior. |
| **Embed Optimizer** (`embed-optimizer`) | `1.0.0-beta6` | Reduces layout shift (CLS) and defers offscreen oEmbed scripts/iframes for faster page loads. |
| **Enhanced Responsive Images** (`auto-sizes`) | `1.8.0` | Improves `sizes="auto"` accuracy on lazy-loaded responsive images so browsers fetch optimal resolutions. |
| **Image Placeholders** (`dominant-color-images`) | `1.3.0` | Computes dominant colors for uploaded images to render instant background placeholders while images load. |
| **Modern Image Formats** (`webp-uploads`) | `2.7.1` | Automatically generates WebP/AVIF sub-sizes for uploaded JPEG/PNG images to reduce payload size. |
| **Speculative Loading** (`speculation-rules`) | `1.7.0` | Uses the browser Speculation Rules API to prefetch/prerender likely next navigations on hover/viewport. |
| **Instant Back/Forward** (`nocache-bfcache`) | `1.3.3` | Optimizes cache headers so browser Back/Forward navigation restores pages instantaneously from `bfcache`. |
| **View Transitions** (`view-transitions`) | `1.2.1` | Enables smooth cross-document View Transitions API page animations between internal navigations. |

---

## Notes on PHP Compatibility
- Both local (`MAMP PHP 8.2.0`) and Staging (`Dockerfile: wordpress:php8.2-apache`) run **PHP 8.2**.
- **Contact Form 7 (`6.0.6`)** and **Flamingo (`2.5`)** are intentionally kept at their latest PHP 8.2-compatible releases until both environments are upgraded to PHP 8.3+.
