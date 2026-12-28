<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Validation;

use InvalidArgumentException;

/**
 * The rules for one node. The format is described in Rules/README.md.
 */
final readonly class RuleSet
{
    public const KEYS = [
        'required', 'requiredExceptLast', 'recommended', 'oneOf', 'recommendedOneOf', 'minItems', 'maxItems', 'conditional',
        'nested', 'dates', 'urls', 'unique', 'patterns', 'recommendedPatterns', 'forbidden', 'greaterThan', 'between',
        'numbers', 'wholeNumbers', 'sameType', 'allowText',
    ];

    /**
     * @param list<string> $types types this set is restricted to, for nested values
     * @param list<string> $required
     * @param list<string> $requiredExceptLast
     * @param list<string> $recommended
     * @param list<list<string>> $oneOf
     * @param list<list<string>> $recommendedOneOf
     * @param array<string, int> $minItems
     * @param list<array{Condition, self}> $conditional
     * @param array<string, list<self>> $nested
     * @param list<string> $dates
     * @param list<string> $urls
     * @param array<string, string> $patterns
     * @param array<string, string> $recommendedPatterns
     * @param list<string> $forbidden
     * @param array<string, int|float> $greaterThan
     * @param list<string> $numbers
     * @param array<string, int> $maxItems
     * @param list<string> $unique
     * @param array<string, array{int|float, int|float}> $between
     * @param list<string> $wholeNumbers
     * @param array<string, list<string>> $sameType
     */
    private function __construct(
        public array $types,
        public array $required,
        public array $requiredExceptLast,
        public array $recommended,
        public array $oneOf,
        public array $recommendedOneOf,
        public array $minItems,
        public array $conditional,
        public array $nested,
        public array $dates,
        public array $urls,
        public bool $allowText,
        public array $patterns,
        public array $recommendedPatterns,
        public array $forbidden,
        public array $greaterThan,
        public array $numbers,
        public array $maxItems,
        public array $unique,
        public array $between,
        public array $wholeNumbers,
        public array $sameType,
    ) {}

    /**
     * @param array<array-key, mixed> $definition
     *
     * @throws InvalidArgumentException for unknown keys or values of the wrong shape
     */
    public static function fromArray(array $definition): self
    {
        $unknown = array_diff(array_keys($definition), ['types', ...self::KEYS]);

        if ($unknown !== []) {
            throw new InvalidArgumentException(sprintf('unknown key "%s"', implode('", "', $unknown)));
        }

        $between = [];

        foreach (self::map($definition, 'between') as $path => $range) {
            if (
                ! is_array($range) || ! array_is_list($range) || count($range) !== 2
                || (! is_int($range[0]) && ! is_float($range[0])) || (! is_int($range[1]) && ! is_float($range[1]))
            ) {
                throw new InvalidArgumentException('"between" maps a path to [lowest, highest]');
            }

            $between[$path] = [$range[0], $range[1]];
        }

        $sameType = [];

        foreach (self::map($definition, 'sameType') as $path => $types) {
            $sameType[$path] = self::types($types);
        }

        $greaterThan = [];

        foreach (self::map($definition, 'greaterThan') as $path => $limit) {
            if (! is_int($limit) && ! is_float($limit)) {
                throw new InvalidArgumentException('"greaterThan" maps a path to a number');
            }

            $greaterThan[$path] = $limit;
        }

        $conditional = [];

        foreach (self::values($definition, 'conditional') as $rule) {
            if (! is_array($rule) || ! is_array($rule['then'] ?? null) || count($rule) !== 2) {
                throw new InvalidArgumentException('"conditional" is a list of ["if" => condition, "then" => rules]');
            }

            $conditional[] = [Condition::fromArray($rule['if'] ?? null), self::fromArray($rule['then'])];
        }

        $nested = [];

        foreach (self::map($definition, 'nested') as $path => $sets) {
            if (! is_array($sets) || $sets === []) {
                throw new InvalidArgumentException('"nested" maps a path to a rule set or to a list of rule sets');
            }

            foreach (array_is_list($sets) ? $sets : [$sets] as $set) {
                if (! is_array($set)) {
                    throw new InvalidArgumentException('"nested" maps a path to a rule set or to a list of rule sets');
                }

                $nested[$path][] = self::fromArray($set);
            }
        }

        return new self(
            types: self::types($definition['types'] ?? []),
            required: self::strings($definition['required'] ?? [], 'required'),
            requiredExceptLast: self::strings($definition['requiredExceptLast'] ?? [], 'requiredExceptLast'),
            recommended: self::strings($definition['recommended'] ?? [], 'recommended'),
            oneOf: self::groups($definition, 'oneOf'),
            recommendedOneOf: self::groups($definition, 'recommendedOneOf'),
            minItems: self::counts($definition, 'minItems'),
            conditional: $conditional,
            nested: $nested,
            dates: self::strings($definition['dates'] ?? [], 'dates'),
            urls: self::strings($definition['urls'] ?? [], 'urls'),
            allowText: (bool) ($definition['allowText'] ?? false),
            patterns: self::patterns($definition, 'patterns'),
            recommendedPatterns: self::patterns($definition, 'recommendedPatterns'),
            forbidden: self::strings($definition['forbidden'] ?? [], 'forbidden'),
            greaterThan: $greaterThan,
            numbers: self::strings($definition['numbers'] ?? [], 'numbers'),
            maxItems: self::counts($definition, 'maxItems'),
            unique: self::strings($definition['unique'] ?? [], 'unique'),
            between: $between,
            wholeNumbers: self::strings($definition['wholeNumbers'] ?? [], 'wholeNumbers'),
            sameType: $sameType,
        );
    }

    /**
     * How much the set and its nested sets demand, used to choose between profiles.
     */
    public function demand(): int
    {
        $demand = count($this->required) + count($this->requiredExceptLast) + count($this->oneOf);

        foreach ($this->nested as $sets) {
            foreach ($sets as $set) {
                $demand += $set->demand();
            }
        }

        return $demand;
    }

    /**
     * @param array<array-key, mixed> $definition
     *
     * @return array<string, int>
     */
    private static function counts(array $definition, string $key): array
    {
        $counts = [];

        foreach (self::map($definition, $key) as $path => $count) {
            if (! is_int($count) || $count < 1) {
                throw new InvalidArgumentException(sprintf('"%s" maps a path to a positive integer', $key));
            }

            $counts[$path] = $count;
        }

        return $counts;
    }

    /**
     * @param array<array-key, mixed> $definition
     *
     * @return array<string, string>
     */
    private static function patterns(array $definition, string $key): array
    {
        $patterns = [];

        foreach (self::map($definition, $key) as $path => $pattern) {
            if (! is_string($pattern) || @preg_match($pattern, '') === false) {
                throw new InvalidArgumentException(sprintf('"%s" maps a path to a regular expression', $key));
            }

            $patterns[$path] = $pattern;
        }

        return $patterns;
    }

    /**
     * @return list<string>
     */
    private static function types(mixed $types): array
    {
        $types = self::strings($types, 'types');

        foreach ($types as $type) {
            if (! Types::isKnown($type)) {
                throw new InvalidArgumentException(sprintf('unknown type "%s"', $type));
            }
        }

        return $types;
    }

    /**
     * @return list<string>
     */
    private static function strings(mixed $values, string $key): array
    {
        $strings = is_array($values) ? array_values(array_filter($values, is_string(...))) : null;

        if ($strings === null || $strings !== $values) {
            throw new InvalidArgumentException(sprintf('"%s" is a list of strings', $key));
        }

        return $strings;
    }

    /**
     * @param array<array-key, mixed> $definition
     *
     * @return list<list<string>>
     */
    private static function groups(array $definition, string $key): array
    {
        return array_map(
            static fn(mixed $group): array => self::strings($group, $key),
            self::values($definition, $key),
        );
    }

    /**
     * @param array<array-key, mixed> $definition
     *
     * @return list<mixed>
     */
    private static function values(array $definition, string $key): array
    {
        $values = $definition[$key] ?? [];

        if (! is_array($values) || ! array_is_list($values)) {
            throw new InvalidArgumentException(sprintf('"%s" is a list', $key));
        }

        return $values;
    }

    /**
     * @param array<array-key, mixed> $definition
     *
     * @return array<string, mixed>
     */
    private static function map(array $definition, string $key): array
    {
        $values = $definition[$key] ?? [];
        $map = [];

        foreach (is_array($values) ? $values : [$values] as $path => $value) {
            if (! is_string($path)) {
                throw new InvalidArgumentException(sprintf('"%s" is indexed by paths', $key));
            }

            $map[$path] = $value;
        }

        return $map;
    }
}
