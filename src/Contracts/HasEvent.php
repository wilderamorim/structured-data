<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Contracts;

/**
 * An object, such as a model, that can describe itself as an event.
 */
interface HasEvent
{
    /**
     * @return array<string, mixed> indexed by the method names of Recipes\Event
     */
    public function toEvent(): array;
}
