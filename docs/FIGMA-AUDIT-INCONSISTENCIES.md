# Auditoría de Inconsistencias en Figma (`Tech5-Website2026`)

> **Propósito:** Documento de revisión técnica y de diseño para alinear criterios con el gestor del proyecto y el equipo de diseño antes de iniciar la maquetación de bloques y páginas en WordPress.

---

## Resumen ejecutivo

Durante la preparación de la base del tema WordPress (Tailwind CSS v4) se detectaron **diferencias relevantes entre las páginas documentales del sistema de diseño** (`01 Foundations`, `02 Variables`, `03 Components`, `07 Developer Handoff`) y **las pantallas reales de producción** (`00 Source Website` — `HOME`, `LE-*`, `T5_*` — y la biblioteca original `0:1 Graphic Design System`).

Para evitar retrabajo durante el desarrollo, se ha tomado como **fuente de verdad principal las pantallas reales de `00 Source Website`** y se detallan a continuación todas las discrepancias encontradas con sus nodos exactos en Figma.

---

## 1. Tipografía en botones (mezcla de `Roboto` y `Montserrat`)

- **Qué dice `01 Foundations` / `03 Components` (`363:11194`) / `07 Developer Handoff` (`364:1954`):**
  - Todos los botones usan `Roboto Medium (500) · 16px / 1.5`.
- **Qué hay en `00 Source Website` (`Header 724:4072` / `HOME 765:5474`) y `0:1 Graphic Design System` (`Button 3:70`):**
  - Los botones de cabecera (`Contact Sales`, `Contact Support`) usan **`Montserrat Regular (400) · 16px`**.
  - Las variantes modernas del componente `Button 3:70` (`Orange`, `white`, `Variant5`, `suborange`) usan **`Montserrat Bold (700) · 16px`**.
  - Solo las variantes antiguas heredadas de `Button 3:70` (`Primary`, `Secondary`, `disabled`) y el botón del banner `CTA 765:5483` conservan `Roboto Medium (500) · 16px`.
- **Criterio aplicado en código (provisional):**
  - Unificar los botones en **`Montserrat`**: `Montserrat Bold (700)` en botones CTA/generales y `Montserrat Regular (400)` en los botones outline de cabecera (`.btn-header-outline`).
- **Punto a validar con diseño:** ¿Confirmamos eliminar `Roboto` de todos los botones para mantener consistencia 100% `Montserrat`?

---

## 2. Radio de borde (`border-radius`) en botones

- **Qué dice `03 Components` (`363:11194`) y `07 Developer Handoff` (`364:1957`):**
  - `border-radius: 6px` (`--radius-default`).
- **Qué hay en `00 Source Website` (`724:4072`, `765:5474`, `765:5483`) y `Button 3:70`:**
  - Todas las instancias reales de botón en producción utilizan **`border-radius: 8px`**.
- **Criterio aplicado en código:** `border-radius: 8px` (`--radius-md`).

---

## 3. Cabecera (`Header` / `Navigation/Navbar`)

Existen **dos diseños distintos de cabecera** dentro del mismo archivo Figma:

| Aspecto | `03 Components / Navigation/Navbar` (`363:11263`) | `00 Source Website / Header` (`724:4072`, `765:5474`) |
|---|---|---|
| **Fondo y altura** | Blanco (`#FFFFFF`), ~`75px` | Oscuro / transparente sobre hero oscuro, **`120px`** |
| **Logo** | Caja placeholder gris (`120×34px`) | Logo **TECH5 USA blanco** (`118×33px`) |
| **Enlaces** | `#003148`, `gap: 32px`, sin chevrons | **Blanco (`#FFFFFF`)**, `gap: 18px`, con chevron en `Products` y `Company` |
| **Botones CTA** | Sólidos: naranja (`#FF6A13`) y azul (`#1B3A6A`), `Roboto Medium`, `6px` | **Outline blancos** (`1px solid #FFFFFF`), **`Montserrat Regular`**, `8px`, `145×40px` |
| **Buscador** | No aparece | Incluye icono **Search** a la derecha de los CTA |
| **Copy del menú** | `"Use Cases"` (correcto) | `"Uses Cases"` (posible errata tipográfica en Figma) |

- **Criterio aplicado en código:** Implementado el **Header de producción (`724:4072`)** con texto corregido `"Use Cases"`.
- **Punto a validar con diseño:** ¿El sitio usará siempre cabecera oscura (o transparente sobre hero oscuro) o habrá páginas interiores con cabecera sobre fondo blanco?

---

## 4. Escala tipográfica y familias (`Montserrat` vs `Inter` vs `Roboto`)

- **Heading 1 (`H1`):**
  - `07 Developer Handoff` (`364:1954`) define `.h1` como `Montserrat ExtraBold (800) · 40px / 1.2`.
  - En `00 Source Website` (`HOME Hero 765:5474`, `CorePlatform 765:5476`, `SolutionsSplit 765:5479`), el estilo aplicado `Heading/H1` es **`Montserrat Bold (700) · 40px / 1.2`**. `ExtraBold (800)` solo aparece en el banner `CTA 765:5483`.
- **Texto cuerpo (`body`):**
  - `07 Developer Handoff` define `.body` como `18px / 1.6`.
  - En `00 Source Website`, el estilo general `Text` usado en párrafos y tarjetas es **`Montserrat Regular (400) · 16px / 1.5`** (`18px` se usa en subtítulos `Titles` y `20px` en `Subheader`).
- **Mezcla de 3 familias tipográficas:**
  - `01 Foundations` y algunas capas de `00 Source Website` mezclan **`Montserrat`** (principal), **`Inter`** (en `H3 32px ExtraBold` y algunos textos de `CorePlatform`) y **`Roboto`** (en `H4`, `Caption` y botones antiguos).
- **Criterio aplicado en código:**
  - `body` base en `Montserrat 400 · 16px / 1.5`.
  - `.h1` en `Montserrat 700 · 40px / 1.2` + `.h1-extrabold` (`800`) para banners CTA.
  - `H4` y `Caption` alineados a `Montserrat` (se mantiene `Inter` en `.h3` y las tres fuentes cargadas en Google Fonts hasta decisión final).
- **Punto a validar con diseño:** ¿Conviene simplificar el sitio a **solo `Montserrat`** (mejor rendimiento web y coherencia visual) o mantener `Inter` en `H3` y `Roboto` en utilidades?

---

## 5. Breakpoints y anchos máximos de contenido

| Dispositivo | `07 Developer Handoff` (`364:1960`) | Pantallas reales `HOME` (`765:5471`) | Diferencia clave |
|---|---|---|---|
| **Mobile** | `390px`, padding `20px` | `390px`, padding **`24px`** (ancho útil **`342px`**) | +4px por lado en diseño real |
| **Tablet** | **`1024px`**, margin `48px` / padding `32px` | **`768px`**, padding **`32px`** (ancho útil **`704px`**) | El frame real de Tablet es `768px`, no `1024px` |
| **Desktop** | **`1440px`**, `max-width: 1280px`, padding **`60px`** | Frame **`1280px`**, secciones con padding **`48px`** (ancho útil **`1184px`**); Hero con `80px` (`1120px`); Footer con `60px` (`1160px`) | En `00 Source Website` no hay frames de `1440px`; el ancho base desktop es `1280px` con `48px` de padding en secciones y `60px` en footer |

- **Criterio aplicado en código:**
  - `.tech5-container`: `max-width: 1280px`, `padding-inline: 24px` (mobile) → `32px` (`>= 768px`) → `48px` (`>= 1280px`, `1184px` útiles).
  - `.tech5-container-footer`: `max-width: 1280px`, `padding-inline: 60px` en desktop (`1160px` útiles, coincidiendo con el divisor del Footer `765:5484`).

---

## 6. Colores primarios y duplicidad de componentes en Figma

- **Color primario de marca (`#1B3A6A` vs `#003148`):**
  - En `01 Foundations` y `02 Variables`, `--color-primary` es `#1B3A6A` y `#003148` figura como `--color-secondary-dark`.
  - Sin embargo, en `00 Source Website` (enlaces del header/footer, botones `Button 3:70`, textos de política de privacidad y el gradiente del CTA), el color asignado a la variable `var(--primary, #003148)` es **`#003148`**.
- **Componentes duplicados en Figma:**
  - Coexisten dos librerías dentro del mismo archivo: `0:1 Graphic Design System` (la que realmente instancia `00 Source Website`) y `03 Components` (una librería más reciente pero con placeholders y tokens ligeramente distintos, como el `Footer 363:11290` de 3 columnas frente al `Footer 765:5484` de 1 fila horizontal + bloque legal centrado).
  - También hay erratas menores en textos de ejemplo de Figma (`"Uses Cases"` en Header, `"© 2026 Company."` en `03 Components / Footer`).

---

## Checklist de decisiones para comentar con el gestor del proyecto

1. **Tipografía única:** ¿Unificamos toda la web en **`Montserrat`** (eliminando `Roboto` e `Inter`) para máxima coherencia y menor peso de fuentes?
2. **Cabecera en páginas interiores:** ¿La cabecera será siempre oscura/transparente con botones outline blancos, o se necesitará también una variante clara sobre fondo blanco?
3. **Color primario corporativo en UI:** ¿Confirmamos `#003148` como azul marino principal de textos/enlaces/botones secundarios y `#FF6A13` como naranja principal de CTA?
4. **Ancho máximo en pantallas grandes (`> 1440px`):** ¿Mantenemos `max-width: 1280px` centrado (con fondos/heroes a ancho completo `100%`) como límite del contenido en todo el sitio?
5. **Footer definitivo:** ¿Confirmamos el diseño horizontal de `00 Source Website` (`765:5484` + `FooterMobile 765:5690`, ya implementado) frente al de 3 columnas de `03 Components` (`363:11290`)?
