<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Tests\Docs;

use Error;
use PHPUnit\Framework\Attributes\DataProviderExternal;
use PHPUnit\Framework\Attributes\RunInSeparateProcess;
use PHPUnit\Framework\ExpectationFailedException;
use PHPUnit\Framework\TestCase;

/**
 * The code of the README and of the documentation runs, and prints what the pages say.
 */
final class SnippetsTest extends TestCase
{
    /** In its own process, because pages in two languages declare the same classes. */
    #[RunInSeparateProcess]
    #[DataProviderExternal(Pages::class, 'plain')]
    public function testPage(string $path): void
    {
        MarkdownPage::fromFile(Pages::ROOT . '/' . $path)->check(self::execute(...));
    }

    /** Only the code of version 0.x, which no longer exists, cannot run. */
    public function testOnlyTheUpgradeGuideHasCodeThatIsNotRun(): void
    {
        $pages = array_filter(
            Pages::all(),
            static fn(string $path): bool => in_array('php', MarkdownPage::fromFile(Pages::ROOT . '/' . $path)->skipped(), true),
        );

        self::assertSame(['UPGRADE.md', 'docs/pt/guide/upgrading.md'], array_values($pages));
    }

    public function testABrokenExampleFails(): void
    {
        $page = new MarkdownPage("```php\nElePHPant\\StructuredData\\StructuredData::prodct();\n```\n", 'broken.md');

        $this->expectException(Error::class);
        $page->check(self::execute(...));
    }

    public function testAnOutputThatChangedFails(): void
    {
        $page = new MarkdownPage(
            "```php\necho '{\"name\": \"A\"}';\n```\n\nIt prints:\n\n```json\n{\"name\": \"B\"}\n```\n",
            'changed.md',
        );

        $this->expectException(ExpectationFailedException::class);
        $page->check(self::execute(...));
    }

    public function testBlocksShareVariablesAndRepeatImports(): void
    {
        $import = "use ElePHPant\\StructuredData\\StructuredData;\n";
        $page = new MarkdownPage(
            "<!-- php\n\$name = 'Ann';\n-->\n\n```php\n{$import}\$person = StructuredData::person()->name(\$name);\n```\n\n"
            . "```php\n{$import}echo \$person;\n```\n\n```json\n"
            . "{\"@context\": \"https://schema.org\", \"@type\": \"Person\", \"name\": \"Ann\"}\n```\n",
            'page.md',
        );

        $page->check(self::execute(...));
        self::assertTrue($page->hasCode());
    }

    private static function execute(string $file): string
    {
        ob_start();

        try {
            (static function (string $file): void {
                require $file;
            })($file);
        } finally {
            $output = (string) ob_get_clean();
        }

        return $output;
    }
}
