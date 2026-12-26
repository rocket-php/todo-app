<?php

declare(strict_types=1);

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class ArchitectureTest extends TestCase
{
    /**
     * @return iterable<string, array{string, string}>
     */
    public static function layers(): iterable
    {
        yield 'domain stands alone' => ['Domain', '/^use (Rocket|PDO|App\\\\\w+\\\\(Application|Infrastructure|Presentation))\b/m'];
        yield 'application ignores delivery and storage' => ['Application', '/^use (PDO|Rocket\\\\(Http|Routing|Container)|App\\\\\w+\\\\(Infrastructure|Presentation))\b/m'];
    }

    #[DataProvider('layers')]
    public function testDependenciesPointInwards(string $layer, string $forbidden): void
    {
        $files = glob(__DIR__ . "/../src/*/{$layer}/*.php") ?: [];
        self::assertNotEmpty($files);

        foreach ($files as $file) {
            self::assertDoesNotMatchRegularExpression($forbidden, (string) file_get_contents($file), $file);
        }
    }
}
