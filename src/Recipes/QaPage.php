<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Recipes;

use DateTimeInterface;
use ElePHPant\StructuredData\Contracts\HasQaPage;
use ElePHPant\StructuredData\Node;
use ElePHPant\StructuredData\Recipes\Concerns\Breadcrumbs;
use ElePHPant\StructuredData\Recipes\Concerns\Videos;
use ElePHPant\StructuredData\Schema;
use Stringable;

/**
 * Question and answers: https://developers.google.com/search/docs/appearance/structured-data/qapage
 *
 * One question per page, where users can send answers. Every setter describes the question; acceptedAnswer() and
 * suggestedAnswer() add answers. answerCount() counts all the answers, also the ones on other pages.
 *
 * @extends Recipe<Schema\QAPage>
 */
final class QaPage extends Recipe
{
    use Breadcrumbs;
    use Videos;

    public const PROFILE = 'qa-page';

    /**
     * The short form of the question, such as its title.
     */
    public function question(string|Stringable|null $title): static
    {
        return $this->ask('name', $title);
    }

    /**
     * The full text of the question.
     */
    public function text(string|Stringable|null $text): static
    {
        return $this->ask('text', $text);
    }

    public function answerCount(int|float|string|null $answers): static
    {
        return $this->ask('answerCount', $answers);
    }

    public function upvoteCount(int|float|string|null $votes): static
    {
        return $this->ask('upvoteCount', $votes);
    }

    public function commentCount(int|float|string|null $comments): static
    {
        return $this->ask('commentCount', $comments);
    }

    public function datePublished(DateTimeInterface|Stringable|string|null $date): static
    {
        return $this->ask('datePublished', $date);
    }

    public function dateModified(DateTimeInterface|Stringable|string|null $date): static
    {
        return $this->ask('dateModified', $date);
    }

    public function image(string|Node|Stringable|null $image): static
    {
        return $this->ask('image', $image);
    }

    /**
     * @param object|array<array-key, mixed>|null $video
     */
    public function video(object|array|null $video): static
    {
        return $this->ask('video', self::videoNode('video', $video));
    }

    /**
     * For machine generated questions, such as "TrainedAlgorithmicMediaDigitalSource".
     */
    public function digitalSourceType(?string $type): static
    {
        return $this->ask('digitalSourceType', Commerce::term($type));
    }

    /**
     * Who asked.
     *
     * @param string|object|null $name
     * @param string|null $url the profile page of the author
     */
    public function author(string|object|null $name = null, ?string $url = null): static
    {
        return $this->ask('author', Posts::author($name, $url));
    }

    /**
     * Call it once per comment on the question.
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
        return $this->answerWith('comment', Posts::comment(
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
     * An answer the site accepted, such as the one the asker chose or the best voted; call it once per answer.
     *
     * @param string|object|null $author
     * @param array<array-key, mixed>|null $comments see Posts::comment()
     * @param object|array<array-key, mixed>|null $video
     */
    #[Repeatable]
    public function acceptedAnswer(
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
    ): static {
        return $this->answerWith('acceptedAnswer', Posts::answer(
            $text,
            $upvotes,
            $url,
            $datePublished,
            $author,
            $authorUrl,
            $comments,
            $image,
            $video,
            $dateModified,
            $digitalSourceType,
            $commentCount,
        ));
    }

    /**
     * Any other answer; call it once per answer.
     *
     * @param string|object|null $author
     * @param array<array-key, mixed>|null $comments see Posts::comment()
     * @param object|array<array-key, mixed>|null $video
     */
    #[Repeatable]
    public function suggestedAnswer(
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
    ): static {
        return $this->answerWith('suggestedAnswer', Posts::answer(
            $text,
            $upvotes,
            $url,
            $datePublished,
            $author,
            $authorUrl,
            $comments,
            $image,
            $video,
            $dateModified,
            $digitalSourceType,
            $commentCount,
        ));
    }

    protected static function contract(): string
    {
        return HasQaPage::class;
    }

    protected function createNode(): Node
    {
        return Schema::qAPage();
    }

    private function ask(string $property, mixed $value): static
    {
        if ($value === null || $value === '') {
            return $this;
        }

        $this->questionNode()->set($property, $value);

        return $this;
    }

    private function answerWith(string $property, ?Node $answer): static
    {
        if ($answer === null) {
            return $this;
        }

        $question = $this->questionNode();
        $current = $question->get($property);
        $question->set($property, match (true) {
            $current === null => $answer,
            is_array($current) => [...$current, $answer],
            default => [$current, $answer],
        });

        return $this;
    }

    private function questionNode(): Node
    {
        $question = $this->node->get('mainEntity');

        if (! $question instanceof Node) {
            $question = Schema::question();
            $this->put('mainEntity', $question);
        }

        return $question;
    }
}
