<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Contracts;

/**
 * An object, such as a model, that can describe itself as a person.
 */
interface HasPerson
{
    /**
     * @return array<string, mixed> indexed by the method names of Recipes\Person
     */
    public function toPerson(): array;
}
