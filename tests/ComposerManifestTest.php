<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Tests;

use PHPUnit\Framework\TestCase;

final class ComposerManifestTest extends TestCase
{
    public function testRuntimeRequiresOnlyPhpAndExtensions(): void
    {
        $manifest = json_decode(
            (string) file_get_contents(__DIR__ . '/../composer.json'),
            true,
            flags: JSON_THROW_ON_ERROR,
        );

        self::assertIsArray($manifest);
        self::assertIsArray($manifest['require'] ?? null);

        $packages = array_filter(
            array_keys($manifest['require']),
            static fn(int|string $name): bool => $name !== 'php' && !str_starts_with((string) $name, 'ext-'),
        );

        self::assertArrayHasKey('php', $manifest['require']);
        self::assertSame([], array_values($packages));
    }
}
