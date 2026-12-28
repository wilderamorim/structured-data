<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Recipes;

use ElePHPant\StructuredData\Contracts\HasCourse;
use ElePHPant\StructuredData\Contracts\HasEvent;
use ElePHPant\StructuredData\Contracts\HasLocalBusiness;
use ElePHPant\StructuredData\Contracts\HasMovie;
use ElePHPant\StructuredData\Contracts\HasProduct;
use ElePHPant\StructuredData\Contracts\HasRecipe;
use ElePHPant\StructuredData\Contracts\HasRestaurant;
use ElePHPant\StructuredData\Node;
use ElePHPant\StructuredData\Recipes\Concerns\Breadcrumbs;
use ElePHPant\StructuredData\Recipes\Concerns\Names;
use ElePHPant\StructuredData\Reference;
use ElePHPant\StructuredData\Schema;
use InvalidArgumentException;
use Stringable;

/**
 * An ItemList: a summary page gives the address of each item, an all-in-one page gives the items themselves. The
 * position is the order of the calls.
 *
 * @extends Recipe<Schema\ItemList>
 */
abstract class ListRecipe extends Recipe
{
    use Breadcrumbs;
    use Names;

    private const MODELS = [
        HasRecipe::class => CookingRecipe::class,
        HasMovie::class => Movie::class,
        HasCourse::class => Course::class,
        HasRestaurant::class => Restaurant::class,
        HasLocalBusiness::class => LocalBusiness::class,
        HasProduct::class => Product::class,
        HasEvent::class => Event::class,
    ];

    private int $count = 0;

    /**
     * Each one is the URL of a page, or the item itself: a node, a recipe or a model. Items of a list have to be of
     * one type.
     *
     * @throws InvalidArgumentException for anything else
     */
    public function items(mixed ...$items): static
    {
        foreach ($items as $item) {
            if ($item === null || $item === '') {
                continue;
            }

            $entry = Schema::listItem()->set('position', $this->count + 1);

            if ($item instanceof Node || $item instanceof Reference || $item instanceof Recipe) {
                // Kept inside the list: what the item mentions stays with it.
                $entry->set('item', $item instanceof Recipe ? $item->node() : $item);
            } elseif (is_string($item) || ($item instanceof Stringable && ! $this->isModel($item))) {
                $entry->set('url', (string) $item);
            } elseif (is_object($item) && $this->isModel($item)) {
                $entry->set('item', $this->model($item)->node());
            } else {
                throw new InvalidArgumentException(sprintf('items() does not take %s.', get_debug_type($item)));
            }

            $this->count++;
            $this->append('itemListElement', $entry);
        }

        return $this;
    }

    protected function createNode(): Node
    {
        return Schema::itemList();
    }

    private function isModel(object $item): bool
    {
        foreach (self::MODELS as $contract => $recipe) {
            if ($item instanceof $contract) {
                return true;
            }
        }

        return false;
    }

    /**
     * @return Recipe<covariant Node>
     */
    private function model(object $item): Recipe
    {
        foreach (self::MODELS as $contract => $recipe) {
            if ($item instanceof $contract) {
                return $recipe::from($item);
            }
        }

        throw new InvalidArgumentException(sprintf('items() does not take %s.', get_debug_type($item)));
    }
}
