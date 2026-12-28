<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Contracts;

/**
 * An object, such as a model, that can describe itself as a product group.
 */
interface HasProductGroup
{
    /**
     * @return array<string, mixed> indexed by the method names of Recipes\ProductGroup
     */
    public function toProductGroup(): array;
}
