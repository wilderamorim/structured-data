<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Contracts;

/**
 * An object, such as a model, that can describe itself as a blog post.
 */
interface HasBlogPost
{
    /**
     * @return array<string, mixed> indexed by the method names of Recipes\BlogPost
     */
    public function toBlogPost(): array;
}
