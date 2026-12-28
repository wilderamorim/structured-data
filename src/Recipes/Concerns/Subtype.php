<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Recipes\Concerns;

/**
 * type(): the more specific schema.org type of what is described.
 */
trait Subtype
{
    /**
     * Replaces the type with a more specific one, such as "Dentist". Several types make a list. The id that url()
     * gives does not change.
     */
    public function type(?string ...$types): static
    {
        $this->node->replaceTypes(...array_values(array_map(strval(...), $types)));

        return $this;
    }
}
