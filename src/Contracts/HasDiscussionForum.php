<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Contracts;

/**
 * An object, such as a model, that can describe itself as a forum post.
 */
interface HasDiscussionForum
{
    /**
     * @return array<string, mixed> indexed by the method names of Recipes\DiscussionForum
     */
    public function toDiscussionForum(): array;
}
