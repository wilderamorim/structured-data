<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Contracts;

/**
 * An object, such as a model, that can describe itself as the licence and credit of an image.
 */
interface HasImageMetadata
{
    /**
     * @return array<string, mixed> indexed by the method names of Recipes\ImageMetadata
     */
    public function toImageMetadata(): array;
}
