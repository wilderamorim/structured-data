<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Recipes;

use ElePHPant\StructuredData\Contracts\HasBlogPosting;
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
        return HasBlogPosting::class;
    }

    protected function createNode(): Node
    {
        return Schema::blogPosting();
    }
}
