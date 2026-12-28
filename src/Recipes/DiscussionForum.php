<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Recipes;

use DateTimeInterface;
use ElePHPant\StructuredData\Contracts\HasDiscussionForum;
use ElePHPant\StructuredData\Node;
use ElePHPant\StructuredData\Recipes\Concerns\Authors;
use ElePHPant\StructuredData\Recipes\Concerns\Breadcrumbs;
use ElePHPant\StructuredData\Recipes\Concerns\Images;
use ElePHPant\StructuredData\Recipes\Concerns\InteractionStatistics;
use ElePHPant\StructuredData\Recipes\Concerns\Subtype;
use ElePHPant\StructuredData\Recipes\Concerns\Videos;
use ElePHPant\StructuredData\Schema;
use Stringable;

/**
 * Forum post: https://developers.google.com/search/docs/appearance/structured-data/discussion-forum
 *
 * For what users wrote, with its comments in the order of the page. type('SocialMediaPosting') for social media.
 *
 * @extends Recipe<Schema\DiscussionForumPosting>
 */
final class DiscussionForum extends Recipe
{
    use Authors;
    use Breadcrumbs;
    use Images;
    use InteractionStatistics;
    use Subtype;
    use Videos;

    public const PROFILE = 'discussion-forum';

    /**
     * The title of the post, only when it has one of its own.
     */
    public function headline(string|Stringable|null $headline): static
    {
        return $this->put('headline', $headline);
    }

    public function text(string|Stringable|null $text): static
    {
        return $this->put('text', $text);
    }

    public function datePublished(DateTimeInterface|Stringable|string|null $date): static
    {
        return $this->put('datePublished', $date);
    }

    public function dateModified(DateTimeInterface|Stringable|string|null $date): static
    {
        return $this->put('dateModified', $date);
    }

    /**
     * @param object|array<array-key, mixed>|null $video
     */
    public function video(object|array|null $video): static
    {
        return $this->put('video', self::videoNode('video', $video));
    }

    /**
     * Call it once per comment, in the order of the page.
     *
     * @param string|object|null $author
     * @param array<array-key, mixed>|null $replies each one a text or an array with the parameters of this method
     * @param object|array<array-key, mixed>|null $video
     */
    #[Repeatable]
    public function comment(
        ?string $text = null,
        string|object|null $author = null,
        DateTimeInterface|Stringable|string|null $datePublished = null,
        ?string $url = null,
        ?string $image = null,
        object|array|null $video = null,
        ?array $replies = null,
        int|float|string|null $likes = null,
        int|float|string|null $upvotes = null,
        ?string $authorUrl = null,
        ?string $creativeWorkStatus = null,
        DateTimeInterface|Stringable|string|null $dateModified = null,
        ?string $digitalSourceType = null,
        int|float|string|null $commentCount = null,
    ): static {
        return $this->append('comment', Posts::comment(
            $text,
            $author,
            $datePublished,
            $url,
            $image,
            $video,
            $replies,
            $likes,
            $upvotes,
            $authorUrl,
            $creativeWorkStatus,
            $dateModified,
            $digitalSourceType,
            $commentCount,
        ));
    }

    /**
     * All the comments, also the ones not marked up.
     */
    public function commentCount(int|float|string|null $comments): static
    {
        return $this->put('commentCount', $comments);
    }

    /**
     * "Deleted" for a removed post kept for the thread.
     */
    public function creativeWorkStatus(?string $status): static
    {
        return $this->put('creativeWorkStatus', $status);
    }

    /**
     * The part of the site the post is in: its address or a node.
     */
    public function isPartOf(string|Node|Stringable|null $section): static
    {
        return $this->put('isPartOf', $section);
    }

    /**
     * What the post shares, such as a WebPage or a quoted Comment node.
     */
    public function sharedContent(?Node $content): static
    {
        return $this->put('sharedContent', $content);
    }

    public function mainEntityOfPage(string|Stringable|null $url): static
    {
        return $this->put('mainEntityOfPage', $url);
    }

    public function digitalSourceType(?string $type): static
    {
        return $this->put('digitalSourceType', Commerce::term($type));
    }

    protected function profile(): string
    {
        $types = (array) ($this->node->toArray()['@type'] ?? []);

        return in_array('DiscussionForumPosting', $types, true) ? self::PROFILE : 'social-media-posting';
    }

    protected static function contract(): string
    {
        return HasDiscussionForum::class;
    }

    protected function createNode(): Node
    {
        return Schema::discussionForumPosting();
    }
}
