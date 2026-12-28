<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Contracts;

/**
 * An object, such as a model, that can describe itself as a review.
 */
interface HasReview
{
    /**
     * @return array<string, mixed> indexed by the method names of Recipes\Review
     */
    public function toReview(): array;
}
