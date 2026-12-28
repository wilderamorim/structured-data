<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Recipes;

use DateInterval;
use ElePHPant\StructuredData\Contracts\HasHowTo;
use ElePHPant\StructuredData\Node;
use ElePHPant\StructuredData\Recipes\Concerns\Breadcrumbs;
use ElePHPant\StructuredData\Recipes\Concerns\Images;
use ElePHPant\StructuredData\Recipes\Concerns\Names;
use ElePHPant\StructuredData\Schema;
use Stringable;

/**
 * Step by step instructions.
 *
 * Google removed the How-to rich result: on mobile in August 2023 and on desktop on September 13, 2023. The markup is
 * still valid schema.org for other consumers. For cooking, use StructuredData::recipe().
 *
 * @extends Recipe<Schema\HowTo>
 */
final class HowTo extends Recipe
{
    use Breadcrumbs;
    use Images;
    use Names;

    public const PROFILE = 'how-to';

    /**
     * @param DateInterval|int|float|string|null $time minutes as a number, or ISO 8601
     */
    public function totalTime(DateInterval|int|float|string|null $time): static
    {
        return $this->put('totalTime', Duration::fromMinutes($time));
    }

    public function estimatedCost(int|float|string|null $value = null, ?string $currency = null): static
    {
        return $this->put('estimatedCost', Commerce::monetaryAmount($value, $currency));
    }

    /**
     * What is used up.
     */
    public function supply(string|Stringable|null ...$supplies): static
    {
        return $this->append('supply', ...array_map(
            static fn(string|Stringable|null $name): ?Node => self::filled(Schema::howToSupply(), ['name' => $name]),
            array_values($supplies),
        ));
    }

    public function tool(string|Stringable|null ...$tools): static
    {
        return $this->append('tool', ...array_map(
            static fn(string|Stringable|null $name): ?Node => self::filled(Schema::howToTool(), ['name' => $name]),
            array_values($tools),
        ));
    }

    /**
     * Call it once per step, in order.
     */
    #[Repeatable]
    public function step(?string $text = null, ?string $name = null, ?string $url = null, ?string $image = null): static
    {
        return $this->append('step', self::filled(Schema::howToStep(), [
            'text' => $text,
            'name' => $name,
            'url' => $url,
            'image' => $image,
        ]));
    }

    protected static function contract(): string
    {
        return HasHowTo::class;
    }

    protected function createNode(): Node
    {
        return Schema::howTo();
    }
}
