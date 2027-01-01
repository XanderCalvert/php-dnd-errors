<?php

namespace Calvert\DndErrors;

use Calvert\DndErrors\Archetype\ArchetypeInterface;
use Calvert\DndErrors\Archetype\Paladin;
use Calvert\DndErrors\Archetype\Wizard;
use Calvert\DndErrors\Archetype\Ranger;
use Calvert\DndErrors\Archetype\Bard;
use Calvert\DndErrors\Archetype\Rogue;
use Calvert\DndErrors\Archetype\Cleric;
use ErrorException;
use InvalidArgumentException;
use RuntimeException;
use Throwable;

final class DndErrors
{
    private static bool $booted = false;

    /** @var array<string, ArchetypeInterface> */
    private static array $customArchetypes = array();

    private static string $format = 'text';

    /**
     * Register a custom archetype. Must be called before boot().
     */
    public static function registerArchetype(ArchetypeInterface $archetype): void
    {
        if (self::$booted) {
            throw new RuntimeException('registerArchetype() must be called before boot().');
        }

        $slug = $archetype->getSlug();
        if ($slug === '' || $slug === 'random') {
            throw new InvalidArgumentException('Invalid archetype slug "' . $slug . '".');
        }

        self::$customArchetypes[$slug] = $archetype;
    }

    /**
     * @param array $options {
     *     @type string $archetype 'paladin'|'ranger'|'wizard'|'bard'|'rogue'|'cleric'|'random'
     *     @type bool   $exit Whether to exit after rendering uncaught errors. Default true.
     *     @type string $format 'text'|'html'|'auto'. Default text. auto uses html when not CLI.
     * }
     */
    public static function boot(array $options = array()): void
    {
        if (self::$booted) {
            return;
        }

        $archetypeSlug = isset($options['archetype']) ? (string) $options['archetype'] : 'random';
        $shouldExit  = array_key_exists('exit', $options) ? (bool) $options['exit'] : true;
        $format = isset($options['format']) ? (string) $options['format'] : 'text';

        if (!in_array($format, array('text', 'html', 'auto'), true)) {
            throw new InvalidArgumentException(
                'Unknown format "' . $format . '". Valid formats: text, html, auto.'
            );
        }

        $archetype = self::resolveArchetype($archetypeSlug);

        self::$format = $format;
        self::$booted = true;

        set_exception_handler(function (Throwable $throwable) use ($archetype, $shouldExit): void {
            $context = self::contextFromThrowable($throwable);
            self::emit($archetype->render($context));

            if ($shouldExit) {
                exit(1);
            }
        });

        set_error_handler(function (
            int $severity,
            string $message,
            string $file,
            int $line
        ) use (
            $archetype,
            $shouldExit
): bool {
            // Respect @-suppression.
            if ((error_reporting() & $severity) === 0) {
                return false;
            }

            // Leave notices and deprecations to PHP.
            $passthrough = array(
                E_NOTICE,
                E_USER_NOTICE,
                E_DEPRECATED,
                E_USER_DEPRECATED,
            );
            if (defined('E_STRICT')) {
                $passthrough[] = E_STRICT;
            }
            if (in_array($severity, $passthrough, true)) {
                return false;
            }

            $exception = new ErrorException($message, 0, $severity, $file, $line);
            $context = self::contextFromThrowable($exception);
            self::emit($archetype->render($context));

            if ($shouldExit) {
                exit(1);
            }

            // We handled it.
            return true;
        });

        register_shutdown_function(function () use ($archetype, $shouldExit): void {
            $last = error_get_last();
            if (!is_array($last)) {
                return;
            }

            // Fatal-ish types.
            $fatalTypes = array(
                E_ERROR,
                E_PARSE,
                E_CORE_ERROR,
                E_COMPILE_ERROR,
                E_USER_ERROR,
            );

            if (!in_array((int) $last['type'], $fatalTypes, true)) {
                return;
            }

            $context = new ErrorContext(
                type: 'fatal',
                message: (string) $last['message'],
                file: isset($last['file']) ? (string) $last['file'] : null,
                line: isset($last['line']) ? (int) $last['line'] : null,
                trace: array(),
                phpVersion: PHP_VERSION
            );

            self::emit($archetype->render($context));

            if ($shouldExit) {
                // If we're here, PHP is already shutting down; exit is fine.
                exit(1);
            }
        });
    }

    private static function resolveArchetype(string $slug): ArchetypeInterface
    {
        $available = array(
            'paladin' => new Paladin(),
            'wizard' => new Wizard(),
            'ranger' => new Ranger(),
            'bard' => new Bard(),
            'rogue' => new Rogue(),
            'cleric' => new Cleric(),
        );

        foreach (self::$customArchetypes as $customSlug => $customArchetype) {
            $available[$customSlug] = $customArchetype;
        }

        if ($slug === 'random') {
            $keys = array_keys($available);
            $chosen = $keys[random_int(0, count($keys) - 1)];

            return $available[$chosen];
        }

        if (isset($available[$slug])) {
            return $available[$slug];
        }

        $valid = array_keys($available);
        $valid[] = 'random';

        throw new InvalidArgumentException(
            'Unknown archetype "' . $slug . '". Valid slugs: ' . implode(', ', $valid) . '.'
        );
    }

    private static function contextFromThrowable(Throwable $throwable): ErrorContext
    {
        return new ErrorContext(
            type: $throwable::class,
            message: $throwable->getMessage(),
            file: $throwable->getFile(),
            line: $throwable->getLine(),
            trace: $throwable->getTrace(),
            phpVersion: PHP_VERSION
        );
    }

    private static function emit(string $output): void
    {
        $useHtml = self::$format === 'html'
            || (self::$format === 'auto' && PHP_SAPI !== 'cli');

        if (PHP_SAPI !== 'cli' && !headers_sent()) {
            http_response_code(500);
            $contentType = $useHtml ? 'text/html' : 'text/plain';
            header('Content-Type: ' . $contentType . '; charset=utf-8', true);
        }

        echo $useHtml ? self::toHtml($output) : $output;
    }

    private static function toHtml(string $output): string
    {
        $escaped = htmlspecialchars($output, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

        return '<!DOCTYPE html><html lang="en"><head><meta charset="utf-8">'
            . '<title>Error</title><style>body{font-family:sans-serif;background:#1b1b1b;'
            . 'color:#eee;margin:2rem}pre{white-space:pre-wrap}</style></head>'
            . '<body><pre>' . $escaped . '</pre></body></html>' . "\n";
    }
}
