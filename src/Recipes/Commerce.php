<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Recipes;

use BackedEnum;
use ElePHPant\StructuredData\Node;
use ElePHPant\StructuredData\Schema;
use Stringable;

/**
 * The nested nodes of the commerce recipes, for when a recipe method is not enough.
 *
 * Every builder leaves out null and '', keeps 0 and false, never fills in a value such as a currency, and returns
 * null when nothing is given.
 */
final class Commerce
{
    /**
     * The schema.org URL of an enumeration member: "InStock" gives "https://schema.org/InStock". A value with a "/"
     * is kept.
     */
    public static function term(string|BackedEnum|null $value): ?string
    {
        $value = $value instanceof BackedEnum ? (string) $value->value : (string) $value;

        if ($value === '') {
            return null;
        }

        return str_contains($value, '/') ? $value : 'https://schema.org/' . $value;
    }

    /**
     * @param list<string|BackedEnum|null>|string|BackedEnum|null $values
     *
     * @return list<string>|string|null
     */
    public static function terms(array|string|BackedEnum|null $values): array|string|null
    {
        if (! is_array($values)) {
            return self::term($values);
        }

        $terms = array_values(array_filter(array_map(self::term(...), $values), static fn(?string $term): bool => $term !== null));

        return count($terms) > 1 ? $terms : $terms[0] ?? null;
    }

    public static function rating(
        int|float|string|null $value = null,
        int|float|string|null $best = null,
        int|float|string|null $worst = null,
    ): ?Schema\Rating {
        return self::filled(Schema::rating(), ['ratingValue' => $value, 'bestRating' => $best, 'worstRating' => $worst]);
    }

    public static function aggregateRating(
        int|float|string|null $value = null,
        int|float|string|null $ratingCount = null,
        int|float|string|null $reviewCount = null,
        int|float|string|null $best = null,
        int|float|string|null $worst = null,
    ): ?Schema\AggregateRating {
        return self::filled(Schema::aggregateRating(), [
            'ratingValue' => $value,
            'ratingCount' => $ratingCount,
            'reviewCount' => $reviewCount,
            'bestRating' => $best,
            'worstRating' => $worst,
        ]);
    }

    /**
     * The pros or cons of an editorial review, in order.
     *
     * @param array<array-key, string|Stringable|null>|null $statements
     */
    public static function notes(?array $statements): ?Schema\ItemList
    {
        $items = [];

        foreach ($statements ?? [] as $statement) {
            $statement = (string) $statement;

            if ($statement !== '') {
                $items[] = Schema::listItem()->set('position', count($items) + 1)->set('name', $statement);
            }
        }

        return $items === [] ? null : Schema::itemList()->set('itemListElement', $items);
    }

    public static function monetaryAmount(
        int|float|string|null $value = null,
        ?string $currency = null,
        int|float|string|null $min = null,
        int|float|string|null $max = null,
    ): ?Schema\MonetaryAmount {
        return self::filled(Schema::monetaryAmount(), [
            'value' => $value,
            'minValue' => $min,
            'maxValue' => $max,
            'currency' => $currency,
        ]);
    }

    public static function quantity(
        int|float|string|null $min = null,
        int|float|string|null $max = null,
        int|float|string|null $value = null,
        ?string $unitCode = null,
    ): ?Schema\QuantitativeValue {
        return self::filled(Schema::quantitativeValue(), [
            'value' => $value,
            'minValue' => $min,
            'maxValue' => $max,
            'unitCode' => $unitCode,
        ]);
    }

    /**
     * @template N of Node
     *
     * @param N $node
     * @param array<string, mixed> $properties
     *
     * @return N|null
     */
    public static function filled(Node $node, array $properties): ?Node
    {
        $filled = false;

        foreach ($properties as $name => $value) {
            $node->set($name, $value);
            $filled = $filled || $node->has($name);
        }

        return $filled ? $node : null;
    }
}
