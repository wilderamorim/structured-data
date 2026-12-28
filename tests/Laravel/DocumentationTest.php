<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Tests\Laravel;

use ElePHPant\StructuredData\Laravel\Facades\StructuredData;
use ElePHPant\StructuredData\Tests\Docs\MarkdownPage;
use ElePHPant\StructuredData\Tests\Docs\Pages;
use Illuminate\Contracts\Config\Repository;
use PHPUnit\Framework\Attributes\DataProviderExternal;
use PHPUnit\Framework\Attributes\RunInSeparateProcess;

/**
 * The code of the Laravel pages of the documentation, inside an application.
 */
final class DocumentationTest extends TestCase
{
    protected function defineEnvironment($app): void
    {
        $app->make(Repository::class)->set('view.paths', [__DIR__ . '/fixtures/views']);
    }

    /** In its own process, because pages in two languages declare the same classes. */
    #[RunInSeparateProcess]
    #[DataProviderExternal(Pages::class, 'laravel')]
    public function testPage(string $path): void
    {
        require_once __DIR__ . '/fixtures/frontend.php';

        self::check(MarkdownPage::fromFile(Pages::ROOT . '/' . $path));
    }

    /** In its own process, because it declares a class. */
    #[RunInSeparateProcess]
    public function testReadme(): void
    {
        self::check(MarkdownPage::fromFile(Pages::ROOT . '/README.md', laravel: true));
        self::assertStringContainsString('My first marathon', StructuredData::toJson());
    }

    private static function check(MarkdownPage $page): void
    {
        $page->check(static function (string $file): string {
            ob_start();

            try {
                (static function (string $file): void {
                    require $file;
                })($file);
            } finally {
                $output = (string) ob_get_clean();
            }

            return $output;
        });
    }
}
