<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Recipes\Concerns;

use ElePHPant\StructuredData\Contracts\HasOrganization;
use ElePHPant\StructuredData\Contracts\HasPerson;
use ElePHPant\StructuredData\Node;
use ElePHPant\StructuredData\Recipes\Organization;
use ElePHPant\StructuredData\Recipes\Person;
use ElePHPant\StructuredData\Recipes\Repeatable;
use ElePHPant\StructuredData\Reference;
use ElePHPant\StructuredData\Schema;
use ElePHPant\StructuredData\Schema\Contracts\OrganizationContract;
use ElePHPant\StructuredData\Schema\Contracts\PersonContract;
use InvalidArgumentException;

/**
 * author(): call it once per author. A name makes a Person; for an organization give a node or recipe.
 */
trait Authors
{
    /**
     * @param string|object|null $name the name, or a node, a reference, a recipe or an object with HasPerson or
     *                                 HasOrganization
     * @param string|null $url the page that identifies the author, only with a name
     * @param string|null $jobTitle only with a name
     */
    #[Repeatable]
    public function author(string|object|null $name = null, ?string $url = null, ?string $jobTitle = null): static
    {
        $this->links('author');

        if (is_object($name)) {
            if ($url !== null || $jobTitle !== null) {
                throw new InvalidArgumentException('author() takes "url" and "jobTitle" only with a name.');
            }

            $author = $this->resolveEntity('author', $name, [
                HasPerson::class => Person::class,
                HasOrganization::class => Organization::class,
            ], [OrganizationContract::class, PersonContract::class]);
        } else {
            $author = self::filled(Schema::person(), ['name' => $name, 'url' => $url, 'jobTitle' => $jobTitle]);
        }

        return $this->append('author', $author);
    }
}
