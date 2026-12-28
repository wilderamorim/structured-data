<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Recipes;

use ElePHPant\StructuredData\Contracts\HasBlogPost;
use ElePHPant\StructuredData\Node;
use ElePHPant\StructuredData\Schema;

/**
 * BlogPosting.
 *
 * @extends ArticleRecipe<Schema\BlogPosting>
 */
final class BlogPost extends ArticleRecipe
{
    protected static function contract(): string
    {
        return HasBlogPost::class;
    }

    protected function createNode(): Node
    {
        return Schema::blogPosting();
    }
}
