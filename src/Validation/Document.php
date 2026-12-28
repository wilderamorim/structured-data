<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Validation;

/**
 * The normalized data being validated: its top-level nodes and the nodes that can be referenced by id.
 *
 * @internal
 */
final class Document
{
    /** @var array<string, array<array-key, mixed>> */
    private array $index = [];

    /** @var list<array<array-key, mixed>> */
    public readonly array $nodes;

    /**
     * @param array<array-key, mixed> $data a node, a document with "@graph" or a list of them
     */
    public function __construct(array $data)
    {
        $nodes = [];

        foreach ($data !== [] && array_is_list($data) ? $data : [$data] as $item) {
            if (! is_array($item)) {
                $nodes[] = [];

                continue;
            }

            if (! array_key_exists('@graph', $item)) {
                if ($item !== []) {
                    $nodes[] = $item;
                }

                continue;
            }

            $graph = $item['@graph'];

            foreach (is_array($graph) && array_is_list($graph) ? $graph : [$graph] as $node) {
                $nodes[] = is_array($node) ? $node : [];
            }
        }

        $this->nodes = $nodes;
        $this->indexIds($nodes);
    }

    /**
     * The path prefix of a top-level node, empty when it is the only one.
     */
    public function prefix(int $position): string
    {
        return count($this->nodes) > 1 ? sprintf('@graph[%d].', $position) : '';
    }

    /**
     * Follows a reference to the node it points to.
     *
     * @param array<array-key, mixed> $value
     *
     * @return array<array-key, mixed>|null null for a reference to a node that is not in this document
     */
    public function resolve(array $value): ?array
    {
        $id = $value['@id'] ?? null;

        if (! is_string($id) || array_diff(array_keys($value), ['@id', '@type']) !== []) {
            return $value;
        }

        return $this->index[$id] ?? (isset($value['@type']) ? $value : null);
    }

    /**
     * Every value found at a dotted path, going through lists and references. A value of null means the property is
     * missing; nothing is returned for what lies behind an unknown reference.
     *
     * @param array<array-key, mixed> $node
     *
     * @return list<array{string, mixed}> pairs of path and value
     */
    public function lookup(array $node, string $path, string $prefix = ''): array
    {
        [$segment, $rest] = explode('.', $path, 2) + [1 => null];
        $value = $node[$segment] ?? null;

        if ($rest === null) {
            return [[$prefix . $segment, $value]];
        }

        if ($value === null) {
            return [[$prefix . $path, null]];
        }

        $found = [];

        foreach (self::items($value, $prefix . $segment) as [$itemPath, $item]) {
            if (! is_array($item)) {
                $found[] = [$itemPath . '.' . $rest, null];

                continue;
            }

            $item = $this->resolve($item);

            if ($item !== null) {
                array_push($found, ...$this->lookup($item, $rest, $itemPath . '.'));
            }
        }

        return $found;
    }

    /**
     * @return list<array{string, mixed}> one pair per list item, or the value itself
     */
    public static function items(mixed $value, string $path): array
    {
        if (! is_array($value) || ! array_is_list($value)) {
            return [[$path, $value]];
        }

        $items = [];

        foreach ($value as $position => $item) {
            $items[] = [sprintf('%s[%d]', $path, $position), $item];
        }

        return $items;
    }

    /**
     * @param array<array-key, mixed> $values
     */
    private function indexIds(array $values): void
    {
        $id = $values['@id'] ?? null;

        if (is_string($id) && array_diff(array_keys($values), ['@id']) !== []) {
            $this->index[$id] = ($this->index[$id] ?? []) + $values;
        }

        foreach ($values as $value) {
            if (is_array($value)) {
                $this->indexIds($value);
            }
        }
    }
}
