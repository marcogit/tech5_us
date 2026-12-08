# TECH5 USA — Asset Inventory & Organization

Centralized asset pipeline inside `wp-content/themes/tech5/assets/` using semantic `kebab-case` filenames and PHP helpers (`tech5_icon()` and `tech5_graphic_url()`).

---

## Quick Usage in PHP Templates

```php
// Phase A — Inline SVG icon (UI Lucide icons inherit Tailwind text-* colors via currentColor)
echo tech5_icon( 'ui/shield-check', 'w-6 h-6 text-accent' );
echo tech5_icon( 'domain/officer', 'w-10 h-10' );
echo tech5_icon( 'social/linkedin', 'w-10 h-10' );

// Phase B — Vector illustration URL
$url = tech5_graphic_url( 'hero/biometric-ecosystem' );
```

---

## Phase A — Completed (60 Core Brand & Icon Assets)

- **Brand Logos (`assets/images/brand/` — 2 PNGs):** `logo-tech5-usa-color.png`, `logo-tech5-usa-white.png`.
- **Social Icons (`assets/icons/social/` — 5 SVGs):** `bell`, `youtube`, `linkedin`, `x`, `facebook`.
- **UI Icons — Lucide (`assets/icons/ui/` — 42 SVGs):** `book-alert`, `book-open`, `book-open-check`, `brick-wall-shield`, `building-complex`, `check`, `chevron-down`, `circle-alert`, `dollar-sign`, `eye`, `file-check`, `file-check-corner`, `file-pen-line`, `file-search-corner`, `file-up`, `file-user`, `fingerprint-pattern`, `folder-bookmark`, `folder-input`, `folder-open-dot`, `folder-search`, `gauge`, `globe`, `globe-plus`, `heart-handshake`, `id-card-lanyard`, `lightbulb`, `map-pin`, `network`, `printer-check`, `search`, `shield-alert`, `shield-check`, `shield-user`, `square-mouse-pointer`, `square-user`, `triangle-alert`, `trophy`, `user`, `user-group`, `user-search`, `waypoints`.
- **Domain Icons — Law Enforcement (`assets/icons/domain/` — 11 SVGs, `40×40`):** `officer`, `police-vehicle`, `investigation`, `evidence`, `case-file`, `database`, `search`, `ai`, `matching`, `camera`, `civil-identity`.

---

## Phase B — Completed (33 Reusable Vector Graphics)

Exported from Figma `0:1 Graphic Design System` into `wp-content/themes/tech5/assets/graphics/`:

- **Biometrics (`assets/graphics/biometrics/` — 12 SVGs):** `fingerprint`, `face-mesh`, `iris`, `voice-wave`, `palm`, `dna`, `camera-capture`, `face-bounding-box`, `document-scan`, `database`, `identity-card`, `fingerprint-card`.
- **Hero Graphics (`assets/graphics/hero/` — 6 SVGs):** `ai-core-workflow`, `network-visualization`, `data-flow-ai`, `biometric-ecosystem`, `radar-visualization`, `circular-workflow`.
- **Backgrounds (`assets/graphics/backgrounds/` — 6 SVGs):** `dot-grid`, `blueprint-grid`, `network-nodes`, `particle-field`, `gradient-mesh`, `data-flow`.
- **Infographics (`assets/graphics/infographics/` — 9 SVGs):** `database-scale`, `ai-performance`, `identification-accuracy`, `matching-speed`, `workflow-efficiency`, `platform-architecture`, `operational-metrics`, `case-resolution`, `investigation-pipeline`.

---

## Phase C — Page-Specific High-Resolution Visuals

- **HOME (`assets/images/pages/home/` — 9 `@2x` PNGs):** `hero-bg.png`, `workflow-orbit.png`, `t5-capture.png`, `t5-investigate.png`, `law-enforcement.png`, `applicant-background-check.png`, `biometric-algorithms.png`, `real-world-applications.png`, `built-for-scale.png`.
