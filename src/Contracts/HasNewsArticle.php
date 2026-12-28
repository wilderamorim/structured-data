<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Contracts;

/**
 * An object, such as a model, that can describe itself as a news article.
 */
interface HasNewsArticle
{
    /**
     * @return array<string, mixed> indexed by the method names of Recipes\NewsArticle
     */
    public function toNewsArticle(): array;
}
