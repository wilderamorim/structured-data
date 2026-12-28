<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Contracts;

/**
 * An object, such as a model, that can describe itself as a organization.
 */
interface HasOrganization
{
    /**
     * @return array<string, mixed> indexed by the method names of Recipes\Organization
     */
    public function toOrganization(): array;
}
