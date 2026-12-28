<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Recipes;

use DateTimeInterface;
use ElePHPant\StructuredData\Contracts\HasOrganization;
use ElePHPant\StructuredData\Contracts\HasPerson;
use ElePHPant\StructuredData\Node;
use ElePHPant\StructuredData\Recipes\Concerns\Videos;
use ElePHPant\StructuredData\Reference;
use ElePHPant\StructuredData\Schema;
use InvalidArgumentException;
use ReflectionMethod;
use ReflectionParameter;
use Stringable;

/**
 * The answers and comments of question pages and forums.
 *
 * Like Commerce, every builder leaves out null and '', never fills in a value, and returns null when nothing is given.
 * An author is a name, a node, a reference, a person or organization recipe, or a model. A comment in a list is a
 * text, a node, or an array with the parameter names of comment().
 *
 * @internal
 */
final class Posts
{
    use Videos;

    /**
     * @param string|object|null $author
     */
    public static function author(string|object|null $author = null, ?string $url = null): Node|Reference|null
    {
        if (! is_object($author)) {
            return self::filled(Schema::person(), ['name' => $author, 'url' => $url]);
        }

        if ($url !== null) {
            throw new InvalidArgumentException('An author object takes no "url".');
        }

        return match (true) {
            $author instanceof Node, $author instanceof Reference => $author,
            $author instanceof Person, $author instanceof Organization => $author->node(),
            $author instanceof HasPerson => Person::from($author)->node(),
            $author instanceof HasOrganization => Organization::from($author)->node(),
            default => throw new InvalidArgumentException(sprintf('%s is not an author.', get_debug_type($author))),
        };
    }

    /**
     * @param int|float|string|null $upvotes the votes up minus the votes down
     * @param array<array-key, mixed>|null $comments
     * @param object|array<array-key, mixed>|null $video
     * @param string|null $digitalSourceType for machine generated content: "TrainedAlgorithmicMediaDigitalSource" or
     *                                       "AlgorithmicMediaDigitalSource"
     */
    public static function answer(
        ?string $text = null,
        int|float|string|null $upvotes = null,
        ?string $url = null,
        DateTimeInterface|Stringable|string|null $datePublished = null,
        string|object|null $author = null,
        ?string $authorUrl = null,
        ?array $comments = null,
        ?string $image = null,
        object|array|null $video = null,
        DateTimeInterface|Stringable|string|null $dateModified = null,
        ?string $digitalSourceType = null,
        int|float|string|null $commentCount = null,
    ): ?Schema\Answer {
        return self::filled(Schema::answer(), [
            'text' => $text,
            'image' => $image,
            'video' => self::videoNode('answer', $video),
            'upvoteCount' => $upvotes,
            'url' => $url,
            'datePublished' => $datePublished,
            'dateModified' => $dateModified,
            'digitalSourceType' => Commerce::term($digitalSourceType),
            'author' => self::author($author, $authorUrl),
            'commentCount' => $commentCount,
            'comment' => self::comments($comments),
        ]);
    }

    /**
     * @param array<array-key, mixed>|null $replies
     * @param object|array<array-key, mixed>|null $video
     * @param int|float|string|null $likes written as an interaction counter
     * @param string|null $creativeWorkStatus "Deleted" for a removed comment kept for the thread
     */
    public static function comment(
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
    ): ?Schema\Comment {
        $likes = $likes === '' ? null : $likes;

        return self::filled(Schema::comment(), [
            'text' => $text,
            'image' => $image,
            'video' => self::videoNode('comment', $video),
            'url' => $url,
            'datePublished' => $datePublished,
            'dateModified' => $dateModified,
            'digitalSourceType' => Commerce::term($digitalSourceType),
            'creativeWorkStatus' => $creativeWorkStatus,
            'author' => self::author($author, $authorUrl),
            'upvoteCount' => $upvotes,
            'interactionStatistic' => $likes === null ? null : Schema::interactionCounter()
                ->set('interactionType', 'https://schema.org/LikeAction')
                ->set('userInteractionCount', $likes),
            'commentCount' => $commentCount,
            'comment' => self::comments($replies),
        ]);
    }

    /**
     * @param array<array-key, mixed>|null $comments
     *
     * @return Node|list<Node>|null
     */
    private static function comments(?array $comments): Node|array|null
    {
        $nodes = [];

        foreach ($comments ?? [] as $comment) {
            if (is_array($comment)) {
                $builder = new ReflectionMethod(self::class, 'comment');
                $names = array_map(static fn(ReflectionParameter $parameter): string => $parameter->getName(), $builder->getParameters());
                $unknown = array_diff(array_keys($comment), $names);

                if ($unknown !== []) {
                    throw new InvalidArgumentException(sprintf('Unknown key "%s" in a comment.', implode('", "', $unknown)));
                }

                $comment = $builder->invokeArgs(null, $comment);
            } elseif (is_string($comment)) {
                $comment = self::comment($comment);
            }

            if ($comment === null) {
                continue;
            }

            if (! $comment instanceof Node) {
                throw new InvalidArgumentException('A comment is a text, an array or a node.');
            }

            $nodes[] = $comment;
        }

        return count($nodes) > 1 ? $nodes : $nodes[0] ?? null;
    }

    /**
     * @template N of Node
     *
     * @param N $node
     * @param array<string, mixed> $properties
     *
     * @return N|null
     */
    private static function filled(Node $node, array $properties): ?Node
    {
        $filled = false;

        foreach ($properties as $name => $value) {
            $node->set($name, $value);
            $filled = $filled || $node->has($name);
        }

        return $filled ? $node : null;
    }
}
