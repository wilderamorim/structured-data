<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Contracts;

/**
 * An object, such as a model, that can describe itself as a article.
 */
interface HasArticle
{
    /**
     * @return array<string, mixed> indexed by the method names of Recipes\Article
     */
    public function toArticle(): array;
}
