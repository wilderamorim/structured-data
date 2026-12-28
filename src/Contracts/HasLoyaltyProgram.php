<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Contracts;

/**
 * An object, such as a model, that can describe itself as a loyalty program.
 */
interface HasLoyaltyProgram
{
    /**
     * @return array<string, mixed> indexed by the method names of Recipes\LoyaltyProgram
     */
    public function toLoyaltyProgram(): array;
}
