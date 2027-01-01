# Changelog

## [1.0.0] - 2027-01-01

### Added

- Core 5e archetypes: Barbarian, Bard, Cleric, Druid, Fighter, Monk, Rogue, Sorcerer, and Warlock.
- `boot()` option `format`: `text` (default), `html` (escaped self-contained page), or `auto` (HTML when not CLI, text in CLI).
- `DndErrors::registerArchetype()` for custom archetypes. Call it before `boot()`. Registered slugs work as the `archetype` option and are included in `random`.
- Built-in archetypes are discovered from `src/Archetype/*.php`, so adding a class no longer requires editing `DndErrors`.
- PHPUnit tests.
- GitHub Actions CI matrix for PHP 8.1–8.6.
- Automated GitHub releases when a `vX.Y.Z` tag is pushed, with an optional Packagist update.

### Changed

- Notice-level errors (`E_NOTICE`, `E_USER_NOTICE`, `E_DEPRECATED`, `E_USER_DEPRECATED`, and `E_STRICT` when defined) are left to PHP instead of being rendered as themed errors.
- HTTP error responses now send status 500 and only set headers when they have not already been sent.

### Breaking

- An unknown `archetype` slug now throws `InvalidArgumentException` listing valid slugs instead of falling back to Wizard.
