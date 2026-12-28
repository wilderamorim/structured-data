<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Recipes;

use DateTimeInterface;
use ElePHPant\StructuredData\Contracts\HasBookFeed;
use ElePHPant\StructuredData\Node;
use ElePHPant\StructuredData\Schema;
use InvalidArgumentException;
use LogicException;
use Stringable;

/**
 * Book actions feed: https://developers.google.com/search/docs/appearance/structured-data/book
 *
 * Limited access: Google only takes it from book providers it accepted. It is a file you host and submit, not markup
 * of a page, so it is written with toJson() and never as a script element. A feed holds either books or library
 * systems. The builders of editions, actions and branches are in Books.
 *
 * @extends Recipe<Schema\DataFeed>
 */
final class BookFeed extends Recipe
{
    public const PROFILE = 'book-feed';

    public function dateModified(DateTimeInterface|Stringable|string|null $date): static
    {
        return $this->put('dateModified', $date);
    }

    /**
     * A work and its editions; call it once per work. The id has to be stable and on a domain you own.
     *
     * @param string|object|list<string|object>|null $author a name, a node or a person or organization, or a list
     * @param list<array<array-key, mixed>|Node>|null $editions the arguments of Books::edition(), or nodes
     */
    #[Repeatable]
    public function book(
        ?string $id = null,
        ?string $name = null,
        ?string $url = null,
        string|object|array|null $author = null,
        ?array $editions = null,
        ?string $sameAs = null,
    ): static {
        $authors = array_values(array_filter(array_map(
            static fn(string|object|null $one): ?object => Posts::author($one),
            is_array($author) ? $author : [$author],
        )));
        $examples = array_values(array_filter(array_map(
            static fn(array|Node $edition): ?Node => $edition instanceof Node ? $edition : Books::invoke('edition', $edition),
            $editions ?? [],
        )));
        $book = self::filled(Schema::book(), [
            'url' => $url,
            'name' => $name,
            'author' => count($authors) > 1 ? $authors : $authors[0] ?? null,
            'sameAs' => $sameAs,
            'workExample' => Books::oneOrList($examples),
        ]);

        return $this->element($book, $id, Schema::book());
    }

    /**
     * A library system and its branches; call it once per system.
     *
     * @param string|null $type "public", "academic", "corporate", "government", "school" or "special"
     * @param list<array<array-key, mixed>|Node>|null $members the arguments of Books::branch(), or nodes
     */
    #[Repeatable]
    public function library(
        ?string $id = null,
        ?string $name = null,
        ?string $url = null,
        ?string $type = null,
        ?array $members = null,
    ): static {
        $branches = array_values(array_filter(array_map(
            static fn(array|Node $branch): ?Node => $branch instanceof Node ? $branch : Books::invoke('branch', $branch),
            $members ?? [],
        )));
        $system = self::filled(Schema::librarySystem(), [
            'name' => $name,
            'url' => $url,
            'additionalProperty' => ($type ?? '') === '' ? null : Schema::propertyValue()
                ->set('name', 'librarytype')
                ->set('value', $type),
            'member' => Books::oneOrList($branches),
        ]);

        return $this->element($system, $id, Schema::librarySystem());
    }

    /**
     * @throws LogicException always: a feed is not page markup
     */
    public function toScript(?string $nonce = null): string
    {
        throw new LogicException('A book feed is a file to submit to Google, not page markup: use toJson().');
    }

    protected static function contract(): string
    {
        return HasBookFeed::class;
    }

    protected function createNode(): Node
    {
        return Schema::dataFeed();
    }

    private function element(?Node $node, ?string $id, Node $empty): static
    {
        if (($id ?? '') !== '') {
            $node = ($node ?? $empty)->id((string) $id);
        }

        if ($node === null) {
            return $this;
        }

        $current = $this->node->get('dataFeedElement');
        $first = is_array($current) ? $current[0] : $current;

        if ($first instanceof Node && $first::class !== $node::class) {
            throw new InvalidArgumentException('A feed holds either books or library systems, never both.');
        }

        return $this->append('dataFeedElement', $node);
    }
}
