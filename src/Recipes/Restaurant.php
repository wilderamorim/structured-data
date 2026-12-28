<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Recipes;

use ElePHPant\StructuredData\Contracts\HasRestaurant;
use ElePHPant\StructuredData\Node;
use ElePHPant\StructuredData\Schema;
use Stringable;

/**
 * Restaurant: a local business that serves food. For a cafe or a bar, give its type with type().
 *
 * https://developers.google.com/search/docs/appearance/structured-data/local-business
 *
 * The restaurant carousel is limited to some providers; its rules are checked with validate('restaurant-carousel').
 *
 * @extends BusinessRecipe<Schema\Restaurant>
 */
final class Restaurant extends BusinessRecipe
{
    public function servesCuisine(string|Stringable|null ...$cuisines): static
    {
        return $this->append('servesCuisine', ...$cuisines);
    }

    /**
     * @param string|Stringable|null $menu the address of the menu
     */
    public function menu(string|Node|Stringable|null $menu): static
    {
        return $this->put('menu', $menu);
    }

    /**
     * @param bool|string|null $reservations true, false, or the address where a table is booked
     */
    public function acceptsReservations(bool|string|null $reservations): static
    {
        return $this->put('acceptsReservations', $reservations);
    }

    protected static function contract(): string
    {
        return HasRestaurant::class;
    }

    protected function createNode(): Node
    {
        return Schema::restaurant();
    }
}
