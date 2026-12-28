<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Recipes;

use ElePHPant\StructuredData\Contracts\HasBreadcrumb;
use ElePHPant\StructuredData\Node;
use ElePHPant\StructuredData\Schema;
use InvalidArgumentException;
use Stringable;

/**
 * BreadcrumbList: https://developers.google.com/search/docs/appearance/structured-data/breadcrumb
 *
 * @extends Recipe<Schema\BreadcrumbList>
 */
final class Breadcrumb extends Recipe
{
    public const PROFILE = 'breadcrumb';

    private int $count = 0;

    /**
     * Adds one step; its position is the order of the calls.
     */
    #[Repeatable]
    public function item(string|Stringable|null $name = null, string|Stringable|null $url = null): static
    {
        $item = self::filled(Schema::listItem(), ['name' => $name, 'item' => $url]);

        if ($item === null) {
            return $this;
        }

        $items = $this->node->get('itemListElement');
        $items = is_array($items) ? $items : [];
        $items[] = Schema::listItem()
            ->set('position', ++$this->count)
            ->set('name', $name)
            ->set('item', $url);

        return $this->put('itemListElement', $items);
    }

    /**
     * @param array<array-key, string|Stringable|null>|null $trail names and URLs in order, the current page last
     *                                                             with null
     */
    public function trail(?array $trail): static
    {
        // A list would turn positions into names and names into URLs.
        if ($trail !== null && $trail !== [] && array_is_list($trail)) {
            throw new InvalidArgumentException('A breadcrumb trail is name => url, the current page as name => null.');
        }

        foreach ($trail ?? [] as $name => $url) {
            $this->item((string) $name, $url);
        }

        return $this;
    }

    protected static function contract(): string
    {
        return HasBreadcrumb::class;
    }

    protected function createNode(): Node
    {
        return Schema::breadcrumbList();
    }
}
