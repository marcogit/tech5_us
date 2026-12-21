# TECH5 US — New Pages, Blocks & Functionalities Documentation

Last updated: December 21, 2026

## 1. New Pages Created

| Page Title | Slug / Path | Purpose & Structure |
| :--- | :--- | :--- |
| **Blog** | `/blog/` | Editable header/intro + `tech5/contact-flash` press box + `[tech5_blog]` shortcode (category filter bar, horizontal news cards, pagination) + `tech5/cta`. |
| **Events** | `/events/` | Editable header/intro + `tech5/quote-box` callout + `[tech5_events]` shortcode (auto-split into *Upcoming Events* and *Past Events* grids) + `tech5/cta`. |
| **Certifications** | `/certifications/` | Standard page hero + centered `Tech5 Side Padding` intro + `Tech5 Gray Box` 2-column grid with `tech5/certification-card` blocks + `tech5/cta`. |
| **Careers at TECH5 USA** | `/careers/` | Standard page hero + `Media & Text` intro + 2-column section (*Imagine a workplace where* + dark `tech5/quote-box` *We are:*) + `[tech5_positions]` (BambooHR live feed) + `Media & Text` & 5 `tech5/glass-card` items. |
| **Technical Support** | `/technical-support/` | Standard page hero + 2-column layout (Documentation & internal platform links on the left; `Tech5 Elevated Card` containing Contact Form 7 on the right) + `tech5/cta`. |
| **TECH5 Privacy and Cookies Policy** | `/privacy-policy/` | Official privacy policy page linked from the footer (`TECH5 Privacy and Cookies Policy`) and the Contact Form 7 legal acceptance checkbox. |

---

## 2. New Custom Blocks (`Tech5` Category) & Group Styles

### Custom Blocks (`inc/blocks.php`, `assets/js/blocks.js`)
- **`tech5/contact-flash` (`Contact Flash`)**: `#F6F8FA` rounded (`16px`) notice box with `Roboto Bold 14px` text and accent `#FF6A13` links.
- **`tech5/quote-box` (`Quote Box`)**: `#012336` rounded (`16px`) callout card with a `#006767` offset background layer (`z-index: 1` behind `#012336` `z-index: 2`). Supports both centered quote copy and left-aligned `tech5/icon-text-item` lists (`We are:`).
- **`tech5/certification-card` (`Certification Card`)**: White card (`24px` radius, `border: 1px solid #DDE7F280`, subtle shadow) with centered heading, paragraph, `240x220` image, and bottom-aligned `#FF6A13` button.
- **`tech5/blog-feed` (`Blog Feed`)**: Dynamic Gutenberg wrapper for `[tech5_blog]`.
- **`tech5/events-feed` (`Events Feed`)**: Dynamic Gutenberg wrapper for `[tech5_events]`.
- **`tech5/positions-feed` (`Open Positions Feed`)**: Dynamic Gutenberg wrapper for `[tech5_positions]`.

### Normalized `core/group` Styles (`inc/block-patterns.php`)
Available directly in the Gutenberg **Styles** panel:
- **`Default`**: Transparent, no extra padding.
- **`Tech5 Side Padding` (`is-style-tech5-inset`)**: Transparent with progressive horizontal padding (`16px` mobile, `48px` tablet, `100px` desktop).
- **`Tech5 Gray Box` (`is-style-tech5-gray-box`)**: `#F5F8FC` background, `16px` border-radius, uniform `16px` mobile padding (`32px 36px` tablet, `32px 48px` desktop).
- **`Tech5 Elevated Card` (`is-style-tech5-elevated-card`)**: White `#FFFFFF` card, `16px` border-radius, Figma shadow `0px 4px 16px 0px #C3C3C3`, `32px 24px` mobile padding (`36px 32px` desktop).
- **`Tech5 Glass Card` (`is-style-tech5-glass-card`)**: Legacy compatibility style.

---

## 3. Dynamic Modules & Templates

- **Blog (`inc/blog.php`, `single.php`)**:
  - `[tech5_blog]` renders horizontal category filters (`All Posts` + active categories), `294x216` rounded-`8px` news cards, client-side filtering, and Figma-styled pagination (`Prev`, numbered pages, `Next`, 4 posts per page by default).
  - `single.php` provides a sober, readable single-article template with dark corporate header, category pills, featured image, and previous/next navigation.
- **Events (`inc/events.php`, `single-tech5_event.php`)**:
  - Native `tech5_event` Custom Post Type with *Start Date*, *End Date*, *Location*, and optional *External URL*.
  - Automatically separates events into **Upcoming Events** and **Past Events** based on the current date.
- **Careers — BambooHR Auto-Sync (`inc/careers.php`)**:
  - Dedicated **Careers** settings page in WordPress Admin to configure the BambooHR Careers base URL (default: `https://tech5usa.bamboohr.com/careers`) and trigger manual cache refresh.
  - Fetches live openings from `<url>/list` (1-hour transient cache) and links each card directly to BambooHR (`https://tech5usa.bamboohr.com/careers/{id}`).

---

## 4. Menus, Support Form, Favicons & Visual Polish

- **WordPress Native Menus (`functions.php`, `site-header.php`, `site-footer.php`)**:
  - `tech5_get_menu_tree()` reads `Primary Navigation` and `Footer Navigation` from **Appearance → Menus** while preserving the exact Figma markup, dropdowns, and mobile drawer.
- **Support Form (`Technical Support`)**:
  - Powered by **Contact Form 7 (`6.0.6`)**, **Flamingo (`2.5`)** (stores inbound tickets in WP Admin), **WP Mail SMTP**, and **ReCaptcha v2 for Contact Form 7**.
  - Styled globally via `.wpcf7` rules inside `assets/src/css/main.css` (inside a `Tech5 Elevated Card` group).
- **Favicon (`assets/images/favicon/`, `functions.php`)**:
  - Loaded across frontend, login, and admin screens via `tech5_output_favicons()`.
- **Animations & Layout Refinements**:
  - Standard page heroes (`.tech5-page-hero`) now share the `2.8s` background fade, `1.05s` title fade-up, and minimal-zoom parallax (`scale(1.025)`).
  - Scroll-reveal (`tech5-reveal`) extended to Blog, Events, Careers cards, Contact Flash, and Quote Box.
  - `CTA` block refactored with `.tech5-cta__copy` inner wrapper (`16px` outer container padding, generous inner copy padding across all viewports).
  - Footer updated to match Figma (removed top border line, updated `T5-Investigative` label, linked Privacy Policy).
