<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Validation;

use ElePHPant\StructuredData\Schema\TypeMap;
use ReflectionClass;

/**
 * Questions about schema.org types.
 *
 * @internal
 */
final class Types
{
    public static function isKnown(string $type): bool
    {
        return TypeMap::classFor($type) !== null;
    }

    /**
     * Whether the type is the other one or one of its subtypes.
     */
    public static function isA(string $type, string $parent): bool
    {
        if ($type === $parent) {
            return true;
        }

        $class = TypeMap::classFor($type);
        $parentClass = TypeMap::classFor($parent);

        if ($class === null || $parentClass === null) {
            return false;
        }

        // Generated classes do not extend each other; the hierarchy lives in their interfaces.
        $parentClass = new ReflectionClass($parentClass);
        $contract = $parentClass->getNamespaceName() . '\\Contracts\\' . $parentClass->getShortName() . 'Contract';

        return interface_exists($contract) && is_a($class, $contract, true);
    }

    /**
     * The expected types that one of the given types satisfies, directly or as a subtype.
     *
     * @param list<string> $expected
     * @param list<string> $types
     *
     * @return list<string>
     */
    public static function matching(array $expected, array $types): array
    {
        return array_values(array_filter($expected, static function (string $parent) use ($types): bool {
            foreach ($types as $type) {
                if (self::isA($type, $parent)) {
                    return true;
                }
            }

            return false;
        }));
    }

    /**
     * False when there is nothing to compare, or when every type is a strict supertype of a type in another list.
     *
     * @param list<string> $types
     * @param array<array<string>> $lists
     */
    public static function isMostSpecific(array $types, array $lists): bool
    {
        if ($types === []) {
            return false;
        }

        foreach ($lists as $others) {
            foreach ($types as $type) {
                foreach ($others as $other) {
                    if ($other !== $type && self::isA($other, $type)) {
                        continue 2;
                    }
                }

                continue 2;
            }

            return false;
        }

        return true;
    }

    /**
     * The types of a normalized node, without the schema.org prefix.
     *
     * @param array<array-key, mixed> $node
     *
     * @return list<string>
     */
    public static function of(array $node): array
    {
        $types = [];

        foreach ((array) ($node['@type'] ?? []) as $type) {
            if (is_string($type)) {
                $types[] = (string) preg_replace('~^(?:https?://schema\.org/|schema:)~', '', $type);
            }
        }

        return $types;
    }
}
