<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Recipes;

use ElePHPant\StructuredData\Contracts\HasLocalBusiness;
use ElePHPant\StructuredData\Node;
use ElePHPant\StructuredData\Schema;

/**
 * Local business: https://developers.google.com/search/docs/appearance/structured-data/local-business
 *
 * Give the most specific type with type(): "Dentist", "Store", "HairSalon". For a restaurant there is
 * StructuredData::restaurant().
 *
 * @extends BusinessRecipe<Schema\LocalBusiness>
 */
final class LocalBusiness extends BusinessRecipe
{
    protected static function contract(): string
    {
        return HasLocalBusiness::class;
    }

    protected function createNode(): Node
    {
        return Schema::localBusiness();
    }
}
