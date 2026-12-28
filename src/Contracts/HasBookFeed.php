<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Contracts;

/**
 * An object, such as a model, that can describe itself as a feed of books.
 */
interface HasBookFeed
{
    /**
     * @return array<string, mixed> indexed by the method names of Recipes\BookFeed
     */
    public function toBookFeed(): array;
}
