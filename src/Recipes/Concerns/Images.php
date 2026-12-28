<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Recipes\Concerns;

use ElePHPant\StructuredData\Node;
use Stringable;

/**
 * image(): URLs or ImageObject nodes.
 */
trait Images
{
    public function image(string|Node|Stringable|null ...$images): static
    {
        return $this->append('image', ...$images);
    }
}
