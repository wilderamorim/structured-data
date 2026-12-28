<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Recipes;

use ElePHPant\StructuredData\Contracts\HasCourse;
use ElePHPant\StructuredData\Contracts\HasOrganization;
use ElePHPant\StructuredData\Node;
use ElePHPant\StructuredData\Recipes\Concerns\Breadcrumbs;
use ElePHPant\StructuredData\Recipes\Concerns\Images;
use ElePHPant\StructuredData\Recipes\Concerns\Names;
use ElePHPant\StructuredData\Schema;
use ElePHPant\StructuredData\Schema\Contracts\OrganizationContract;
use InvalidArgumentException;

/**
 * One course, for the course list: https://developers.google.com/search/docs/appearance/structured-data/course
 *
 * Google shows the list only, so each course page goes with a StructuredData::courseList().
 *
 * @extends Recipe<Schema\Course>
 */
final class Course extends Recipe
{
    use Breadcrumbs;
    use Images;
    use Names;

    public const PROFILE = 'course';

    /**
     * Who publishes the course.
     *
     * @param string|object|null $name the name of the organization, or a node, a reference, a recipe or a model
     * @param string|null $url only with a name
     * @param string|null $sameAs only with a name
     */
    public function provider(string|object|null $name = null, ?string $url = null, ?string $sameAs = null): static
    {
        $this->links('provider');

        if (is_object($name)) {
            if ($url !== null || $sameAs !== null) {
                throw new InvalidArgumentException('provider() takes "url" and "sameAs" only with a name.');
            }

            return $this->put('provider', $this->resolveEntity('provider', $name, [
                HasOrganization::class => Organization::class,
            ], [OrganizationContract::class]));
        }

        return $this->put('provider', self::filled(Schema::organization(), [
            'name' => $name,
            'url' => $url,
            'sameAs' => $sameAs,
        ]));
    }

    protected static function contract(): string
    {
        return HasCourse::class;
    }

    protected function createNode(): Node
    {
        return Schema::course();
    }
}
