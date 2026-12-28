<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Contracts;

/**
 * An object, such as a model, that can describe itself as a shipping policy.
 */
interface HasShippingPolicy
{
    /**
     * @return array<string, mixed> indexed by the method names of Recipes\ShippingPolicy
     */
    public function toShippingPolicy(): array;
}
