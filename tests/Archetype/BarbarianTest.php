<?php

namespace Calvert\DndErrors\Tests\Archetype;

use Calvert\DndErrors\Archetype\Barbarian;
use Calvert\DndErrors\ErrorContext;
use PHPUnit\Framework\TestCase;

final class BarbarianTest extends TestCase
{
    private Barbarian $barbarian;

    protected function setUp(): void
    {
        $this->barbarian = new Barbarian();
    }

    public function testGetSlugReturnsBarbarian(): void
    {
        $this->assertSame('barbarian', $this->barbarian->getSlug());
    }

    public function testRenderContainsMessage(): void
    {
        $context = new ErrorContext(
            type: 'Error',
            message: 'Test error message',
            file: '/path/to/file.php',
            line: 42
        );

        $output = $this->barbarian->render($context);

        $this->assertStringContainsString('Test error message', $output);
        $this->assertStringContainsString('/path/to/file.php:42', $output);
    }

    public function testRenderContainsBarbarianEmoji(): void
    {
        $context = new ErrorContext(
            type: 'Error',
            message: 'Test error',
        );

        $output = $this->barbarian->render($context);

        // Should contain barbarian emoji (🪓, 💢, 🛡️, 🔥 or 📯)
        $this->assertTrue(
            str_contains($output, '🪓')
                || str_contains($output, '💢')
                || str_contains($output, '🛡️')
                || str_contains($output, '🔥')
                || str_contains($output, '📯'),
            'Output should contain barbarian emoji'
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

        $output = $this->barbarian->render($context);

        $this->assertStringContainsString('test.php:10', $output);
    }

    public function testRenderShowsUnknownLocationWhenFileOrLineMissing(): void
    {
        $context = new ErrorContext(
            type: 'Error',
            message: 'Test error',
        );

        $output = $this->barbarian->render($context);

        $this->assertStringContainsString('Unknown location', $output);
    }

    public function testRenderForFatalError(): void
    {
        $context = new ErrorContext(
            type: 'fatal',
            message: 'Fatal error occurred',
        );

        $output = $this->barbarian->render($context);

        // Fatal errors should have special headers
        $this->assertStringContainsString('Fatal error occurred', $output);
    }
}
