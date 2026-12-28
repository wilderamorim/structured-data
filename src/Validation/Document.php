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
    /** How many values rules may visit, so that hostile data ends soon. */
    private const MAX_MATCHES = 1_000_000;

    private const MAX_MATCHES_PER_PATH = 50_000;

    /** The most errors reported, and, counted apart, the most warnings and notices. */
    public const MAX_ISSUES = 20_000;

    /** No node has this many types; past it, each rule would take too long. */
    public const MAX_TYPES = 50;

    /** Whether a property was written with the schema.org prefix, which is not interpreted. */
    public bool $prefixedProperties = false;

    /** Whether a node had more than MAX_TYPES types, and the others were left out. */
    public readonly bool $typesDropped;

    /** Whether not everything was checked. */
    private bool $truncated = false;

    private bool $warningsOmitted = false;

    private int $matches = 0;

    private int $errors = 0;

    private int $warnings = 0;

    /** @var array<string, array<array-key, mixed>> */
    private array $index = [];

    /** @var list<array<array-key, mixed>> */
    public readonly array $nodes;

    /**
     * @param array<array-key, mixed> $data a node, a document with "@graph" or a list of them
     */
    public function __construct(array $data)
    {
        $dropped = false;
        $data = self::withoutTypePrefix($data, $dropped);
        $this->typesDropped = $dropped;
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
        $stubs = [];
        $this->indexIds($nodes, $stubs);

        // What a reference says, such as a type, only fills what the description of the node does not.
        foreach ($stubs as $id => $stub) {
            $this->index[$id] ??= [];
            $this->index[$id] += $stub;
        }
    }

    public function isTruncated(): bool
    {
        return $this->truncated;
    }

    public function hasOmittedWarnings(): bool
    {
        return $this->warningsOmitted;
    }

    /**
     * Whether one more issue of the level may be reported. Running out of errors leaves the data partly checked;
     * running out of warnings only leaves them out.
     */
    public function takeIssue(Level $level): bool
    {
        if ($level === Level::Error) {
            if ($this->errors >= self::MAX_ISSUES) {
                $this->truncated = true;

                return false;
            }

            $this->errors++;

            return true;
        }

        if ($this->warnings >= self::MAX_ISSUES) {
            $this->warningsOmitted = true;

            return false;
        }

        $this->warnings++;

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
            // Whoever asked goes through the items of a list.
            if (is_array($value) && array_is_list($value)) {
                $this->matches += count($value);
                $this->truncated = $this->truncated || $this->matches > self::MAX_MATCHES;

                if ($this->truncated && $this->matches > self::MAX_MATCHES) {
                    return [];
                }
            }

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
    private static function withoutTypePrefix(array $values, bool &$dropped): array
    {
        foreach ($values as $key => $value) {
            if ($key === '@type') {
                if (is_array($value)) {
                    $value = array_values(array_unique(array_filter($value, is_string(...))));
                    $dropped = $dropped || count($value) > self::MAX_TYPES;
                    $value = array_slice($value, 0, self::MAX_TYPES);
                } elseif (! is_string($value)) {
                    $value = '';
                }

                $value = preg_replace('~^(?:https?://schema\.org/|schema:)~', '', $value);
            } elseif (is_array($value)) {
                $value = self::withoutTypePrefix($value, $dropped);
            }

            $values[$key] = $value;
        }

        return $values;
    }

    /**
     * @param array<array-key, mixed> $values
     * @param array<string, array<array-key, mixed>> $stubs filled with the ids that only come with a type
     */
    private function indexIds(array $values, array &$stubs): void
    {
        $id = $values['@id'] ?? null;

        if (is_string($id)) {
            if (array_diff(array_keys($values), ['@id', '@type']) !== []) {
                // Added in place: a copy for each repetition of an id would take quadratic time.
                $this->index[$id] ??= [];
                $this->index[$id] += $values;
            } elseif (isset($values['@type'])) {
                $stubs[$id] ??= $values;
            }
        }

        foreach ($values as $value) {
            if (is_array($value)) {
                $this->indexIds($value, $stubs);
            }
        }
    }
}
