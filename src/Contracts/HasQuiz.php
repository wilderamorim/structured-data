<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Contracts;

/**
 * An object, such as a model, that can describe itself as a quiz.
 */
interface HasQuiz
{
    /**
     * @return array<string, mixed> indexed by the method names of Recipes\Quiz
     */
    public function toQuiz(): array;
}
