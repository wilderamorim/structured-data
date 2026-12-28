<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Contracts;

/**
 * An object, such as a model, that can describe itself as a question and its answers.
 */
interface HasQaPage
{
    /**
     * @return array<string, mixed> indexed by the method names of Recipes\QaPage
     */
    public function toQaPage(): array;
}
