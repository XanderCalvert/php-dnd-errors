# Changelog

## [Unreleased]

### Changed

- Notice-level errors (`E_NOTICE`, `E_USER_NOTICE`, `E_DEPRECATED`, `E_USER_DEPRECATED`, and `E_STRICT` when defined) are left to PHP instead of being rendered as themed errors.
- HTTP error responses now send status 500 and only set headers when they have not already been sent.

### Breaking

- An unknown `archetype` slug now throws `InvalidArgumentException` listing valid slugs instead of falling back to Wizard.
