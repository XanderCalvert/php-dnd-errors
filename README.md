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
    'archetype' => 'wizard', // any built-in slug below, a registered slug, or 'random'
    'exit' => true, // default: true
    'format' => 'text', // 'text', 'html', or 'auto'
]);
```

## Options

- `archetype`: any built-in slug listed below, a slug added with `registerArchetype()`, or `'random'` (default: `'random'`). An unknown slug throws `InvalidArgumentException` listing the valid slugs.
- `exit`: `true` or `false` - Whether to exit after rendering uncaught errors (default: `true`)
- `format`: `'text'` (default), `'html'`, or `'auto'`. HTML output is a small self-contained page with message content escaped. `'auto'` uses HTML when not running in CLI, and text in CLI.

## Built-in archetypes

- `barbarian`
- `bard`
- `cleric`
- `druid`
- `fighter`
- `monk`
- `paladin`
- `ranger`
- `rogue`
- `sorcerer`
- `warlock`
- `wizard`

## Adding an archetype

Add `src/Archetype/Name.php`, `tests/Archetype/NameTest.php`, and one line to the built-in archetypes list. Nothing else is required.

## Custom archetypes

Implement `ArchetypeInterface` and register the class **before** `boot()`. The slug can then be passed as `archetype`, and it is included when `archetype` is `'random'`.

```php
<?php

use Calvert\DndErrors\Archetype\ArchetypeInterface;
use Calvert\DndErrors\DndErrors;
use Calvert\DndErrors\ErrorContext;

final class Artificer implements ArchetypeInterface
{
    public function getSlug(): string
    {
        return 'artificer';
    }

    public function render(ErrorContext $context): string
    {
        return 'The artificer inspects the device: ' . $context->message . "\n";
    }
}

DndErrors::registerArchetype(new Artificer());
DndErrors::boot(['archetype' => 'artificer']);
```

## Features

- Captures uncaught exceptions
- Converts PHP errors to exceptions
- Handles fatal errors
- Leaves notices and deprecations to PHP
- Themed error messages with D&D archetype personality
- Context-aware flavor text based on error types
- Optional HTML output
- Custom archetypes via `registerArchetype()`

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
