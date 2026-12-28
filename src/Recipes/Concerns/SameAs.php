<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Recipes\Concerns;

use Stringable;

/**
 * sameAs(): pages on other sites about the same person or organization.
 */
trait SameAs
{
    public function sameAs(string|Stringable|null ...$urls): static
    {
        return $this->append('sameAs', ...$urls);
    }
}
