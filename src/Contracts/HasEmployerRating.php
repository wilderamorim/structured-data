<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Contracts;

/**
 * An object, such as a model, that can describe itself as an employer rating.
 */
interface HasEmployerRating
{
    /**
     * @return array<string, mixed> indexed by the method names of Recipes\EmployerRating
     */
    public function toEmployerRating(): array;
}
