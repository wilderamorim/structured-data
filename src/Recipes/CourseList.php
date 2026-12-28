<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Recipes;

use ElePHPant\StructuredData\Contracts\HasCourseList;

/**
 * Course list: https://developers.google.com/search/docs/appearance/structured-data/course
 *
 * At least three courses. items() takes the URLs of the course pages (summary page) or the courses (all-in-one).
 */
final class CourseList extends ListRecipe
{
    public const PROFILE = 'course-list';

    /**
     * A course described on this page; call it once per course.
     *
     * @param string|null $url the address of the course on this page, with its anchor
     * @param string|null $provider the name of the organization that offers it
     * @param string|null $providerSameAs the site of that organization
     */
    #[Repeatable]
    public function course(
        ?string $name = null,
        ?string $description = null,
        ?string $url = null,
        ?string $provider = null,
        ?string $providerSameAs = null,
    ): static {
        $course = Course::make()->name($name)->description($description)->url($url)
            ->provider($provider, sameAs: $providerSameAs)->node();
        // The address is part of the course, not the identifier of a node on its own.
        $course->id('');

        return $course->toArray() === ['@type' => 'Course'] ? $this : $this->items($course);
    }

    protected static function contract(): string
    {
        return HasCourseList::class;
    }
}
