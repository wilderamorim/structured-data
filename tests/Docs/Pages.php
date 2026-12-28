<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Tests\Docs;

use FilesystemIterator;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use SplFileInfo;

/**
 * The Markdown pages people read, by their path in the repository.
 */
final class Pages
{
    public const ROOT = __DIR__ . '/../..';

    /** Pages with the words "laravel", "inertia" or "frontend" in their name need an application to run. */
    private const LARAVEL = '~(laravel|inertia|frontend)[^/]*$~';

    /**
     * @return array<string, array{string}>
     */
    public static function plain(): array
    {
        return self::matching(static fn(string $path): bool => preg_match(self::LARAVEL, $path) !== 1);
    }

    /**
     * @return array<string, array{string}>
     */
    public static function laravel(): array
    {
        return self::matching(static fn(string $path): bool => preg_match(self::LARAVEL, $path) === 1);
    }

    /**
     * @return list<string>
     */
    public static function all(): array
    {
        $paths = ['README.md', 'UPGRADE.md', 'CONTRIBUTING.md', 'SECURITY.md', 'CHANGELOG.md'];
        $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator(self::ROOT . '/docs', FilesystemIterator::SKIP_DOTS));

        /** @var SplFileInfo $file */
        foreach ($files as $file) {
            $path = substr($file->getPathname(), strlen(self::ROOT) + 1);

            if (str_ends_with($path, '.md') && preg_match('~^docs/(superpowers|parts|node_modules|\.vitepress)/~', $path) !== 1) {
                $paths[] = $path;
            }
        }

        sort($paths);

        return $paths;
    }

    /**
     * @param callable(string): bool $filter
     *
     * @return array<string, array{string}>
     */
    private static function matching(callable $filter): array
    {
        $pages = [];

        foreach (self::all() as $path) {
            if ($filter($path) && MarkdownPage::fromFile(self::ROOT . '/' . $path)->hasCode()) {
                $pages[$path] = [$path];
            }
        }

        return $pages;
    }
}
