<?php

namespace Tests\Unit;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Finder\Finder;

/**
 * Fitness function arsitektur (Modul 10):
 * Setiap modul di app/Modules hanya boleh meng-use API publik (Contracts, Data, Events)
 * milik modul lain, dan dilarang mengakses internal (Models, Services, Listeners, Providers).
 */
class ModuleBoundaryTest extends TestCase
{
    private const PUBLIC_PARTS = ['Contracts', 'Data', 'Events'];

    /**
     * @return iterable<string, array{0: string, 1: string}>
     */
    public static function moduleFiles(): iterable
    {
        $root = dirname(__DIR__, 2).'/app/Modules';
        $files = Finder::create()->files()->in($root)->name('*.php');

        foreach ($files as $file) {
            $relativePath = str_replace('\\', '/', $file->getRelativePath());
            $module = explode('/', $relativePath)[0];
            $path = $file->getRealPath();

            if ($path !== false) {
                yield str_replace('\\', '/', $file->getRelativePathname()) => [$module, $path];
            }
        }
    }

    #[DataProvider('moduleFiles')]
    public function test_module_uses_only_public_api_of_other_modules(string $module, string $path): void
    {
        $pattern = '/^use\s+App\\\\Modules\\\\(\w+)\\\\(\w+)/m';
        $source = (string) file_get_contents($path);
        preg_match_all($pattern, $source, $uses, PREG_SET_ORDER);

        foreach ($uses as [$line, $otherModule, $part]) {
            if ($otherModule !== $module) {
                $this->assertContains(
                    $part,
                    self::PUBLIC_PARTS,
                    "Modul {$module} melanggar batas modul {$otherModule}: {$line}",
                );
            }
        }

        $this->addToAssertionCount(1);
    }
}
