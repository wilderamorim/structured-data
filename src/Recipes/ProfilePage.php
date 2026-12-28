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
use ElePHPant\StructuredData\Schema\Contracts\OrganizationContract;
use ElePHPant\StructuredData\Schema\Contracts\PersonContract;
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

        return $this->put('mainEntity', $entity === null ? null : $this->resolveEntity('mainEntity', $entity, [
            HasPerson::class => Person::class,
            HasOrganization::class => Organization::class,
        ], [OrganizationContract::class, PersonContract::class]));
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
