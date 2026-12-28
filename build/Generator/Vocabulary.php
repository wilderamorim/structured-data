<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Build\Generator;

use RuntimeException;

/**
 * The "schema:" terms of a schema.org JSON-LD vocabulary file. Terms of other vocabularies are ignored.
 */
final readonly class Vocabulary
{
    private const PREFIX = 'schema:';

    private const PENDING = 'https://pending.schema.org';

    /**
     * @param array<string, Term> $types every class that is not a data type, sorted by name
     * @param array<string, Term> $dataTypes
     * @param array<string, Term> $properties sorted by name
     * @param array<string, list<Term>> $members enumeration members by the name of their type, sorted by name
     */
    private function __construct(
        public string $version,
        public array $types,
        public array $dataTypes,
        public array $properties,
        public array $members,
    ) {}

    public static function fromFile(string $path, string $version): self
    {
        $json = file_get_contents($path);
        $data = $json === false ? null : json_decode($json, true, flags: JSON_THROW_ON_ERROR);

        if (! is_array($data) || ! is_array($data['@graph'] ?? null)) {
            throw new RuntimeException(sprintf('No vocabulary graph in "%s".', $path));
        }

        return self::fromGraph($data['@graph'], $version);
    }

    /**
     * @param array<mixed> $graph the "@graph" list of the vocabulary file
     */
    public static function fromGraph(array $graph, string $version): self
    {
        $classes = [];
        $properties = [];
        $individuals = [];
        $dataTypes = ['DataType' => true];

        foreach ($graph as $node) {
            if (! is_array($node)) {
                continue;
            }

            $name = self::localName($node['@id'] ?? null);

            if ($name === null) {
                continue;
            }

            $kinds = array_values(array_filter((array) ($node['@type'] ?? []), is_string(...)));

            if (in_array('rdfs:Class', $kinds, true)) {
                $classes[$name] = self::term($name, $node, self::names($node['rdfs:subClassOf'] ?? null));

                if (in_array('schema:DataType', $kinds, true)) {
                    $dataTypes[$name] = true;
                }
            } elseif (in_array('rdf:Property', $kinds, true)) {
                $properties[$name] = self::term(
                    $name,
                    $node,
                    self::names($node['schema:domainIncludes'] ?? null),
                    self::names($node['schema:rangeIncludes'] ?? null),
                );
            } else {
                $enumerations = array_values(array_filter(array_map(self::localName(...), $kinds)));
                $individuals[$name] = self::term($name, $node, $enumerations);
            }
        }

        ksort($classes, SORT_STRING);
        ksort($properties, SORT_STRING);
        ksort($individuals, SORT_STRING);

        // A subclass of a data type is a data type too.
        do {
            $before = count($dataTypes);

            foreach ($classes as $class) {
                if (array_intersect($class->parents, array_keys($dataTypes)) !== []) {
                    $dataTypes[$class->name] = true;
                }
            }
        } while (count($dataTypes) > $before);

        $types = array_diff_key($classes, $dataTypes);
        $members = [];

        foreach ($individuals as $individual) {
            foreach ($individual->parents as $type) {
                // True and False are members of the Boolean data type.
                if (isset($types[$type])) {
                    $members[$type][] = $individual;
                }
            }
        }

        ksort($members, SORT_STRING);

        return new self($version, $types, array_intersect_key($classes, $dataTypes), $properties, $members);
    }

    /**
     * @return list<string> the type itself and all its superclasses, sorted
     */
    public function lineage(string $type): array
    {
        $found = [];
        $queue = [$type];

        while (($name = array_pop($queue)) !== null) {
            if (isset($found[$name]) || ! isset($this->types[$name])) {
                continue;
            }

            $found[$name] = $name;
            array_push($queue, ...$this->types[$name]->parents);
        }

        sort($found, SORT_STRING);

        return $found;
    }

    /**
     * @param array<mixed> $node
     * @param list<string> $parents
     * @param list<string> $ranges
     */
    private static function term(string $name, array $node, array $parents, array $ranges = []): Term
    {
        $comment = $node['rdfs:comment'] ?? '';

        if (is_array($comment)) {
            $comment = $comment['@value'] ?? '';
        }

        $supersededBy = self::names($node['schema:supersededBy'] ?? null);
        $partOf = $node['schema:isPartOf'] ?? null;

        return new Term(
            $name,
            is_string($comment) ? $comment : '',
            $parents,
            $ranges,
            $supersededBy[0] ?? null,
            is_array($partOf) && ($partOf['@id'] ?? null) === self::PENDING,
        );
    }

    /**
     * @return list<string> the "schema:" names in one {"@id": ...} object or a list of them, sorted
     */
    private static function names(mixed $references): array
    {
        if (! is_array($references)) {
            return [];
        }

        $names = [];

        foreach (array_is_list($references) ? $references : [$references] as $reference) {
            $name = is_array($reference) ? self::localName($reference['@id'] ?? null) : null;

            if ($name !== null) {
                $names[] = $name;
            }
        }

        sort($names, SORT_STRING);

        return $names;
    }

    private static function localName(mixed $id): ?string
    {
        return is_string($id) && str_starts_with($id, self::PREFIX) ? substr($id, strlen(self::PREFIX)) : null;
    }
}
