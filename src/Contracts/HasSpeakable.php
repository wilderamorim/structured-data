<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Contracts;

/**
 * An object, such as a model, that can describe itself as a page with parts to be read aloud.
 */
interface HasSpeakable
{
    /**
     * @return array<string, mixed> indexed by the method names of Recipes\Speakable
     */
    public function toSpeakable(): array;
}
