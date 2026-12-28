<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Recipes\Concerns;

use ElePHPant\StructuredData\Contracts\HasAggregateRating;
use ElePHPant\StructuredData\Recipes\AggregateRating;
use ElePHPant\StructuredData\Recipes\Commerce;
use ElePHPant\StructuredData\Schema\Contracts\AggregateRatingContract;
use InvalidArgumentException;

/**
 * aggregateRating() of the thing described.
 */
trait Ratings
{
    /**
     * @param int|float|string|object|null $ratingValue the average, or a node, a reference, a recipe or an object with
     *                                            HasAggregateRating
     * @param int|float|string|null $bestRating the top of the scale, 5 when left out
     * @param int|float|string|null $worstRating the bottom of the scale, 1 when left out
     */
    public function aggregateRating(
        int|float|string|object|null $ratingValue = null,
        int|float|string|null $ratingCount = null,
        int|float|string|null $reviewCount = null,
        int|float|string|null $bestRating = null,
        int|float|string|null $worstRating = null,
    ): static {
        $this->links('aggregateRating');

        if (is_object($ratingValue)) {
            if ($ratingCount !== null || $reviewCount !== null || $bestRating !== null || $worstRating !== null) {
                throw new InvalidArgumentException('aggregateRating() takes an object alone.');
            }

            return $this->put('aggregateRating', $this->resolveEntity('aggregateRating', $ratingValue, [
                HasAggregateRating::class => AggregateRating::class,
            ], [AggregateRatingContract::class]));
        }

        return $this->put('aggregateRating', Commerce::aggregateRating($ratingValue, $ratingCount, $reviewCount, $bestRating, $worstRating));
    }
}
