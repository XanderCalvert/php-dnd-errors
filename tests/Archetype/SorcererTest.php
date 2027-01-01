<?php

namespace Calvert\DndErrors\Tests\Archetype;

use Calvert\DndErrors\Archetype\Sorcerer;
use Calvert\DndErrors\ErrorContext;
use PHPUnit\Framework\TestCase;

final class SorcererTest extends TestCase
{
    private Sorcerer $sorcerer;

    protected function setUp(): void
    {
        $this->sorcerer = new Sorcerer();
    }

    public function testGetSlugReturnsSorcerer(): void
    {
        $this->assertSame('sorcerer', $this->sorcerer->getSlug());
    }

    public function testRenderContainsMessage(): void
    {
        $context = new ErrorContext(
            type: 'Error',
            message: 'Test error message',
            file: '/path/to/file.php',
            line: 42
        );

        $output = $this->sorcerer->render($context);

        $this->assertStringContainsString('Test error message', $output);
        $this->assertStringContainsString('/path/to/file.php:42', $output);
    }

    public function testRenderContainsSorcererEmoji(): void
    {
        $context = new ErrorContext(
            type: 'Error',
            message: 'Test error',
        );

        $output = $this->sorcerer->render($context);

        // Should contain sorcerer emoji (✨, 🔮, ⚡, 🌟 or 💫)
        $this->assertTrue(
            str_contains($output, '✨')
                || str_contains($output, '🔮')
                || str_contains($output, '⚡')
                || str_contains($output, '🌟')
                || str_contains($output, '💫'),
            'Output should contain sorcerer emoji'
        );
    }

    public function testRenderIncludesLocationWhenProvided(): void
    {
        $context = new ErrorContext(
            type: 'Error',
            message: 'Test error',
            file: 'test.php',
            line: 10
        );

        $output = $this->sorcerer->render($context);

        $this->assertStringContainsString('test.php:10', $output);
    }

    public function testRenderShowsUnknownLocationWhenFileOrLineMissing(): void
    {
        $context = new ErrorContext(
            type: 'Error',
            message: 'Test error',
        );

        $output = $this->sorcerer->render($context);

        $this->assertStringContainsString('Unknown location', $output);
    }

    public function testRenderForFatalError(): void
    {
        $context = new ErrorContext(
            type: 'fatal',
            message: 'Fatal error occurred',
        );

        $output = $this->sorcerer->render($context);

        // Fatal errors should have special headers
        $this->assertStringContainsString('Fatal error occurred', $output);
    }
}
