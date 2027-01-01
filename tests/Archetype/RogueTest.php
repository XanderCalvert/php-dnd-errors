<?php

namespace Calvert\DndErrors\Tests\Archetype;

use Calvert\DndErrors\Archetype\Rogue;
use Calvert\DndErrors\ErrorContext;
use PHPUnit\Framework\TestCase;

final class RogueTest extends TestCase
{
    private Rogue $rogue;

    protected function setUp(): void
    {
        $this->rogue = new Rogue();
    }

    public function testGetSlugReturnsRogue(): void
    {
        $this->assertSame('rogue', $this->rogue->getSlug());
    }

    public function testRenderContainsMessage(): void
    {
        $context = new ErrorContext(
            type: 'Error',
            message: 'Test error message',
            file: '/path/to/file.php',
            line: 42
        );

        $output = $this->rogue->render($context);

        $this->assertStringContainsString('Test error message', $output);
        $this->assertStringContainsString('/path/to/file.php:42', $output);
    }

    public function testRenderContainsRogueEmoji(): void
    {
        $context = new ErrorContext(
            type: 'Error',
            message: 'Test error',
        );

        $output = $this->rogue->render($context);

        // Should contain rogue emoji (🗡️, 🗝️, 🥷, 🪙 or 🎭)
        $this->assertTrue(
            str_contains($output, '🗡️')
                || str_contains($output, '🗝️')
                || str_contains($output, '🥷')
                || str_contains($output, '🪙')
                || str_contains($output, '🎭'),
            'Output should contain rogue emoji'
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

        $output = $this->rogue->render($context);

        $this->assertStringContainsString('test.php:10', $output);
    }

    public function testRenderShowsUnknownLocationWhenFileOrLineMissing(): void
    {
        $context = new ErrorContext(
            type: 'Error',
            message: 'Test error',
        );

        $output = $this->rogue->render($context);

        $this->assertStringContainsString('Unknown location', $output);
    }

    public function testRenderForFatalError(): void
    {
        $context = new ErrorContext(
            type: 'fatal',
            message: 'Fatal error occurred',
        );

        $output = $this->rogue->render($context);

        // Fatal errors should have special headers
        $this->assertStringContainsString('Fatal error occurred', $output);
    }
}
