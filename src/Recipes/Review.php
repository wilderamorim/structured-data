<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Recipes;

use DateTimeInterface;
use ElePHPant\StructuredData\Contracts\HasReview;
use ElePHPant\StructuredData\Node;
use ElePHPant\StructuredData\Recipes\Concerns\Authors;
use ElePHPant\StructuredData\Recipes\Concerns\ItemReviewed;
use ElePHPant\StructuredData\Recipes\Concerns\Names;
use ElePHPant\StructuredData\Recipes\Concerns\Publisher;
use ElePHPant\StructuredData\Schema;
use Stringable;

/**
 * Review: https://developers.google.com/search/docs/appearance/structured-data/review-snippet
 *
 * Inside a product or an app, use its review() method instead: itemReviewed() is then left out.
 *
 * @extends Recipe<Schema\Review>
 */
final class Review extends Recipe
{
    use Authors;
    use ItemReviewed;
    use Names;
    use Publisher;

    public const PROFILE = 'review';

    /** @var array<string, list<string>> */
    private array $notes = [];

    /**
     * @param int|float|string|null $ratingValue a number, a fraction such as "6 / 10" or a percentage such as "60%"
     * @param int|float|string|null $bestRating the top of the scale, 5 when left out
     * @param int|float|string|null $worstRating the bottom of the scale, 1 when left out
     */
    public function rating(
        int|float|string|null $ratingValue = null,
        int|float|string|null $bestRating = null,
        int|float|string|null $worstRating = null,
    ): static {
        return $this->put('reviewRating', Commerce::rating($ratingValue, $bestRating, $worstRating));
    }

    public function reviewBody(string|Stringable|null $body): static
    {
        return $this->put('reviewBody', $body);
    }

    public function datePublished(DateTimeInterface|Stringable|string|null $date): static
    {
        return $this->put('datePublished', $date);
    }

    /**
     * When the reviewed experience happened, such as the first day of a stay.
     */
    public function contentReferenceTime(DateTimeInterface|Stringable|string|null $date): static
    {
        return $this->put('contentReferenceTime', $date);
    }

    /**
     * Statements in favor, for editorial product reviews only.
     */
    public function pros(string|Stringable|null ...$statements): static
    {
        return $this->note('positiveNotes', $statements);
    }

    /**
     * Statements against, for editorial product reviews only.
     */
    public function cons(string|Stringable|null ...$statements): static
    {
        return $this->note('negativeNotes', $statements);
    }

    /**
     * Whether nothing was given to the review.
     */
    public function isEmpty(): bool
    {
        $data = $this->node->toArray();
        unset($data['@type'], $data['@id']);

        return $data === [];
    }

    protected static function contract(): string
    {
        return HasReview::class;
    }

    protected function createNode(): Node
    {
        return Schema::review();
    }

    /**
     * @param array<array-key, string|Stringable|null> $statements
     */
    private function note(string $property, array $statements): static
    {
        foreach ($statements as $statement) {
            if ((string) $statement !== '') {
                $this->notes[$property][] = (string) $statement;
            }
        }

        return $this->put($property, Commerce::notes($this->notes[$property] ?? null));
    }
}
