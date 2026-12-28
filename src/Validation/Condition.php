<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Validation;

use InvalidArgumentException;

/**
 * A test on one path of a node, or on any of several, used by "when" and "conditional". The format is described in
 * Rules/README.md.
 */
final readonly class Condition
{
    /**
     * @param non-empty-list<string> $paths
     * @param 'present'|'equals'|'lacks'|'only'|'type'|'lacksType'|'greaterThan'|'lacksItem' $operator
     * @param list<mixed> $expected
     */
    private function __construct(
        private array $paths,
        private string $operator,
        private array $expected,
    ) {}

    /**
     * @throws InvalidArgumentException for a condition that is not well formed
     */
    public static function fromArray(mixed $definition): self
    {
        $path = is_array($definition) ? $definition['path'] ?? null : null;
        $rest = is_array($definition) ? array_diff_key($definition, ['path' => true]) : [];
        $operator = array_key_first($rest);
        $paths = is_array($path) ? $path : [$path];

        if (
            $paths === [] || ! self::isListOfNames($paths) || count($rest) !== 1
            || ! in_array($operator, ['present', 'equals', 'lacks', 'only', 'type', 'lacksType', 'greaterThan', 'lacksItem'], true)
        ) {
            throw new InvalidArgumentException('a condition needs "path" and one of "present", "equals", "lacks", "only", "type", "lacksType", "greaterThan" or "lacksItem"');
        }

        $expected = $rest[$operator];

        if ($operator === 'present' && ! is_bool($expected)) {
            throw new InvalidArgumentException('"present" takes true or false');
        }

        if ($operator === 'greaterThan' && ! is_int($expected) && ! is_float($expected)) {
            throw new InvalidArgumentException('"greaterThan" takes a number');
        }

        if ($operator === 'lacksItem') {
            if (
                ! is_array($expected) || array_diff(array_keys($expected), ['with', 'without']) !== []
                || ! self::isListOfNames($expected['with'] ?? null) || ! self::isListOfNames($expected['without'] ?? null)
            ) {
                throw new InvalidArgumentException('"lacksItem" takes "with" and "without" lists of properties');
            }

            return new self($paths, $operator, [$expected]);
        }

        return new self($paths, $operator, is_array($expected) ? array_values($expected) : [$expected]);
    }

    /**
     * @phpstan-assert-if-true list<non-empty-string> $names
     */
    private static function isListOfNames(mixed $names): bool
    {
        return is_array($names) && array_is_list($names)
            && array_filter($names, static fn(mixed $name): bool => is_string($name) && $name !== '') === $names;
    }

    /**
     * True when any value found at the path satisfies the test.
     *
     * @internal
     *
     * @param array<array-key, mixed> $node
     */
    public function matches(array $node, Document $document): bool
    {
        $values = [];

        foreach ($this->paths as $name) {
            foreach ($document->lookup($node, $name) as [$path, $value]) {
                foreach (Document::items($value, $path) as [, $item]) {
                    if ($item !== null) {
                        $values[] = $item;
                    }
                }
            }
        }

        if ($this->operator === 'lacksItem') {
            return array_filter($values, fn(mixed $value): bool => $this->qualifies($value, $document)) === [];
        }

        if ($this->operator === 'lacksType') {
            // What lies behind an unknown reference may be of the type.
            return array_filter($values, fn(mixed $value): bool => is_array($value)
                && ($document->resolve($value) === null || $this->isOfType($value, $document))) === [];
        }

        if ($this->operator === 'present') {
            return ($values !== []) === $this->expected[0];
        }

        if ($this->operator === 'lacks') {
            return array_filter($values, fn(mixed $value): bool => in_array($value, $this->expected, true)) === [];
        }

        if ($this->operator === 'only') {
            return $values !== []
                && array_filter($values, fn(mixed $value): bool => ! in_array($value, $this->expected, true)) === [];
        }

        foreach ($values as $value) {
            $holds = match ($this->operator) {
                'equals' => in_array($value, $this->expected, true),
                'greaterThan' => is_numeric($value) && $value > $this->expected[0],
                'type' => $this->isOfType($value, $document),
            };

            if ($holds) {
                return true;
            }
        }

        return false;
    }

    /**
     * Whether a value has all the "with" properties and none of the "without" ones. What lies behind an unknown
     * reference cannot be checked, so it qualifies.
     */
    private function qualifies(mixed $value, Document $document): bool
    {
        if (! is_array($value)) {
            return false;
        }

        $node = $document->resolve($value);

        if ($node === null) {
            return true;
        }

        /** @var array{with: list<string>, without: list<string>} $rule */
        $rule = $this->expected[0];
        $has = static fn(string $property): bool => ($node[$property] ?? null) !== null;

        return array_filter($rule['with'], $has) === $rule['with'] && array_filter($rule['without'], $has) === [];
    }

    private function isOfType(mixed $value, Document $document): bool
    {
        if (! is_array($value)) {
            return false;
        }

        foreach (Types::of($document->resolve($value) ?? []) as $type) {
            foreach ($this->expected as $expected) {
                if (is_string($expected) && Types::isA($type, $expected)) {
                    return true;
                }
            }
        }

        return false;
    }
}
