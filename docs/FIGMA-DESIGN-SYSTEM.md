# TECH5 USA — Figma Design System Specification

Design tokens extracted and audited from the `Tech5-Website2026` Figma project (`00 Source Website`, `0:1 Graphic Design System`, `01 Foundations`, `02 Variables`, `03 Components`, and `07 Developer Handoff`).

---

## 1. Figma File Structure

| Page | Node ID | Purpose |
|---|---|---|
| `00 Source Website` | `346:19355` | Production website screens (`HOME`, `LE-SOLUTIONS`, `LE-IDENTIFY`, `LE-INVESTIGATIVE`, `LE-CAPTURE`, `LE-CIVIL_APPLICANT`, `LE-About TECH5 USA`, `T5_SUPPORT`, `T5_CAREERS`, `T5_CERTIFICATIONS`, `T5_EVENTS`, `T5_BLOG`) |
| `0:1 Graphic Design System` | `0:1` | Production component symbols, Law Enforcement domain icons, biometrics, hero illustrations, backgrounds, and infographics |
| `01 Foundations` | `363:1947` | Color palette, typography scale, spacing, radii, and shadows |
| `02 Variables` | `363:1948` | Figma variable-to-CSS custom property mapping |
| `03 Components` | `363:1949` | UI component specifications (`Button`, `Badge`, `Input`, `Navigation/Link`, `Card/*`) |
| `07 Developer Handoff` | `363:1953` | CSS custom properties, Tailwind tokens, breakpoints, transitions, and icon sizing |

---

## 2. Color Palette

### Brand & Accent
| Group | Token | Hex | CSS Variable | Tailwind Utility |
|---|---|---|---|---|
| **Primary** | Default | `#1B3A6A` | `--color-primary` | `bg-primary` / `text-primary` |
| **Primary** | Dark | `#0F172A` | `--color-primary-dark` | `bg-primary-dark` |
| **Primary** | Light | `#173A67` | `--color-primary-light` | `bg-primary-light` |
| **Primary** | 50 | `#DDE7F2` | `--color-primary-50` | `bg-primary-50` |
| **Secondary** | Default (Teal) | `#006767` | `--color-secondary` | `bg-secondary` |
| **Secondary** | Dark (Brand Navy) | `#003148` | `--color-secondary-dark` | `bg-secondary-dark` |
| **Secondary** | Light | `#00A6A6` | `--color-secondary-light` | `bg-secondary-light` |
| **Accent** | Default (Orange) | `#FF6A13` | `--color-accent` | `bg-accent` |
| **Accent** | Dark (Hover) | `#F26522` | `--color-accent-dark` | `bg-accent-dark` |
| **Accent** | Pressed | `#CB673A` | `--color-accent-pressed` | `bg-accent-pressed` |
| **Interactive** | Default | `#2563EB` | `--color-interactive` | `bg-interactive` |

### Semantic, Surface, Text & Border
| Group | Token | Hex | CSS Variable |
|---|---|---|---|
| **Semantic** | Success / Warning / Error / Info | `#006767` / `#FF6A13` / `#DC2626` / `#2563EB` | `--color-success`, `--color-warning`, `--color-error`, `--color-info` |
| **Surface** | Default / Secondary / Tertiary / Muted | `#FFFFFF` / `#FBFBFD` / `#F6F8FA` / `#F5F5F5` | `--color-surface*` |
| **Text** | Primary / Secondary / Tertiary / Disabled / Inverse | `#0F172A` / `#334155` / `#3C3C3B` / `#848A8A` / `#FFFFFF` | `--color-text-*` |
| **Border** | Default / Subtle / Strong / Divider | `#E2E2E2` / `#DDE7F2` / `#D9D9D9` / `#DFDFDF` | `--color-border*`, `--color-divider` |

---

## 3. Audited Typography Scale

- **Primary Font Family (`--font-display`, `--font-body`, `--font-button`):** `Montserrat`, sans-serif (`400`, `500`, `600`, `700`, `800`)
- **UI Font Family (`--font-ui`):** `Inter`, sans-serif (`800` in `.h3`)

| Style | Class | Family | Weight | Size | Line-Height | Letter-Spacing |
|---|---|---|---|---|---|---|
| Display XL | `.display-xl` | Montserrat | 800 | `56px` | `1.2` | `-0.02em` |
| Display Large | `.display-lg` | Montserrat | 800 | `48px` | `1.2` | `-0.015em` |
| Display Medium | `.display-md` | Montserrat | 700 | `44px` | `1.2` | `-0.01em` |
| Heading 1 (Production) | `.h1` | Montserrat | 700 | `40px` | `1.2` | `0` |
| Heading 1 ExtraBold (CTA) | `.h1-extrabold` | Montserrat | 800 | `40px` | `1.2` | `0` |
| Heading 2 | `.h2` | Montserrat | 700 | `36px` | `1.3` | `0` |
| Heading 3 | `.h3` | Inter | 800 | `32px` | `1.3` | `0` |
| Heading 4 | `.h4` | Montserrat | 700 | `22px` | `1.4` | `0` |
| Heading 5 | `.h5` | Montserrat | 700 | `18px` | `1.4` | `0` |
| Heading 6 | `.h6` | Montserrat | 600 | `16px` | `1.4` | `0` |
| Subheader / Body Large | `.body-lg` | Montserrat | 400 | `20px` | `1.5` | `0` |
| Body Lead | `.body` | Montserrat | 400 | `18px` | `1.6` | `0` |
| Body Default (`body`) | `.body-sm` | Montserrat | 400 | `16px` | `1.5` | `0` |
| Caption | `.caption` | Montserrat | 400 | `14px` | `1.5` | `0` |
| Button | `.btn-text` | Montserrat | 700 | `16px` | `1.25` | `0` |
| Overline | `.overline` | Montserrat | 800 | `12px` | `1.4` | `+0.05em` (`uppercase`) |

---

## 4. Buttons (Audited Production Spec)

- **Base `.btn`:** `padding: 8px 24px`, `min-height: 40px`, `border-radius: 8px`, `Montserrat Bold 16px / 1.25` (`Montserrat Regular 16px` on `.btn-header-outline`), `150ms ease-in-out` transition, `opacity: 0.4` when disabled.
- **Variants:** `.btn-primary` (`#FF6A13`), `.btn-secondary` (`#003148`), `.btn-outline` (`1px #003148`), `.btn-outline-orange` (`1px #FF6A13`), `.btn-header-outline` (`1px #FFFFFF` on dark header), `.btn-white` (`#FFFFFF` / `#003148`), `.btn-ghost`.

---

## 5. Breakpoints & Containers (Audited against `00 Source Website`)

- **Mobile (`390px`):** `padding-inline: 24px` (`342px` inner width).
- **Tablet (`768px`):** `padding-inline: 32px` (`704px` inner width).
- **Desktop (`1280px`):** `max-width: 1280px`, `padding-inline: 48px` (`1184px` inner width; `.tech5-container-footer` uses `60px` → `1160px`).
