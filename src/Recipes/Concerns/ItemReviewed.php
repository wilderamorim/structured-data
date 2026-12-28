<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Recipes\Concerns;

use ElePHPant\StructuredData\GenericNode;
use ElePHPant\StructuredData\Node;
use ElePHPant\StructuredData\Recipes\Commerce;
use ElePHPant\StructuredData\Recipes\Recipe;
use ElePHPant\StructuredData\Reference;
use InvalidArgumentException;

/**
 * itemReviewed() of a review or rating that stands on its own.
 */
trait ItemReviewed
{
    /**
     * @param string|object|null $name the name of the item, or a node, a reference or a recipe
     * @param string|null $type its schema.org type, such as "Restaurant" or "Movie"; only with a name
     * @param string|null $image only with a name
     */
    public function itemReviewed(string|object|null $name = null, ?string $type = null, ?string $image = null): static
    {
        $this->links('itemReviewed');

        if (is_object($name)) {
            if ($type !== null || $image !== null) {
                throw new InvalidArgumentException('itemReviewed() takes an object alone.');
            }

            if (! $name instanceof Node && ! $name instanceof Reference && ! $name instanceof Recipe) {
                throw new InvalidArgumentException('itemReviewed() takes a name, a node, a reference or a recipe.');
            }

            return $this->put('itemReviewed', $this->entity($name));
        }

        // Without a type the node stays untyped, which validate() reports: none is guessed.
        $node = $type === null || $type === '' ? new GenericNode() : GenericNode::of($type);

        return $this->put('itemReviewed', Commerce::filled($node, ['name' => $name, 'image' => $image]));
    }
}
