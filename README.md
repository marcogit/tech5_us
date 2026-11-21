# Tech5 US — WordPress + Tailwind CSS

Proyecto web WordPress para **Tech5 US**, construido de menos a más con un tema propio basado en **Tailwind CSS v4** y tokens sincronizados directamente con Figma (`Tech5-Website2026`).

## Estado actual (Fase 1: Fundamentos)

- Repositorio Git sincronizado con `https://github.com/marcogit/tech5_us.git`.
- Instalación base de WordPress versionada en el repositorio.
- Tema personalizado en `wp-content/themes/tech5/` con Tailwind CSS v4.
- Plantilla base (`index.php`) que documenta en vivo el sistema de diseño de Figma: colores, escala tipográfica, botones (variantes y estados), espaciados, radios, sombras y grid.
- Documentación completa de tokens en [docs/FIGMA-DESIGN-SYSTEM.md](docs/FIGMA-DESIGN-SYSTEM.md).
- Auditoría de inconsistencias detectadas en Figma (para revisión con gestión de proyecto/diseño) en [docs/FIGMA-AUDIT-INCONSISTENCIES.md](docs/FIGMA-AUDIT-INCONSISTENCIES.md).
- Inventario y plan de assets en [docs/ASSETS-INVENTORY.md](docs/ASSETS-INVENTORY.md).

## Desarrollo local

### Opción 1: WordPress Playground CLI (sin base de datos externa)
```bash
npm run playground
```
Levanta WordPress localmente y activa automáticamente el tema `tech5` usando `blueprint.json`.

### Opción 2: Docker Compose (WordPress + MariaDB)
```bash
docker compose up -d
```
Disponible en `http://localhost:8080`.

### Compilar estilos de Tailwind CSS
```bash
# Instalar dependencias del tema (primera vez)
npm run theme:install

# Modo desarrollo (watch)
npm run theme:dev

# Compilación optimizada para producción
npm run theme:build
```
