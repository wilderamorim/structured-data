<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Recipes;

use ElePHPant\StructuredData\Contracts\HasEmployerRating;
use ElePHPant\StructuredData\Contracts\HasOrganization;
use ElePHPant\StructuredData\Node;
use ElePHPant\StructuredData\Schema;
use ElePHPant\StructuredData\Schema\Contracts\OrganizationContract;
use InvalidArgumentException;

/**
 * Employer aggregate rating: https://developers.google.com/search/docs/appearance/structured-data/employer-rating
 *
 * Only for sites where users rate employers: the numbers come from the ratings shown on the page.
 *
 * @extends Recipe<Schema\EmployerAggregateRating>
 */
final class EmployerRating extends Recipe
{
    public const PROFILE = 'employer-rating';

    /**
     * The employer being rated.
     *
     * @param string|object|null $name the name, or a node, a reference, a recipe or a model
     * @param string|null $sameAs its website, only with a name
     */
    public function itemReviewed(string|object|null $name = null, ?string $sameAs = null): static
    {
        $this->links('itemReviewed');

        if (is_object($name)) {
            if ($sameAs !== null) {
                throw new InvalidArgumentException('itemReviewed() takes "sameAs" only with a name.');
            }

            return $this->put('itemReviewed', $this->resolveEntity('itemReviewed', $name, [
                HasOrganization::class => Organization::class,
            ], [OrganizationContract::class]));
        }

        return $this->put('itemReviewed', self::filled(Schema::organization(), ['name' => $name, 'sameAs' => $sameAs]));
    }

    /**
     * A number, a fraction such as "6 / 10" or a percentage such as "60%".
     */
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

    /**
     * The top of the scale, 5 when left out.
     */
    public function bestRating(int|float|string|null $rating): static
    {
        return $this->put('bestRating', $rating);
    }

    /**
     * The bottom of the scale, 1 when left out.
     */
    public function worstRating(int|float|string|null $rating): static
    {
        return $this->put('worstRating', $rating);
    }

    protected static function contract(): string
    {
        return HasEmployerRating::class;
    }

    protected function createNode(): Node
    {
        return Schema::employerAggregateRating();
    }
}
