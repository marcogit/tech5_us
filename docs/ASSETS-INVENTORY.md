# Tech5 US — Inventario y Gestión de Assets

Estructura centralizada en `wp-content/themes/tech5/assets/` con nombres semánticos en `kebab-case` y helper PHP `tech5_icon()` para incrustar SVGs inline con soporte de clases Tailwind.

---

## Uso rápido en plantillas PHP

```php
// Icono UI (Lucide — usa stroke="currentColor", hereda color Tailwind)
echo tech5_icon( 'ui/shield-check', 'w-6 h-6 text-accent' );

// Icono custom de dominio (Law Enforcement / TECH5, 40×40)
echo tech5_icon( 'domain/officer', 'w-10 h-10' );

// Icono social
echo tech5_icon( 'social/linkedin', 'w-10 h-10' );
```

---

## Fase A — Completada ✅

### 1. Brand (`assets/images/brand/`)
- `logo-tech5-usa-color.png` — Logo principal color (fondos claros / footer)
- `logo-tech5-usa-white.png` — Logo blanco (headers/heroes oscuros)

### 2. Iconos Sociales (`assets/icons/social/`)
- `bell.svg`, `youtube.svg`, `linkedin.svg`, `x.svg`, `facebook.svg`

### 3. Iconos UI Lucide (`assets/icons/ui/` — 42 SVGs)
Extraídos según todos los `lucide/*` presentes en `00 Source Website`:
- `book-alert`, `book-open`, `book-open-check`, `brick-wall-shield`, `building-complex`, `check`, `chevron-down`, `circle-alert`, `dollar-sign`, `eye`, `file-check`, `file-check-corner`, `file-pen-line`, `file-search-corner`, `file-up`, `file-user`, `fingerprint-pattern`, `folder-bookmark`, `folder-input`, `folder-open-dot`, `folder-search`, `gauge`, `globe`, `globe-plus`, `heart-handshake`, `id-card-lanyard`, `lightbulb`, `map-pin`, `network`, `printer-check`, `search`, `shield-alert`, `shield-check`, `shield-user`, `square-mouse-pointer`, `square-user`, `triangle-alert`, `trophy`, `user`, `user-group`, `user-search`, `waypoints`.

### 4. Iconos Custom de Dominio (`assets/icons/domain/` — 11 SVGs 40×40)
Exportados desde `0:1 Graphic Design System` → `11 — Icons / Law Enforcement Icons` (`344:4509`):
- `officer`, `police-vehicle`, `investigation`, `evidence`, `case-file`, `database`, `search`, `ai`, `matching`, `camera`, `civil-identity`.

---

## Fase B — Pendiente (recordar al empezar a construir contenido y secciones) ⏳

> **Acuerdo:** Cuando empecemos a construir bloques y secciones de contenido (por ejemplo `HOME`), revisar y descargar en `assets/graphics/` los recursos reutilizables de `0:1 Graphic Design System` que se necesiten:

- **`assets/graphics/biometrics/`** (`04 — Biometrics`, 12 símbolos):
  `fingerprint`, `face-mesh`, `iris`, `voice-wave`, `palm`, `dna`, `camera-capture`, `face-bounding-box`, `document-scan`, `database`, `identity-card`, `fingerprint-card`.
- **`assets/graphics/hero/`** (`12 — Hero Graphics`, 6 símbolos):
  `ai-core-workflow`, `network-visualization`, `data-flow-ai`, `biometric-ecosystem`, `radar-visualization`, `circular-workflow`.
- **`assets/graphics/backgrounds/`** (`09 — Backgrounds`, 5 símbolos):
  `dot-grid`, `blueprint-grid`, `particle-field`, `gradient-mesh`, `data-flow`.
- **`assets/graphics/infographics/`** (`13 — Infographics`, 9 símbolos):
  `database-scale`, `ai-performance`, `identification-accuracy`, `matching-speed`, `workflow-efficiency`, `platform-architecture`, `operational-metrics`, `case-resolution`, `investigation-pipeline`.

---

## Fase C — Bajo demanda por página ⏳

- **`assets/images/certifications/`**: Badges de certificación (`NIST Top-Tier`, ISO, FBI).
- **`assets/images/pages/<pagina>/`**: Fotografías, mapas (`north-america-map`, `global-biometrics-map`) e ilustraciones específicas de cada vista conforme se maqueten (`home/`, `le-solutions/`, `le-capture/`, etc.).
