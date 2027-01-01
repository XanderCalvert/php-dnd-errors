# PHP D&D Errors

Turn PHP errors into D&D encounter messages.

## Installation

```bash
composer require calvert/php-dnd-errors
```

## Usage

Simply boot the error handler in your application:

```php
<?php

require_once __DIR__ . '/vendor/autoload.php';

use Calvert\DndErrors\DndErrors;

DndErrors::boot([
    'archetype' => 'wizard', // 'paladin', 'ranger', 'wizard', 'rogue', 'cleric', 'barbarian', 'druid', 'fighter', 'monk', 'sorcerer', 'warlock', or 'random'
    'exit' => true, // default: true
]);
```

## Options

- `archetype`: `'paladin'`, `'ranger'`, `'wizard'`, `'rogue'`, `'cleric'`, `'barbarian'`, `'druid'`, `'fighter'`, `'monk'`, `'sorcerer'`, `'warlock'`, or `'random'` (default: `'random'`). An unknown slug throws `InvalidArgumentException` listing the valid slugs.
- `exit`: `true` or `false` - Whether to exit after rendering uncaught errors (default: `true`)

## Features

- Captures uncaught exceptions
- Converts PHP errors to exceptions
- Handles fatal errors
- Leaves notices and deprecations to PHP
- Themed error messages with D&D archetype personality
- Context-aware flavor text based on error types

## Example

```php
<?php

require_once __DIR__ . '/vendor/autoload.php';

use Calvert\DndErrors\DndErrors;

DndErrors::boot(['archetype' => 'paladin']);

// Trigger an error
$array = null;
count($array);
```

## TODO

### Additional Classes

We're planning to add more D&D classes as archetypes! If you'd like a specific class added sooner, feel free to open a pull request.

Some ideas for future classes:
- Bard
- ...and more!

## Development

This project uses PHP CodeSniffer with PSR-12 standard for code quality and PHPUnit for testing.

```bash
# Run tests
composer test

# Check code style
composer lint
composer check

# Auto-fix code style issues
composer fix

# Or use vendor binaries directly
vendor/bin/phpunit
vendor/bin/phpcs --standard=PSR12 src/
vendor/bin/phpcbf --standard=PSR12 src/
```

## Releasing

Push a `vX.Y.Z` tag. The release workflow runs the tests, then creates a GitHub release for that tag with generated notes. Packagist picks up the new version through its GitHub hook.

Optionally set the repository secrets `PACKAGIST_USERNAME` and `PACKAGIST_TOKEN` so the same workflow can also trigger a Packagist update through the API.

## License

MIT
