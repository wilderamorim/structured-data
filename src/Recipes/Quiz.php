<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Recipes;

use ElePHPant\StructuredData\Contracts\HasQuiz;
use ElePHPant\StructuredData\Node;
use ElePHPant\StructuredData\Recipes\Concerns\Breadcrumbs;
use ElePHPant\StructuredData\Recipes\Concerns\Names;
use ElePHPant\StructuredData\Schema;
use Stringable;

/**
 * Flashcards: https://developers.google.com/search/docs/appearance/structured-data/education-qa
 *
 * For a page with one question and answers from users, use StructuredData::qaPage().
 *
 * @extends Recipe<Schema\Quiz>
 */
final class Quiz extends Recipe
{
    use Breadcrumbs;
    use Names;

    public const PROFILE = 'quiz';

    /**
     * The concepts behind the questions.
     */
    public function about(string|Stringable|null ...$topics): static
    {
        return $this->append('about', ...array_map(
            static fn(string|Stringable|null $topic): ?Node => self::filled(Schema::thing(), ['name' => $topic]),
            array_values($topics),
        ));
    }

    /**
     * The field of study, such as "Biology".
     */
    public function educationalSubject(?string $subject): static
    {
        return $this->alignment('educationalSubject', $subject);
    }

    /**
     * The grade or standard, such as "Grade 7".
     */
    public function educationalLevel(?string $level): static
    {
        return $this->alignment('educationalLevel', $level);
    }

    /**
     * Call it once per card.
     */
    #[Repeatable]
    public function flashcard(?string $question = null, ?string $answer = null): static
    {
        if (($question ?? '') === '' && ($answer ?? '') === '') {
            return $this;
        }

        // "Flashcard" is the only type of question the page accepts.
        return $this->append('hasPart', Schema::question()
            ->set('eduQuestionType', 'Flashcard')
            ->set('text', $question)
            ->set('acceptedAnswer', self::filled(Schema::answer(), ['text' => $answer])));
    }

    protected static function contract(): string
    {
        return HasQuiz::class;
    }

    protected function createNode(): Node
    {
        return Schema::quiz();
    }

    private function alignment(string $type, ?string $name): static
    {
        return $this->append('educationalAlignment', ($name ?? '') === '' ? null : Schema::alignmentObject()
            ->set('alignmentType', $type)
            ->set('targetName', $name));
    }
}
