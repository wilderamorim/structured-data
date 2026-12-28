<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Recipes;

use DateTimeInterface;
use ElePHPant\StructuredData\Contracts\HasOrganization;
use ElePHPant\StructuredData\Contracts\HasPerson;
use ElePHPant\StructuredData\Contracts\HasProfilePage;
use ElePHPant\StructuredData\Node;
use ElePHPant\StructuredData\Recipes\Concerns\Breadcrumbs;
use ElePHPant\StructuredData\Recipes\Concerns\Names;
use ElePHPant\StructuredData\Reference;
use ElePHPant\StructuredData\Schema;
use InvalidArgumentException;
use Stringable;

/**
 * ProfilePage: https://developers.google.com/search/docs/appearance/structured-data/profile-page
 *
 * @extends Recipe<Schema\ProfilePage>
 */
final class ProfilePage extends Recipe
{
    use Breadcrumbs;
    use Names;

    public const PROFILE = 'profile-page';

    public function dateCreated(DateTimeInterface|Stringable|string|null $date): static
    {
        return $this->put('dateCreated', $date);
    }

    public function dateModified(DateTimeInterface|Stringable|string|null $date): static
    {
        return $this->put('dateModified', $date);
    }

    /**
     * Who the profile is about.
     *
     * @param object|null $entity a person or organization: a node, a reference, a recipe or a model
     */
    public function mainEntity(?object $entity): static
    {
        $this->links('mainEntity');

        return $this->put('mainEntity', match (true) {
            $entity === null => null,
            $entity instanceof Node, $entity instanceof Recipe, $entity instanceof Reference => $this->entity($entity),
            $entity instanceof HasPerson => $this->entity(Person::from($entity)),
            $entity instanceof HasOrganization => $this->entity(Organization::from($entity)),
            default => throw new InvalidArgumentException(sprintf(
                'mainEntity() does not take %s; implement %s or %s.',
                get_debug_type($entity),
                HasPerson::class,
                HasOrganization::class,
            )),
        });
    }

    protected static function contract(): string
    {
        return HasProfilePage::class;
    }

    protected function createNode(): Node
    {
        return Schema::profilePage();
    }
}
