<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Recipes;

use ElePHPant\StructuredData\Contracts\HasAggregateRating;
use ElePHPant\StructuredData\Node;
use ElePHPant\StructuredData\Recipes\Concerns\ItemReviewed;
use ElePHPant\StructuredData\Schema;

/**
 * AggregateRating: https://developers.google.com/search/docs/appearance/structured-data/review-snippet
 *
 * Inside a product or an app, use its aggregateRating() method instead: itemReviewed() is then left out.
 *
 * @extends Recipe<Schema\AggregateRating>
 */
final class AggregateRating extends Recipe
{
    use ItemReviewed;

    public const PROFILE = 'aggregate-rating';

    public function ratingValue(int|float|string|null $value): static
    {
        return $this->put('ratingValue', $value);
    }

    public function ratingCount(int|float|string|null $count): static
    {
        return $this->put('ratingCount', $count);
    }

    public function reviewCount(int|float|string|null $count): static
    {
        return $this->put('reviewCount', $count);
    }

    public function bestRating(int|float|string|null $rating): static
    {
        return $this->put('bestRating', $rating);
    }

    public function worstRating(int|float|string|null $rating): static
    {
        return $this->put('worstRating', $rating);
    }

    protected static function contract(): string
    {
        return HasAggregateRating::class;
    }

    protected function createNode(): Node
    {
        return Schema::aggregateRating();
    }
}
