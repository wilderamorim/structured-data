<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Recipes\Concerns;

use Stringable;

/**
 * name(), alternateName() and description().
 */
trait Names
{
    public function name(string|Stringable|null $name): static
    {
        return $this->put('name', $name);
    }

    public function alternateName(string|Stringable|null ...$names): static
    {
        return $this->append('alternateName', ...$names);
    }

    public function description(string|Stringable|null $description): static
    {
        return $this->put('description', $description);
    }
}
