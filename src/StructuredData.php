<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData;

/**
 * The recipes: one entry point for each kind of page.
 *
 * For any other schema.org type, use Schema.
 */
final class StructuredData
{

    /**
     * @param array<array-key, mixed>|object|null $data see Recipe::from()
     */
    public static function breadcrumb(array|object|null $data = null): Recipes\Breadcrumb
    {
        return Recipes\Breadcrumb::from($data);
    }

    /**
     * @param array<array-key, mixed>|object|null $data see Recipe::from()
     */
    public static function organization(array|object|null $data = null): Recipes\Organization
    {
        return Recipes\Organization::from($data);
    }

    /**
     * @param array<array-key, mixed>|object|null $data see Recipe::from()
     */
    public static function person(array|object|null $data = null): Recipes\Person
    {
        return Recipes\Person::from($data);
    }
}
