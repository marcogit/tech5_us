# Figma Design System Audit & Discrepancies (`Tech5-Website2026`)

> **Purpose:** Technical and design review document for alignment with the Project Manager and Design Lead, comparing the documentation pages (`01 Foundations`, `02 Variables`, `03 Components`, `07 Developer Handoff`) against the actual production screens (`00 Source Website` and `0:1 Graphic Design System`).

---

## Executive Summary

During the foundational audit of the WordPress theme (Tailwind CSS v4), several discrepancies were identified inside the Figma file between the auto-generated documentation frames and the **actual production layouts in `00 Source Website` (`HOME`, `LE-*`, `T5_*`)**.

To prevent rework, **the production screens in `00 Source Website` were adopted as the primary source of truth**, and every discrepancy is documented below with exact Figma node IDs.

---

## 1. Button Typography (`Roboto` vs. `Montserrat`)

- **Documentation (`03 Components 363:11194`, `07 Developer Handoff 364:1954`):** Specifies `Roboto Medium (500) · 16px / 1.5` for all buttons.
- **Production Screens (`Header 724:4072`, `HOME 765:5474`, `Button 3:70`):**
  - Header buttons (`Contact Sales`, `Contact Support`) use **`Montserrat Regular (400) · 16px`**.
  - Modern variants in `Button 3:70` (`Orange`, `white`, `Variant5`, `suborange`) use **`Montserrat Bold (700) · 16px`**.
  - Only legacy variants in `Button 3:70` (`Primary`, `Secondary`, `disabled`) and `CTA 765:5483` retained `Roboto Medium`.
- **Adopted Implementation:** Standardized on **`Montserrat`** (`700` for general CTA buttons, `400` for `.btn-header-outline`).

---

## 2. Button Border Radius (`6px` vs. `8px`)

- **Documentation (`363:11194`, `364:1957`):** `6px`.
- **Production Screens (`724:4072`, `765:5474`, `765:5483`, `Button 3:70`):** **`8px`** across all production buttons.
- **Adopted Implementation:** `8px` (`--radius-md`).

---

## 3. Site Header (`03 Components` vs. `00 Source Website`)

| Attribute | `03 Components / Navigation/Navbar` (`363:11263`) | `00 Source Website / Header` (`724:4072`, `765:5474`) |
|---|---|---|
| **Surface & Height** | White (`#FFFFFF`), ~`75px` | Dark navy (`#0F172A`) / hero overlay, **`120px`** |
| **Logo** | Gray placeholder box (`120×34px`) | **White TECH5 USA logo** (`118×33px`) |
| **Navigation Links** | `#003148`, `gap: 32px`, no chevrons | **White (`#FFFFFF`)**, `gap: 18px`, dropdown chevrons on `Products` & `Company` |
| **CTA Buttons** | Solid Orange & Blue (`Roboto Medium`, `6px`) | **White 1px Outline** (`Montserrat Regular`, `8px`, `145×40px`) |
| **Search Icon** | Omitted | Included on the right |
| **Menu Copy** | `"Use Cases"` | `"Uses Cases"` (minor typo in Figma layer) |

- **Adopted Implementation:** Production dark header (`724:4072`) with corrected `"Use Cases"` label.

---

## 4. Typography Scale (`H1`, `Body`, and Multi-Font Usage)

- **Heading 1 (`.h1`):** `07 Developer Handoff` specifies `Montserrat ExtraBold (800) 40px`, whereas production `Heading/H1` across `HOME` (`765:5474`, `765:5476`, `765:5479`) uses **`Montserrat Bold (700) 40px / 1.2`** (`800` is used only in CTA banners, mapped to `.h1-extrabold`).
- **Default Body Text:** `07 Developer Handoff` lists `18px`, whereas production `Text` across cards and paragraphs is **`Montserrat Regular (400) 16px / 1.5`**.

---

## 5. Breakpoints & Container Max-Widths

| Viewport | `07 Developer Handoff` (`364:1960`) | Production `HOME` (`765:5471`) | Key Difference |
|---|---|---|---|
| **Mobile** | `390px`, `20px` padding | `390px`, **`24px` padding** (`342px` inner width) | +4px side padding in production |
| **Tablet** | `1024px`, `32px` padding | **`768px`**, **`32px` padding** (`704px` inner width) | Actual tablet frames are `768px` |
| **Desktop** | `1440px`, `max-width: 1280px`, `60px` padding | **`1280px`**, **`48px` padding** (`1184px` inner width; Footer uses `60px` → `1160px`) | Production desktop canvas is `1280px` with `1184px` section content width |

---

## 6. Alignment Questions for Project Management & Design

1. **Single Font Family:** Should we consolidate 100% of typography onto **`Montserrat`** (dropping `Inter` and `Roboto` entirely) for visual consistency and faster page loads?
2. **Header Variant:** Confirm whether the dark header (`#0F172A`) is used globally across all pages.
3. **Primary Brand Navy:** Confirm `#003148` as primary dark brand navy alongside `#1B3A6A` and `#FF6A13` accent orange.
4. **Wide Screens (`> 1440px`):** Confirm keeping content centered at `max-width: 1280px` (`1184px` inner width) with full-bleed section backgrounds.
5. **Footer Layout:** Confirm the horizontal production footer (`765:5484` + `FooterMobile 765:5690`) over the 3-column placeholder footer in `03 Components` (`363:11290`).
