<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Recipes;

use ElePHPant\StructuredData\Contracts\HasMathSolver;
use ElePHPant\StructuredData\Node;
use ElePHPant\StructuredData\Recipes\Concerns\Breadcrumbs;
use ElePHPant\StructuredData\Recipes\Concerns\Names;
use ElePHPant\StructuredData\Schema;
use Stringable;

/**
 * Math solver: https://developers.google.com/search/docs/appearance/structured-data/math-solvers
 *
 * For the home page of the solver. It is a MathSolver and a LearningResource of type "Math solver".
 *
 * @extends Recipe<Schema\MathSolver>
 */
final class MathSolver extends Recipe
{
    use Breadcrumbs;
    use Names;

    public const PROFILE = 'math-solver';

    /**
     * The privacy policy of the site.
     */
    public function usageInfo(string|Stringable|null $url): static
    {
        return $this->put('usageInfo', $url);
    }

    /**
     * The languages the solver takes, such as "en".
     */
    public function language(string|Stringable|null ...$languages): static
    {
        return $this->append('inLanguage', ...$languages);
    }

    /**
     * The problem types solved, when the page also has HowTo markup.
     */
    public function assesses(string|Stringable|null ...$problemTypes): static
    {
        return $this->append('assesses', ...$problemTypes);
    }

    /**
     * Where Google sends an expression; call it once per address.
     *
     * @param string|null $target the URL with "{math_expression_string}" where the expression goes
     * @param string|list<string>|null $problemType such as "Polynomial Equation"
     */
    #[Repeatable]
    public function solve(?string $target = null, string|array|null $problemType = null): static
    {
        if (($target ?? '') === '') {
            $target = null;
        }

        if ($target === null && ($problemType === null || $problemType === '' || $problemType === [])) {
            return $this;
        }

        // The second property is the fixed annotation that names the placeholder of the target.
        return $this->append('potentialAction', Schema::solveMathAction()
            ->set('target', $target)
            ->set('mathExpression-input', 'required name=math_expression_string')
            ->set('eduQuestionType', $problemType));
    }

    protected static function contract(): string
    {
        return HasMathSolver::class;
    }

    protected function createNode(): Node
    {
        // Both values are fixed by the page.
        return Schema::mathSolver()->addType('LearningResource')->set('learningResourceType', 'Math solver');
    }
}
