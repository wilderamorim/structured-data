<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Contracts;

/**
 * An object, such as a model, that can describe itself as a course.
 */
interface HasCourse
{
    /**
     * @return array<string, mixed> indexed by the method names of Recipes\Course
     */
    public function toCourse(): array;
}
