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
     * @param int|float|string|object|null $value the average, or a node, a reference, a recipe or an object with
     *                                            HasAggregateRating
     * @param int|float|string|null $best the top of the scale, 5 when left out
     * @param int|float|string|null $worst the bottom of the scale, 1 when left out
     */
    public function aggregateRating(
        int|float|string|object|null $value = null,
        int|float|string|null $ratingCount = null,
        int|float|string|null $reviewCount = null,
        int|float|string|null $best = null,
        int|float|string|null $worst = null,
    ): static {
        $this->links('aggregateRating');

        if (is_object($value)) {
            if ($ratingCount !== null || $reviewCount !== null || $best !== null || $worst !== null) {
                throw new InvalidArgumentException('aggregateRating() takes an object alone.');
            }

            return $this->put('aggregateRating', $this->resolveEntity('aggregateRating', $value, [
                HasAggregateRating::class => AggregateRating::class,
            ], [AggregateRatingContract::class]));
        }

        return $this->put('aggregateRating', Commerce::aggregateRating($value, $ratingCount, $reviewCount, $best, $worst));
    }
}
