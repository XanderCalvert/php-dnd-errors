<?php

namespace Calvert\DndErrors\Tests\Archetype;

use Calvert\DndErrors\Archetype\Fighter;
use Calvert\DndErrors\ErrorContext;
use PHPUnit\Framework\TestCase;

final class FighterTest extends TestCase
{
    private Fighter $fighter;

    protected function setUp(): void
    {
        $this->fighter = new Fighter();
    }

    public function testGetSlugReturnsFighter(): void
    {
        $this->assertSame('fighter', $this->fighter->getSlug());
    }

    public function testRenderContainsMessage(): void
    {
        $context = new ErrorContext(
            type: 'Error',
            message: 'Test error message',
            file: '/path/to/file.php',
            line: 42
        );

        $output = $this->fighter->render($context);

        $this->assertStringContainsString('Test error message', $output);
        $this->assertStringContainsString('/path/to/file.php:42', $output);
    }

    public function testRenderContainsFighterEmoji(): void
    {
        $context = new ErrorContext(
            type: 'Error',
            message: 'Test error',
        );

        $output = $this->fighter->render($context);

        // Should contain fighter emoji (⚔️, 🛡️, 🪖, 🗡️ or 📯)
        $this->assertTrue(
            str_contains($output, '⚔️')
                || str_contains($output, '🛡️')
                || str_contains($output, '🪖')
                || str_contains($output, '🗡️')
                || str_contains($output, '📯'),
            'Output should contain fighter emoji'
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

        $output = $this->fighter->render($context);

        $this->assertStringContainsString('test.php:10', $output);
    }

    public function testRenderShowsUnknownLocationWhenFileOrLineMissing(): void
    {
        $context = new ErrorContext(
            type: 'Error',
            message: 'Test error',
        );

        $output = $this->fighter->render($context);

        $this->assertStringContainsString('Unknown location', $output);
    }

    public function testRenderForFatalError(): void
    {
        $context = new ErrorContext(
            type: 'fatal',
            message: 'Fatal error occurred',
        );

        $output = $this->fighter->render($context);

        // Fatal errors should have special headers
        $this->assertStringContainsString('Fatal error occurred', $output);
    }
}
