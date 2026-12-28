<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Contracts;

/**
 * An object, such as a model, that can describe itself as an aggregate rating.
 */
interface HasAggregateRating
{
    /**
     * @return array<string, mixed> indexed by the method names of Recipes\AggregateRating
     */
    public function toAggregateRating(): array;
}
