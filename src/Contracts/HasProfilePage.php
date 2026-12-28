<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Contracts;

/**
 * An object, such as a model, that can describe itself as a profile page.
 */
interface HasProfilePage
{
    /**
     * @return array<string, mixed> indexed by the method names of Recipes\ProfilePage
     */
    public function toProfilePage(): array;
}
