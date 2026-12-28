<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Build\Generator;

/**
 * A class, property or enumeration member of the vocabulary. Names have no "schema:" prefix.
 */
final readonly class Term
{
    /**
     * @param list<string> $parents superclasses of a class, domains of a property, enumerations of a member
     * @param list<string> $ranges expected value types of a property
     */
    public function __construct(
        public string $name,
        public string $description,
        public array $parents,
        public array $ranges = [],
        public ?string $supersededBy = null,
        public bool $pending = false,
    ) {}
}
