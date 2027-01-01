<?php

namespace Calvert\DndErrors\Tests;

use PHPUnit\Framework\TestCase;

final class DndErrorsTest extends TestCase
{
    public function testBuiltInArchetypeFilesAreResolvableBySlug(): void
    {
        $resolve = new \ReflectionMethod(\Calvert\DndErrors\DndErrors::class, 'resolveArchetype');
        $resolve->setAccessible(true);

        $files = glob(dirname(__DIR__) . '/src/Archetype/*.php');
        $this->assertNotFalse($files);

        $found = 0;
        foreach ($files as $file) {
            $name = basename($file, '.php');
            if ($name === 'ArchetypeInterface') {
                continue;
            }

            $class = 'Calvert\\DndErrors\\Archetype\\' . $name;
            $this->assertTrue(is_a($class, \Calvert\DndErrors\Archetype\ArchetypeInterface::class, true), $class);
            $slug = (new $class())->getSlug();
            $resolved = $resolve->invoke(null, $slug);
            $this->assertSame($slug, $resolved->getSlug());
            $found++;
        }

        $this->assertGreaterThan(0, $found);
    }

    public function testUnknownArchetypeSlugThrows(): void
    {
        $result = $this->runPhp(<<<'PHP'
try {
    \Calvert\DndErrors\DndErrors::boot(array('archetype' => 'not-a-class'));
    fwrite(STDERR, "expected exception\n");
    exit(2);
} catch (\InvalidArgumentException $e) {
    echo $e->getMessage();
}
PHP);

        $this->assertSame(0, $result['code'], $result['output']);
        $this->assertStringContainsString('not-a-class', $result['output']);
        $this->assertStringContainsString('wizard', $result['output']);
        $this->assertStringContainsString('random', $result['output']);
    }

    public function testKnownArchetypeSlugBoots(): void
    {
        $result = $this->runPhp(<<<'PHP'
\Calvert\DndErrors\DndErrors::boot(array('archetype' => 'wizard', 'exit' => false));
echo "booted\n";
PHP);

        $this->assertSame(0, $result['code'], $result['output']);
        $this->assertStringContainsString('booted', $result['output']);
    }

    public function testNoticeLevelErrorsAreLeftToPhp(): void
    {
        $result = $this->runPhp(<<<'PHP'
error_reporting(E_ALL);
\Calvert\DndErrors\DndErrors::boot(array('archetype' => 'wizard', 'exit' => true));
$handler = set_error_handler(static function (): bool {
    return false;
});
restore_error_handler();

$severities = array(E_NOTICE, E_USER_NOTICE, E_DEPRECATED, E_USER_DEPRECATED);
if (defined('E_STRICT')) {
    $severities[] = E_STRICT;
}

foreach ($severities as $severity) {
    $handled = $handler($severity, 'passthrough', __FILE__, __LINE__);
    if ($handled !== false) {
        fwrite(STDERR, "expected false for severity {$severity}\n");
        exit(2);
    }
}

trigger_error('just a notice', E_USER_NOTICE);
trigger_error('just deprecated', E_USER_DEPRECATED);
echo "continued\n";
PHP);

        $this->assertSame(0, $result['code'], $result['output']);
        $this->assertStringContainsString('continued', $result['output']);
        $this->assertStringNotContainsString('🧙', $result['output']);
    }

    public function testWarningsAreRenderedWithoutExitingWhenDisabled(): void
    {
        $result = $this->runPhp(<<<'PHP'
\Calvert\DndErrors\DndErrors::boot(array('archetype' => 'wizard', 'exit' => false));
trigger_error('bad warning', E_USER_WARNING);
echo "continued\n";
PHP);

        $this->assertSame(0, $result['code'], $result['output']);
        $this->assertStringContainsString('bad warning', $result['output']);
        $this->assertStringContainsString('🧙', $result['output']);
        $this->assertStringContainsString('continued', $result['output']);
    }

    public function testUncaughtExceptionIsRendered(): void
    {
        $result = $this->runPhp(<<<'PHP'
\Calvert\DndErrors\DndErrors::boot(array('archetype' => 'wizard', 'exit' => false));
throw new \RuntimeException('spell failed');
PHP);

        $this->assertStringContainsString('spell failed', $result['output']);
        $this->assertStringContainsString('🧙', $result['output']);
        $this->assertStringNotContainsString('<!DOCTYPE html>', $result['output']);
    }

    public function testHtmlFormatEscapesMessageContent(): void
    {
        $result = $this->runPhp(<<<'PHP'
\Calvert\DndErrors\DndErrors::boot(array(
    'archetype' => 'wizard',
    'exit' => false,
    'format' => 'html',
));
throw new \RuntimeException('<script>alert(1)</script>');
PHP);

        $this->assertStringContainsString('<!DOCTYPE html>', $result['output']);
        $this->assertStringContainsString('&lt;script&gt;alert(1)&lt;/script&gt;', $result['output']);
        $this->assertStringNotContainsString('<script>alert(1)</script>', $result['output']);
    }

    public function testAutoFormatUsesTextInCli(): void
    {
        $result = $this->runPhp(<<<'PHP'
\Calvert\DndErrors\DndErrors::boot(array(
    'archetype' => 'wizard',
    'exit' => false,
    'format' => 'auto',
));
throw new \RuntimeException('cli auto');
PHP);

        $this->assertStringContainsString('cli auto', $result['output']);
        $this->assertStringNotContainsString('<!DOCTYPE html>', $result['output']);
    }

    public function testUnknownFormatThrows(): void
    {
        $result = $this->runPhp(<<<'PHP'
try {
    \Calvert\DndErrors\DndErrors::boot(array('format' => 'xml'));
    fwrite(STDERR, "expected exception\n");
    exit(2);
} catch (\InvalidArgumentException $e) {
    echo $e->getMessage();
}
PHP);

        $this->assertSame(0, $result['code'], $result['output']);
        $this->assertStringContainsString('xml', $result['output']);
        $this->assertStringContainsString('html', $result['output']);
    }

    public function testCustomArchetypeCanBeSelectedAndListed(): void
    {
        $result = $this->runPhp(<<<'PHP'
\Calvert\DndErrors\DndErrors::registerArchetype(new class implements \Calvert\DndErrors\Archetype\ArchetypeInterface {
    public function getSlug(): string
    {
        return 'artificer';
    }

    public function render(\Calvert\DndErrors\ErrorContext $context): string
    {
        return 'ARTIFICER: ' . $context->message;
    }
});

try {
    \Calvert\DndErrors\DndErrors::boot(array('archetype' => 'not-a-class'));
} catch (\InvalidArgumentException $e) {
    echo $e->getMessage() . "\n";
}

\Calvert\DndErrors\DndErrors::boot(array('archetype' => 'artificer', 'exit' => false));
throw new \RuntimeException('gear jammed');
PHP);

        $this->assertStringContainsString('artificer', $result['output']);
        $this->assertStringContainsString('ARTIFICER: gear jammed', $result['output']);
    }

    public function testRegisterArchetypeAfterBootThrows(): void
    {
        $result = $this->runPhp(<<<'PHP'
\Calvert\DndErrors\DndErrors::boot(array('archetype' => 'wizard', 'exit' => false));
try {
    \Calvert\DndErrors\DndErrors::registerArchetype(new class implements \Calvert\DndErrors\Archetype\ArchetypeInterface {
        public function getSlug(): string
        {
            return 'artificer';
        }

        public function render(\Calvert\DndErrors\ErrorContext $context): string
        {
            return $context->message;
        }
    });
    fwrite(STDERR, "expected exception\n");
    exit(2);
} catch (\RuntimeException $e) {
    echo $e->getMessage();
}
PHP);

        $this->assertSame(0, $result['code'], $result['output']);
        $this->assertStringContainsString('before boot()', $result['output']);
    }

    /**
     * @return array{code: int, output: string}
     */
    private function runPhp(string $code): array
    {
        $autoload = dirname(__DIR__) . '/vendor/autoload.php';
        $file = tempnam(sys_get_temp_dir(), 'dnd');
        $this->assertNotFalse($file);

        file_put_contents($file, "<?php\nrequire " . var_export($autoload, true) . ";\n" . $code);

        $output = array();
        $exitCode = 0;
        exec(escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg($file) . ' 2>&1', $output, $exitCode);
        unlink($file);

        return array(
            'code' => $exitCode,
            'output' => implode("\n", $output),
        );
    }
}
