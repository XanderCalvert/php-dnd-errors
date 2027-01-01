<?php

namespace Calvert\DndErrors\Tests\Archetype;

use Calvert\DndErrors\Archetype\Druid;
use Calvert\DndErrors\ErrorContext;
use PHPUnit\Framework\TestCase;

final class DruidTest extends TestCase
{
    private Druid $druid;

    protected function setUp(): void
    {
        $this->druid = new Druid();
    }

    public function testGetSlugReturnsDruid(): void
    {
        $this->assertSame('druid', $this->druid->getSlug());
    }

    public function testRenderContainsMessage(): void
    {
        $context = new ErrorContext(
            type: 'Error',
            message: 'Test error message',
            file: '/path/to/file.php',
            line: 42
        );

        $output = $this->druid->render($context);

        $this->assertStringContainsString('Test error message', $output);
        $this->assertStringContainsString('/path/to/file.php:42', $output);
    }

    public function testRenderContainsDruidEmoji(): void
    {
        $context = new ErrorContext(
            type: 'Error',
            message: 'Test error',
        );

        $output = $this->druid->render($context);

        // Should contain druid emoji (🌿, 🍃, 🦉, 🍂 or 🌙)
        $this->assertTrue(
            str_contains($output, '🌿')
                || str_contains($output, '🍃')
                || str_contains($output, '🦉')
                || str_contains($output, '🍂')
                || str_contains($output, '🌙'),
            'Output should contain druid emoji'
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

        $output = $this->druid->render($context);

        $this->assertStringContainsString('test.php:10', $output);
    }

    public function testRenderShowsUnknownLocationWhenFileOrLineMissing(): void
    {
        $context = new ErrorContext(
            type: 'Error',
            message: 'Test error',
        );

        $output = $this->druid->render($context);

        $this->assertStringContainsString('Unknown location', $output);
    }

    public function testRenderForFatalError(): void
    {
        $context = new ErrorContext(
            type: 'fatal',
            message: 'Fatal error occurred',
        );

        $output = $this->druid->render($context);

        // Fatal errors should have special headers
        $this->assertStringContainsString('Fatal error occurred', $output);
    }
}
