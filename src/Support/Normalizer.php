<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Support;

use BackedEnum;
use DateTimeInterface;
use ElePHPant\StructuredData\Node;
use ElePHPant\StructuredData\Reference;
use InvalidArgumentException;
use Stringable;

/**
 * Turns property values into JSON-ready data.
 *
 * @internal
 */
final class Normalizer
{
    /**
     * @return mixed null when the value must be omitted (null, empty string or empty array)
     *
     * @throws InvalidArgumentException for a value that has no JSON-LD form
     */
    public static function normalize(mixed $value): mixed
    {
        // Order matters: a node is Stringable, and some date objects are too.
        $value = match (true) {
            $value === null, is_scalar($value) => $value,
            is_array($value) => self::items($value),
            $value instanceof Node => $value->toArray(),
            $value instanceof Reference => ['@id' => $value->id],
            $value instanceof DateTimeInterface => $value->format('c'),
            $value instanceof BackedEnum => $value->value,
            $value instanceof Stringable => (string) $value,
            default => throw new InvalidArgumentException(sprintf(
                'Unsupported value of type %s.',
                get_debug_type($value),
            )),
        };

        return $value === '' || $value === [] ? null : $value;
    }

    /**
     * @param array<mixed> $values
     *
     * @return array<mixed>
     */
    private static function items(array $values): array
    {
        $items = [];

        foreach ($values as $key => $value) {
            $value = self::normalize($value);

            if ($value !== null) {
                $items[$key] = $value;
            }
        }

        // A list with gaps would be encoded as a JSON object.
        return array_is_list($values) ? array_values($items) : $items;
    }
}
