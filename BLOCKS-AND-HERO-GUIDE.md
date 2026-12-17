# TECH5 US — Modular Gutenberg Blocks & Hero Banner Guide

This document describes all custom native Gutenberg blocks (`TECH5` category), refined WordPress core block styles, scroll animations, and Hero Banner / Page Header management in the `tech5` theme.

---

## 1. Custom Native Blocks (`Blocks → TECH5`)

All custom blocks are registered in [`wp-content/themes/tech5/inc/blocks.php`](wp-content/themes/tech5/inc/blocks.php) and [`wp-content/themes/tech5/assets/js/blocks.js`](wp-content/themes/tech5/assets/js/blocks.js) using native Gutenberg `InnerBlocks` (zero custom-field plugin dependencies). All default image slots use the lightweight placeholder [`glass-card-placeholder.svg`](wp-content/themes/tech5/assets/icons/domain/glass-card-placeholder.svg) (`364 B`) for instant editor insertion.

| Block | Slug | Structure & Styling | Inspector Options |
| --- | --- | --- | --- |
| **Glass Card** | `tech5/glass-card` | White card (`#ffffff`), `1px solid rgba(221, 231, 242, 0.5)`, `24px` radius, `24px` padding, `12px` vertical gap. Icon (`65px` height), Title (`Montserrat Bold 16px`, `#006767`), Body (`Roboto Regular 14px / 1.5`, `#334155`). Equal-height inside `core/columns` with top-aligned content. | Native Gutenberg controls |
| **Icon + Text Item** | `tech5/icon-text-item` | Horizontal row (`16px` gap): fixed `48×48px` `#1b3a6a` square icon box (`4px` radius, `24×24px` inner icon) + `Montserrat Regular 16px` text (`#334155`). | Native Gutenberg controls |
| **Credential Card** | `tech5/credential-card` | Responsive card (`#ffffff`, `8px` radius): column on `< 768px` (`37×36px` icon above text, `12px` padding), row on `>= 768px` (`49×48px` icon left of text, `16px` padding). Title: `Montserrat ExtraBold 12px` uppercase `#1b3a6a`; Subtitle: `Montserrat Regular 12px` `#334155`. | Native Gutenberg controls |
| **Numbered + Text Item** | `tech5/numbered-text-item` | Horizontal row (`16px` gap): fixed `48×48px` `#1b3a6a` box (`4px` radius) with editable `Montserrat Bold 18px` white number + `16px Bold` title and `16px Regular` text (`#334155`). | Native Gutenberg controls |
| **Glass Card + Link** | `tech5/glass-card-link` | White `Glass Card` without icon: `Montserrat Bold 18px` title (`#006767`), `Montserrat Regular 16px` text (`#334155`), and `Montserrat Bold 16px / 1.4` accent link (`#ff6a13`). | Native Gutenberg controls |
| **Timeline** | `tech5/timeline` | Responsive grid container accepting `tech5/timeline-item` children. `< 640px`: 1-col white cards (`16px` radius, `24px` padding); `640–1023px`: 2-col clean grid; `>= 1024px`: 3 or 4 columns with `#006767` dashed connectors, `8px` end dots, and automatic row-jump connectors. | **Desktop columns:** `3` or `4` |
| **Timeline Item** | `tech5/timeline-item` | Individual step: `70×70px` `#1b3a6a` icon box (`56×56px` on `< 640px`), optional `Montserrat Bold 16px` `#ff6a13` pretitle, `Montserrat Bold 18px` title, and `Montserrat Regular 16px` text. | **Show pretitle:** toggle (`true` / `false`) |
| **Showcase Card** | `tech5/showcase-card` | Centered white card (`16px` radius, `48px 32px 32px` desktop padding, `24px` gap): `40px Bold` centered title, optional `16px` text, optional `#ff6a13` button, and optional bottom-aligned image. | **Show text**, **Show button / link**, **Show image** toggles |
| **CTA** | `tech5/cta` | Dark gradient banner (`24px` radius, `linear-gradient(93.45deg, rgb(1, 41, 60) 51.77%, #1b3a6a 102.78%)`). Desktop/tablet: 2-col grid (top-aligned `36px ExtraBold` title, `16px` text, `#ff6a13` button on left; image on right). Mobile `< 768px`: Title → Text → Centered Image → Full-width Button. | Native Gutenberg controls |
| **Hero Credentials Bar** | `tech5/hero-credentials` | Floating white container (`24px` radius, `0 4px 40px rgba(0,0,0,0.08)`, `1178px` max-width) holding 4 `tech5/credential-card` blocks with `#dde7f2` vertical dividers on `>= 1024px` and `-79px` top overlap over a preceding Hero Banner. | Native Gutenberg controls |

---

## 2. Refined Core Block Styles (`inc/block-patterns.php`)

- **`core/media-text` → `Tech5 Media & Text` (`.is-style-tech5-media-text`):**
  `16px` rounded image corners, responsive gap (`24px` → `32px` → `48px`), zero outer content padding, `Montserrat Bold clamp(28px, 3vw, 40px)` heading, `16px Regular` text, and `#ff6a13` CTA button.
- **`core/cover` → `Tech5 Hero Cover` (`.is-style-tech5-hero-cover`):**
  Centered full-width cover (`clamp(500px, 68vh, 712px)`), dark gradient scrim, centered `40px Bold` title, `20px Regular` subtitle, and `#ff6a13` button.
- **`core/cover` → `Tech5 Hero Banner` (`.is-style-tech5-hero-banner`):**
  Used by the **Hero Banner** pattern (`tech5/hero-banner`). Full-bleed `100vw` cover (`min-height: 832px` at `>= 1280px`) with top/bottom padding cleared for the fixed header and floating credentials bar, and a left-aligned text column (`max-width: min(55%, 620px)`) inside the `1280px` container.

---

## 3. Hero Banner & Default Page Header Management

The theme uses a single [`page.php`](wp-content/themes/tech5/page.php) template for all standard pages:

1. **Default Page Header (`.tech5-page-hero`):**
   - If a page does **not** begin with a `core/cover` block, `page.php` automatically renders a dark full-width header (`453px` desktop / `320px` mobile) using the page's **Featured Image** as background, a dark gradient overlay, and the native page title (`the_title()`) in white `Montserrat Bold`.
2. **Hero Banner Pattern (`Patterns → Tech5 → Hero Banner`):**
   - Combines a `core/cover.is-style-tech5-hero-banner` (`alignfull`, containing H1 title, H3 subtitle, paragraph, and CTA button) followed by `tech5/hero-credentials` (4-column floating bar).
   - In Gutenberg's `Cover` toolbar, editors can use the native **Use featured image** button or pick any custom background image.
   - When this pattern (or any `core/cover`) is the **first block** on a page, `page.php` automatically hides `.tech5-page-hero` so the Hero Banner replaces the default page title without duplication.
3. **Fixed Compact Header ([`site-header.php`](wp-content/themes/tech5/template-parts/site-header.php)):**
   - The site `<header id="masthead">` is always `position: fixed`, transparent at `scrollY = 0` over hero headers, and smoothly transitions to a compact dark translucent bar (`.is-scrolled`) when scrolling down.

---

## 4. Scroll Animations ([`animations.js`](wp-content/themes/tech5/assets/js/animations.js))

All animations respect `prefers-reduced-motion: reduce`:
- **Hero Banner background parallax:** GPU-composited `translate3d` on scroll (`scale(1.08)`).
- **`Media & Text` differential parallax:** Gentle vertical offset on `.wp-block-media-text__media` (`>= 768px`) without cropping or masking the image.
- **Staggered fade-up reveal:** `IntersectionObserver` reveals cards, timeline steps, list items, headings, and CTAs top-to-bottom and left-to-right (`75ms` stagger, `0.65s` ease-out).
