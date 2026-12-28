<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Recipes;

use ElePHPant\StructuredData\Contracts\HasArticle;
use ElePHPant\StructuredData\Node;
use ElePHPant\StructuredData\Schema;

/**
 * Article, for articles that are neither blog posts nor news.
 *
 * @extends ArticleRecipe<Schema\Article>
 */
final class Article extends ArticleRecipe
{
    protected static function contract(): string
    {
        return HasArticle::class;
    }

    protected function createNode(): Node
    {
        return Schema::article();
    }
}
