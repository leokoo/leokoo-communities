# Changelog

All notable changes to **Leokoo Communities** will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [0.1.0-alpha] - 2026-05-21

### Added
- **Initial plugin scaffold:** Plugin header, PSR-4 autoloader for `LK\Communities\` namespace, bootstrap singleton.
- **Top-level admin menu** "Communities" with placeholder page (icon: `dashicons-groups`, position 58).
- **`Settings` action link** on the Plugins admin row.
- **LKST detection** via `class_exists( '\LK\SiteToolkit\Core\Plugin' )` for future brand-colour integration (no menu coupling).
- **Module interface** (`LK\Communities\Core\ModuleInterface`) mirroring LKST's pattern, ready for module registration in later releases.
- **Convention files:** LICENSE (GPL-2.0), README.md, CHANGELOG.md, uninstall.php skeleton.
- **Double-load guard:** Plugin refuses to re-bootstrap if a second copy is loaded from a differently-named folder (e.g. `-main` archive alongside a clean install).

### Architecture
- Minimum PHP 8.0, minimum WordPress 6.0.
- Constants: `LKC_VERSION`, `LKC_FILE`, `LKC_DIR`, `LKC_URL`.
- License: GPL-2.0-or-later.

### Notes
- This is an alpha scaffold. CPTs, shortcodes, and the configurable settings UI are not yet built — those land in upcoming releases.