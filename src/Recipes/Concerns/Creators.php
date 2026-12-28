<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Recipes\Concerns;

use ElePHPant\StructuredData\Contracts\HasOrganization;
use ElePHPant\StructuredData\Contracts\HasPerson;
use ElePHPant\StructuredData\Recipes\Organization;
use ElePHPant\StructuredData\Recipes\Person;
use ElePHPant\StructuredData\Recipes\Repeatable;
use ElePHPant\StructuredData\Schema;
use ElePHPant\StructuredData\Schema\Contracts\OrganizationContract;
use ElePHPant\StructuredData\Schema\Contracts\PersonContract;
use InvalidArgumentException;

/**
 * creator(): call it once per creator. A name makes a Person; for an organization give a node or recipe.
 */
trait Creators
{
    /**
     * @param string|object|null $name the name of a person, or a node, a reference, a recipe or an object with
     *                                 HasPerson or HasOrganization
     * @param string|null $url the page of the person, only with a name
     */
    #[Repeatable]
    public function creator(string|object|null $name = null, ?string $url = null): static
    {
        $this->links('creator');

        if (is_object($name)) {
            if ($url !== null) {
                throw new InvalidArgumentException('creator() takes "url" only with a name.');
            }

            return $this->append('creator', $this->resolveEntity('creator', $name, [
                HasPerson::class => Person::class,
                HasOrganization::class => Organization::class,
            ], [OrganizationContract::class, PersonContract::class]));
        }

        return $this->append('creator', self::filled(Schema::person(), ['name' => $name, 'url' => $url]));
    }
}
