<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Contracts;

/**
 * An object, such as a model, that can describe itself as a list of courses.
 */
interface HasCourseList
{
    /**
     * @return array<string, mixed> indexed by the method names of Recipes\CourseList
     */
    public function toCourseList(): array;
}
