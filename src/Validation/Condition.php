<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Validation;

use InvalidArgumentException;

/**
 * A test on one path of a node, used by "when" and "conditional". The format is described in Rules/README.md.
 */
final readonly class Condition
{
    /**
     * @param 'present'|'equals'|'type' $operator
     * @param list<mixed> $expected
     */
    private function __construct(
        private string $path,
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

        if (
            ! is_string($path) || $path === '' || count($rest) !== 1
            || ! in_array($operator, ['present', 'equals', 'type'], true)
        ) {
            throw new InvalidArgumentException('a condition needs "path" and one of "present", "equals" or "type"');
        }

        $expected = $rest[$operator];

        return new self($path, $operator, is_array($expected) ? array_values($expected) : [$expected]);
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

        foreach ($document->lookup($node, $this->path) as [$path, $value]) {
            foreach (Document::items($value, $path) as [, $item]) {
                if ($item !== null) {
                    $values[] = $item;
                }
            }
        }

        if ($this->operator === 'present') {
            return ($values !== []) === (bool) $this->expected[0];
        }

        foreach ($values as $value) {
            if ($this->operator === 'equals' ? in_array($value, $this->expected, true) : $this->isOfType($value, $document)) {
                return true;
            }
        }

        return false;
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
