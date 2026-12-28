<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Recipes\Concerns;

use DateTimeInterface;
use ElePHPant\StructuredData\Contracts\HasReview;
use ElePHPant\StructuredData\Recipes\Repeatable;
use ElePHPant\StructuredData\Recipes\Review;
use ElePHPant\StructuredData\Schema\Contracts\ReviewContract;
use InvalidArgumentException;
use Stringable;

/**
 * review() of the thing described: call it once per review.
 */
trait Reviews
{
    /**
     * @param int|float|string|object|null $ratingValue the rating given, or a node, a reference, a recipe or an object with
     *                                             HasReview
     * @param string|object|null $author the reviewer's name, or what author() of a review takes
     * @param array<array-key, string|null>|null $pros only for editorial product reviews
     * @param array<array-key, string|null>|null $cons only for editorial product reviews
     */
    #[Repeatable]
    public function review(
        int|float|string|object|null $ratingValue = null,
        string|object|null $author = null,
        int|float|string|null $bestRating = null,
        int|float|string|null $worstRating = null,
        ?string $name = null,
        ?string $reviewBody = null,
        DateTimeInterface|Stringable|string|null $datePublished = null,
        ?array $pros = null,
        ?array $cons = null,
    ): static {
        $this->links('review');

        if (is_object($ratingValue)) {
            if (func_num_args() > 1 && array_filter([$author, $bestRating, $worstRating, $name, $reviewBody, $datePublished, $pros, $cons], static fn(mixed $value): bool => $value !== null) !== []) {
                throw new InvalidArgumentException('review() takes an object alone.');
            }

            return $this->append('review', $this->resolveEntity('review', $ratingValue, [
                HasReview::class => Review::class,
            ], [ReviewContract::class]));
        }

        $review = Review::make()
            ->name($name)
            ->reviewBody($reviewBody)
            ->datePublished($datePublished)
            ->rating($ratingValue, $bestRating, $worstRating)
            ->author($author)
            ->pros(...array_values($pros ?? []))
            ->cons(...array_values($cons ?? []));

        return $this->append('review', $review->isEmpty() ? null : $this->entity($review));
    }
}
