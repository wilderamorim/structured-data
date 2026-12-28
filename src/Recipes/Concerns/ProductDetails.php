<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Recipes\Concerns;

use ElePHPant\StructuredData\Node;
use ElePHPant\StructuredData\Recipes\Commerce;
use ElePHPant\StructuredData\Schema;
use Stringable;

/**
 * What a product and a group of variants have in common.
 */
trait ProductDetails
{
    public function brand(string|Node|Stringable|null $brand): static
    {
        if ($brand instanceof Node) {
            return $this->put('brand', $brand);
        }

        return $this->put('brand', Commerce::filled(Schema::brand(), ['name' => $brand === null ? null : (string) $brand]));
    }

    public function color(string|Stringable|null $color): static
    {
        return $this->put('color', $color);
    }

    public function material(string|Stringable|null $material): static
    {
        return $this->put('material', $material);
    }

    public function pattern(string|Stringable|null $pattern): static
    {
        return $this->put('pattern', $pattern);
    }

    /**
     * Your own categories, or CategoryCode nodes of Google's taxonomy.
     */
    public function category(string|Node|Stringable|null ...$categories): static
    {
        return $this->append('category', ...$categories);
    }

    /**
     * @param string|null $gender "male", "female" or "unisex"
     * @param int|float|string|null $minAge in years
     * @param int|float|string|null $maxAge in years
     */
    public function audience(
        ?string $gender = null,
        int|float|string|null $minAge = null,
        int|float|string|null $maxAge = null,
    ): static {
        $given = ($minAge !== null && $minAge !== '') || ($maxAge !== null && $maxAge !== '');

        return $this->put('audience', Commerce::filled(Schema::peopleAudience(), [
            'suggestedGender' => $gender,
            'suggestedAge' => $given ? Commerce::quantity($minAge, $maxAge, unitCode: 'ANN') : null,
        ]));
    }

    /**
     * Marks a product with nudity or sexual content, the only kind of adult product Google's markup knows.
     */
    public function adultContent(?bool $adult = true): static
    {
        return $this->put('hasAdultConsideration', $adult === true ? Commerce::term('SexualContentConsideration') : null);
    }
}
