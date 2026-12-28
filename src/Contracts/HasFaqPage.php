<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Contracts;

/**
 * An object, such as a model, that can describe itself as a page of frequently asked questions.
 */
interface HasFaqPage
{
    /**
     * @return array<string, mixed> indexed by the method names of Recipes\FaqPage
     */
    public function toFaqPage(): array;
}
