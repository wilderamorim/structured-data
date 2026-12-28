<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Recipes;

use ElePHPant\StructuredData\Contracts\HasCarousel;

/**
 * Carousel of recipes, movies, restaurants or courses:
 * https://developers.google.com/search/docs/appearance/structured-data/carousel
 *
 * The recipe validates itself. Inside a Graph, ask for the rules: ->validate('carousel').
 * beta() switches to the rules of the carousel of local businesses, products and events:
 * https://developers.google.com/search/docs/appearance/structured-data/carousels-beta
 */
final class Carousel extends ListRecipe
{
    public const PROFILE = 'carousel';

    private bool $beta = false;

    public function beta(bool $beta = true): static
    {
        $this->beta = $beta;

        return $this;
    }

    protected function profile(): string
    {
        return $this->beta ? 'carousel-beta' : self::PROFILE;
    }

    protected static function contract(): string
    {
        return HasCarousel::class;
    }
}
