<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Tests\Recipes;

use ElePHPant\StructuredData\Recipes\Recipe;
use ElePHPant\StructuredData\Validation\Issue;
use ElePHPant\StructuredData\Validation\Report;
use PHPUnit\Framework\TestCase;

abstract class RecipeTestCase extends TestCase
{
    /**
     * Compares a recipe with a JSON-LD document as published by Google, key order included.
     *
     * @param Recipe<covariant \ElePHPant\StructuredData\Node> $recipe
     */
    protected static function assertRenders(string $expected, Recipe $recipe): void
    {
        $expected = json_decode($expected, false, flags: JSON_THROW_ON_ERROR);
        $actual = json_decode($recipe->toJson(), false, flags: JSON_THROW_ON_ERROR);

        self::assertSame(json_encode($expected), json_encode($actual));
    }

    /**
     * The value at a dotted path of the rendered document, or null.
     *
     * @param Recipe<covariant \ElePHPant\StructuredData\Node> $recipe
     */
    protected static function at(Recipe $recipe, string $path): mixed
    {
        $value = json_decode($recipe->toJson(), true, flags: JSON_THROW_ON_ERROR);

        foreach (explode('.', $path) as $key) {
            $value = is_array($value) ? $value[$key] ?? null : null;
        }

        return $value;
    }

    /**
     * @return list<string> "code path" of each error
     */
    protected static function errors(Report $report): array
    {
        return self::summary($report->errors());
    }

    /**
     * @return list<string> "code path" of each warning
     */
    protected static function warnings(Report $report): array
    {
        return self::summary($report->warnings());
    }

    /**
     * @param list<Issue> $issues
     *
     * @return list<string>
     */
    private static function summary(array $issues): array
    {
        return array_map(static fn(Issue $issue): string => $issue->code . ' ' . $issue->path, $issues);
    }
}
