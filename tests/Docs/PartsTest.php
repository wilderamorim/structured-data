<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Tests\Docs;

use ElePHPant\StructuredData\Build\Docs\Parts;
use ElePHPant\StructuredData\StructuredData;
use ElePHPant\StructuredData\Validation\Validator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use ReflectionClass;
use ReflectionMethod;

/**
 * The generated parts of the documentation, the recipe pages and the examples behind them.
 */
final class PartsTest extends TestCase
{
    private const ROOT = __DIR__ . '/../..';

    public function testGeneratedPartsAreUpToDate(): void
    {
        $files = (new Parts(self::ROOT))->files();
        $written = [];

        foreach (glob(self::ROOT . '/docs/parts/{site.json,json/*,*/rules/*,*/methods/*}', GLOB_BRACE) ?: [] as $file) {
            $written[substr($file, strlen(self::ROOT . '/docs/parts/'))] = (string) file_get_contents($file);
        }

        ksort($written);

        self::assertSame(array_keys($files), array_keys($written), 'Run "composer docs".');

        foreach ($files as $path => $contents) {
            self::assertSame($contents, $written[$path], $path . ' is out of date: run "composer docs".');
        }
    }

    public function testEveryRecipeHasAPageInBothLanguages(): void
    {
        $methods = array_map(
            static fn(ReflectionMethod $method): string => $method->getName(),
            (new ReflectionClass(StructuredData::class))->getMethods(ReflectionMethod::IS_PUBLIC),
        );
        // meta() is not a recipe.
        $methods = array_values(array_diff($methods, ['meta']));
        $documented = array_column(Parts::RECIPES, 0);
        sort($methods);
        sort($documented);

        self::assertSame($methods, $documented);

        foreach (Parts::RECIPES as $name => [, $profiles]) {
            foreach (['en' => 'docs/recipes', 'pt' => 'docs/pt/recipes'] as $language => $directory) {
                $page = (string) file_get_contents(self::ROOT . "/{$directory}/{$name}.md");

                self::assertStringContainsString("examples/recipes/{$name}.php", $page);
                self::assertStringContainsString("parts/json/{$name}.json", $page);
                self::assertStringContainsString("parts/{$language}/methods/{$name}.md", $page);

                foreach ($profiles as $profile) {
                    self::assertStringContainsString("parts/{$language}/rules/{$profile}.md", $page);
                }
            }
        }
    }

    public function testBothLanguagesHaveTheSamePages(): void
    {
        $pages = array_values(array_filter(Pages::all(), static fn(string $path): bool => str_starts_with($path, 'docs/')));
        $portuguese = array_values(array_filter($pages, static fn(string $path): bool => str_starts_with($path, 'docs/pt/')));
        $english = array_values(array_diff($pages, $portuguese));

        self::assertSame($english, array_map(static fn(string $path): string => 'docs/' . substr($path, 8), $portuguese));
    }

    public function testEveryIssueCodeIsExplained(): void
    {
        $code = '';

        foreach (glob(self::ROOT . '/src/{Validation,Meta}/*.php', GLOB_BRACE) ?: [] as $file) {
            $code .= (string) file_get_contents($file);
        }

        preg_match_all("~(?:new Issue|add)\\(\\s*(?:Level::\\w+|\\$\\w+),\\s*'([a-z_]+[a-z])'~", $code, $found);
        // Built from "missing_" and the kind of the rule.
        $codes = array_unique([...$found[1], 'missing_required', 'missing_recommended']);
        sort($codes);

        self::assertGreaterThan(20, count($codes));

        foreach (['docs/guide', 'docs/pt/guide'] as $directory) {
            preg_match_all('~^\\| `([a-z_]+)` \\|~m', (string) file_get_contents(self::ROOT . "/{$directory}/issue-codes.md"), $explained);
            sort($explained[1]);

            self::assertSame($codes, $explained[1], $directory);
        }
    }

    /** The site describes itself with the package. */
    public function testTheStructuredDataOfTheSiteIsValid(): void
    {
        $site = json_decode((string) file_get_contents(self::ROOT . '/docs/parts/site.json'), true, flags: JSON_THROW_ON_ERROR);

        self::assertIsArray($site);

        $pages = array_values(array_filter(Pages::all(), static fn(string $path): bool => str_starts_with($path, 'docs/')));
        $described = array_map(static fn(int|string $path): string => 'docs/' . $path, array_keys($site));
        sort($described);

        self::assertSame($pages, $described);

        foreach ($site as $path => $json) {
            self::assertIsString($json);
            self::assertSame('', implode("\n", (new Validator())->validateJson($json)->errors()), (string) $path);
        }
    }

    public function testThePagesOfExamplesOpen(): void
    {
        foreach (['index.php', 'page.php'] as $file) {
            ob_start();
            (static function (string $file): void {
                require $file;
            })(self::ROOT . '/examples/' . $file);
            $html = (string) ob_get_clean();

            self::assertStringContainsString('<script type="application/ld+json">', $html);
            self::assertSame('', implode("\n", (new Validator())->validateHtml($html)->errors()));
        }
    }

    #[DataProvider('examples')]
    public function testExampleIsValid(string $name): void
    {
        $output = (new Parts(self::ROOT))->output($name);
        $validator = new Validator();
        $report = str_starts_with($output, '<') ? $validator->validateHtml($output) : $validator->validateJson($output);

        self::assertSame('', implode("\n", $report->errors()));
        self::assertStringContainsString('"@type"', $output);
    }

    /**
     * @return array<string, array{string}>
     */
    public static function examples(): array
    {
        $examples = [];

        foreach (array_keys(Parts::RECIPES) as $name) {
            $examples[$name] = [$name];
        }

        return $examples;
    }
}
