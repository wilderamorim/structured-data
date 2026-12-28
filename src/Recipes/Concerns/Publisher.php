<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Recipes\Concerns;

use ElePHPant\StructuredData\Contracts\HasOrganization;
use ElePHPant\StructuredData\Contracts\HasPerson;
use ElePHPant\StructuredData\Node;
use ElePHPant\StructuredData\Recipes\Organization;
use ElePHPant\StructuredData\Recipes\Person;
use ElePHPant\StructuredData\Reference;
use ElePHPant\StructuredData\Schema;
use ElePHPant\StructuredData\Schema\Contracts\OrganizationContract;
use ElePHPant\StructuredData\Schema\Contracts\PersonContract;
use InvalidArgumentException;

/**
 * publisher(): an organization given by its name, or an organization or person as a node, recipe or model.
 */
trait Publisher
{
    /**
     * @param string|object|null $name the name, or a node, a reference, a recipe or an object with HasOrganization or HasPerson
     * @param string|null $url only with a name
     * @param string|null $logo only with a name
     */
    public function publisher(string|object|null $name = null, ?string $url = null, ?string $logo = null): static
    {
        $this->links('publisher');

        if (is_object($name)) {
            if ($url !== null || $logo !== null) {
                throw new InvalidArgumentException('publisher() takes "url" and "logo" only with a name.');
            }

            $publisher = $this->resolveEntity('publisher', $name, [
                HasOrganization::class => Organization::class,
                HasPerson::class => Person::class,
            ], [OrganizationContract::class, PersonContract::class]);
        } else {
            $publisher = self::filled(Schema::organization(), ['name' => $name, 'url' => $url, 'logo' => $logo]);
        }

        return $this->put('publisher', $publisher);
    }
}
