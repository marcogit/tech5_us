# Tech5 US — Figma Design System Specification

Análisis detallado extraído directamente del archivo de Figma `Tech5-Website2026--Copia-` (`fileKey: yoErIY6cyt9fnzPmIaqRqJ`), páginas `01 Foundations`, `02 Variables`, `03 Components`, `07 Developer Handoff` y `00 Source Website`.

---

## 1. Estructura del archivo Figma

| Página | ID | Propósito |
|---|---|---|
| `00 Source Website` | `346:19355` | Pantallas completas del sitio (`HOME`, `LE-SOLUTIONS`, `LE-IDENTIFY`, `LE-INVESTIGATIVE`, `LE-CAPTURE`, `LE-CIVIL_APPLICANT`, `LE-About TECH5 USA`, `T5_SUPPORT`, `T5_CAREERS`, `T5_CERTIFICATIONS`, `T5_EVENTS`, `T5_BLOG`) |
| `01 Foundations` | `363:1947` | Paleta de colores, escala tipográfica, espaciados, radios y sombras |
| `02 Variables` | `363:1948` | Tabla de tokens Figma ↔ variables CSS |
| `03 Components` | `363:1949` | Biblioteca de componentes (`Button`, `Badge`, `Input`, `Navigation/Link`, `Card/*`, `Navbar`, `Hero`, `CTA`, `Footer`, etc.) |
| `04 Patterns` | `363:1950` | Patrones compuestos |
| `06 Responsive` | `363:1952` | Comportamiento responsive |
| `07 Developer Handoff` | `363:1953` | Variables CSS, tipografía, configuración Tailwind, breakpoints, animaciones e iconos |
| `08 Documentation` | `363:1954` | Documentación del sistema |

---

## 2. Paleta de Colores

### Brand & Accent
| Grupo | Token | Hex | Variable CSS | Clase Tailwind |
|---|---|---|---|---|
| **Primary** | Default | `#1B3A6A` | `--color-primary` | `bg-primary` / `text-primary` |
| **Primary** | Dark | `#0F172A` | `--color-primary-dark` | `bg-primary-dark` |
| **Primary** | Light | `#173A67` | `--color-primary-light` | `bg-primary-light` |
| **Primary** | 50 | `#DDE7F2` | `--color-primary-50` | `bg-primary-50` |
| **Secondary** | Default | `#006767` | `--color-secondary` | `bg-secondary` |
| **Secondary** | Dark | `#003148` | `--color-secondary-dark` | `bg-secondary-dark` |
| **Secondary** | Light | `#00A6A6` | `--color-secondary-light` | `bg-secondary-light` |
| **Accent** | Default | `#FF6A13` | `--color-accent` | `bg-accent` |
| **Accent** | Dark (Hover) | `#F26522` | `--color-accent-dark` | `bg-accent-dark` |
| **Accent** | Light / Pressed | `#CB673A` | `--color-accent-pressed` | `bg-accent-pressed` |
| **Interactive** | Default | `#2563EB` | `--color-interactive` | `bg-interactive` |
| **Interactive** | Dark | `#1F4A8A` | `--color-interactive-dark` | `bg-interactive-dark` |
| **Interactive** | Light | `#2D7FF9` | `--color-interactive-light` | `bg-interactive-light` |

### Semantic, Surface, Text & Border
| Grupo | Token | Hex | Variable CSS |
|---|---|---|---|
| **Semantic** | Success | `#006767` | `--color-success` |
| **Semantic** | Warning | `#FF6A13` | `--color-warning` |
| **Semantic** | Error | `#DC2626` | `--color-error` |
| **Semantic** | Info | `#2563EB` | `--color-info` |
| **Surface** | Default | `#FFFFFF` | `--color-surface` |
| **Surface** | Secondary | `#FBFBFD` | `--color-surface-secondary` |
| **Surface** | Tertiary | `#F6F8FA` | `--color-surface-tertiary` |
| **Surface** | Muted | `#F5F5F5` | `--color-surface-muted` |
| **Text** | Primary | `#0F172A` | `--color-text-primary` |
| **Text** | Secondary | `#334155` | `--color-text-secondary` |
| **Text** | Tertiary | `#3C3C3B` | `--color-text-tertiary` |
| **Text** | Disabled | `#848A8A` | `--color-text-disabled` |
| **Text** | Inverse | `#FFFFFF` | `--color-text-inverse` |
| **Border** | Default | `#E2E2E2` | `--color-border` |
| **Border** | Subtle | `#DDE7F2` | `--color-border-subtle` |
| **Border** | Strong | `#D9D9D9` | `--color-border-strong` |
| **Border** | Divider | `#DFDFDF` | `--color-divider` |

---

## 3. Tipografía

### Familias tipográficas
- **Display & Body (`--font-display`, `--font-body`):** `Montserrat`, sans-serif (pesos `400`, `600`, `700`, `800`)
- **UI (`--font-ui`):** `Inter`, sans-serif (peso `800` en H3, `400–700` en UI)
- **Button & Utility (`--font-button`):** `Roboto`, sans-serif (pesos `400`, `500`, `800`)

### Escala tipográfica
| Estilo | Clase | Familia | Peso | Tamaño | Line-Height | Letter-Spacing | Extra |
|---|---|---|---|---|---|---|---|
| Display XL | `.display-xl` | Montserrat | 800 (ExtraBold) | `56px` | `1.2` | `-0.02em` | — |
| Display Large | `.display-lg` | Montserrat | 800 (ExtraBold) | `48px` | `1.2` | `-0.015em` | — |
| Display Medium | `.display-md` | Montserrat | 700 (Bold) | `44px` | `1.2` | `-0.01em` | — |
| Heading 1 | `.h1` | Montserrat | 800 (ExtraBold) | `40px` | `1.2` | `0` | — |
| Heading 2 | `.h2` | Montserrat | 700 (Bold) | `36px` | `1.3` | `0` | — |
| Heading 3 | `.h3` | Inter | 800 (ExtraBold) | `32px` | `1.3` | `0` | — |
| Heading 4 | `.h4` | Roboto | 800 (ExtraBold) | `22px` | `1.5` | `0` | — |
| Heading 5 | `.h5` | Montserrat | 700 (Bold) | `18px` | `1.4` | `0` | — |
| Heading 6 | `.h6` | Montserrat | 600 (SemiBold) | `16px` | `1.4` | `0` | — |
| Body Large | `.body-lg` | Montserrat | 400 (Regular) | `20px` | `1.6` | `0` | — |
| Body | `.body` | Montserrat | 400 (Regular) | `18px` | `1.6` | `0` | — |
| Body Small | `.body-sm` | Montserrat | 400 (Regular) | `16px` | `1.5` | `0` | — |
| Caption | `.caption` | Roboto | 400 (Regular) | `14px` | `1.5` | `0` | — |
| Button | `.btn-text` | Roboto | 500 (Medium) | `16px` | `1.5` | `0` | — |
| Overline | `.overline` | Montserrat | 800 (ExtraBold) | `12px` | `1.4` | `0.05em` | `uppercase` |

---

## 4. Botones (`03 Components / Button`, nodo `363:11194`)

- **Geometría base:** `padding: 8px 24px` (`px-6 py-2`), altura `40px`, `border-radius: 6px`, tipografía `Roboto Medium 16px / 1.5`, transición `150ms ease-in-out`.

| Variante | Clase | Default | Hover | Pressed | Focus | Disabled |
|---|---|---|---|---|---|---|
| **Primary** | `.btn-primary` | Fondo `#FF6A13`, texto `#FFFFFF` | Fondo `#F26522` | Fondo `#CB673A` | Fondo `#FF6A13`, borde `2px solid #1B3A6A` | Fondo `#FF6A13`, `opacity: 0.4` |
| **Secondary** | `.btn-secondary` | Fondo `#1B3A6A`, texto `#FFFFFF` | Fondo `#173A67` | Fondo `#0F172A` | Fondo `#1B3A6A`, borde `2px solid #FF6A13` | Fondo `#1B3A6A`, `opacity: 0.4` |
| **Ghost** | `.btn-ghost` | Transparente, texto `#1B3A6A` | Fondo `#F6F8FA` | Fondo `#DDE7F2` | Borde/ring `#1B3A6A` | `opacity: 0.4` |
| **Outline** | `.btn-outline` | Transparente, borde `1px solid #1B3A6A`, texto `#1B3A6A` | Fondo `#F6F8FA`, borde `#1B3A6A` | Fondo `#DDE7F2`, borde `#1B3A6A` | Borde `2px solid #1B3A6A` | Borde `#1B3A6A`, `opacity: 0.4` |

---

## 5. Espaciado, Radios, Sombras y Layout

- **Spacing (base 4px):** `4px`, `8px`, `12px`, `16px`, `20px`, `24px`, `32px`, `40px`, `48px`, `56px`, `64px`, `80px`, `96px`.
- **Border Radius:** `xs: 2px`, `sm: 4px`, `default: 6px`, `md: 8px`, `lg: 12px`, `xl: 16px`, `2xl: 20px`, `3xl: 24px`, `4xl: 32px`, `full: 9999px`.
- **Elevation / Shadows:**
  - `xs`: `0 1px 2px rgba(0,0,0,0.05)`
  - `sm`: `0 2px 8px rgba(0,0,0,0.08)`
  - `md`: `0 4px 16px rgba(0,0,0,0.10)`
  - `lg`: `0 4px 40px rgba(0,0,0,0.08)`
  - `xl`: `0 8px 64px rgba(0,0,0,0.15)`
- **Breakpoints y Grid:**
  - Mobile: `390px` (4 columnas, gutter `16px`, padding contenedor `20px`)
  - Tablet: `1024px` (8 columnas, gutter `16px`, padding contenedor `32px`)
  - Desktop: `1440px` (12 columnas, gutter `16px`, `max-width: 1280px`, padding contenedor `60px`)
- **Iconos:** XS `16px`, SM `20px`, MD `24px`, LG `32px`, XL `48px`, 2XL `64px` (área táctil mínima `44×44px`).
