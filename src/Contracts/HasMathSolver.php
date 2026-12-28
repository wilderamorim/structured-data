<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Contracts;

/**
 * An object, such as a model, that can describe itself as a math solver.
 */
interface HasMathSolver
{
    /**
     * @return array<string, mixed> indexed by the method names of Recipes\MathSolver
     */
    public function toMathSolver(): array;
}
