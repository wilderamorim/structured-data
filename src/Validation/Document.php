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
    /** How many values rules may visit, and how many problems they may report, so that hostile data ends soon. */
    private const MAX_MATCHES = 1_000_000;

    private const MAX_MATCHES_PER_PATH = 50_000;

    public const MAX_ISSUES = 20_000;

    /** Whether a limit was reached, so that not everything was checked. */
    private bool $truncated = false;

    private int $matches = 0;

    private int $issues = 0;

    /** @var array<string, array<array-key, mixed>> */
    private array $index = [];

    /** @var list<array<array-key, mixed>> */
    public readonly array $nodes;

    /**
     * @param array<array-key, mixed> $data a node, a document with "@graph" or a list of them
     */
    public function __construct(array $data)
    {
        $data = self::withoutTypePrefix($data);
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

    public function isTruncated(): bool
    {
        return $this->truncated;
    }

    /**
     * Whether one more problem may be reported.
     */
    public function takeIssue(): bool
    {
        if ($this->issues >= self::MAX_ISSUES) {
            $this->truncated = true;

            return false;
        }

        $this->issues++;

        return true;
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
            if (++$this->matches > self::MAX_MATCHES || count($found) >= self::MAX_MATCHES_PER_PATH) {
                $this->truncated = true;

                break;
            }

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
     * Rules compare type names, so "schema:Dataset" and "https://schema.org/Dataset" are read as "Dataset".
     *
     * @param array<array-key, mixed> $values
     *
     * @return array<array-key, mixed>
     */
    private static function withoutTypePrefix(array $values): array
    {
        foreach ($values as $key => $value) {
            if ($key === '@type') {
                $value = preg_replace('~^(?:https?://schema\.org/|schema:)~', '', is_array($value)
                    ? array_filter($value, is_string(...))
                    : (is_string($value) ? $value : ''));
            } elseif (is_array($value)) {
                $value = self::withoutTypePrefix($value);
            }

            $values[$key] = $value;
        }

        return $values;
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
