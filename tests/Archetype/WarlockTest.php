<?php

namespace Calvert\DndErrors\Tests\Archetype;

use Calvert\DndErrors\Archetype\Warlock;
use Calvert\DndErrors\ErrorContext;
use PHPUnit\Framework\TestCase;

final class WarlockTest extends TestCase
{
    private Warlock $warlock;

    protected function setUp(): void
    {
        $this->warlock = new Warlock();
    }

    public function testGetSlugReturnsWarlock(): void
    {
        $this->assertSame('warlock', $this->warlock->getSlug());
    }

    public function testRenderContainsMessage(): void
    {
        $context = new ErrorContext(
            type: 'Error',
            message: 'Test error message',
            file: '/path/to/file.php',
            line: 42
        );

        $output = $this->warlock->render($context);

        $this->assertStringContainsString('Test error message', $output);
        $this->assertStringContainsString('/path/to/file.php:42', $output);
    }

    public function testRenderContainsWarlockEmoji(): void
    {
        $context = new ErrorContext(
            type: 'Error',
            message: 'Test error',
        );

        $output = $this->warlock->render($context);

        // Should contain warlock emoji (🕯️, 👁️, 📜, 🖤 or 🧿)
        $this->assertTrue(
            str_contains($output, '🕯️')
                || str_contains($output, '👁️')
                || str_contains($output, '📜')
                || str_contains($output, '🖤')
                || str_contains($output, '🧿'),
            'Output should contain warlock emoji'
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

        $output = $this->warlock->render($context);

        $this->assertStringContainsString('test.php:10', $output);
    }

    public function testRenderShowsUnknownLocationWhenFileOrLineMissing(): void
    {
        $context = new ErrorContext(
            type: 'Error',
            message: 'Test error',
        );

        $output = $this->warlock->render($context);

        $this->assertStringContainsString('Unknown location', $output);
    }

    public function testRenderForFatalError(): void
    {
        $context = new ErrorContext(
            type: 'fatal',
            message: 'Fatal error occurred',
        );

        $output = $this->warlock->render($context);

        // Fatal errors should have special headers
        $this->assertStringContainsString('Fatal error occurred', $output);
    }
}
