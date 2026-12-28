<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Recipes;

use ElePHPant\StructuredData\Contracts\HasLocalBusiness;
use ElePHPant\StructuredData\Contracts\HasOrganization;
use ElePHPant\StructuredData\Contracts\HasPerson;
use ElePHPant\StructuredData\Contracts\HasRestaurant;
use ElePHPant\StructuredData\Contracts\HasService;
use ElePHPant\StructuredData\Node;
use ElePHPant\StructuredData\Recipes\Concerns\Breadcrumbs;
use ElePHPant\StructuredData\Recipes\Concerns\Images;
use ElePHPant\StructuredData\Recipes\Concerns\Names;
use ElePHPant\StructuredData\Recipes\Concerns\Offers;
use ElePHPant\StructuredData\Recipes\Concerns\Ratings;
use ElePHPant\StructuredData\Recipes\Concerns\Reviews;
use ElePHPant\StructuredData\Schema;
use ElePHPant\StructuredData\Schema\Contracts\OrganizationContract;
use ElePHPant\StructuredData\Schema\Contracts\PersonContract;
use InvalidArgumentException;
use Stringable;

/**
 * Service: https://schema.org/Service
 *
 * Google has no rich result for a service; the markup only tells what the page offers. A business with a physical
 * address also wants StructuredData::localBusiness().
 *
 * @extends Recipe<Schema\Service>
 */
final class Service extends Recipe
{
    use Breadcrumbs;
    use Images;
    use Names;
    use Offers;
    use Ratings;
    use Reviews;

    public const PROFILE = 'service';

    /**
     * The kind of service, such as "Web design".
     */
    public function serviceType(string|Stringable|null $type): static
    {
        return $this->put('serviceType', $type);
    }

    public function category(string|Stringable|null $category): static
    {
        return $this->put('category', $category);
    }

    /**
     * Who provides the service.
     *
     * @param string|object|null $name the name of an organization, or a node, a reference, a recipe or a model
     * @param string|null $url only with a name
     */
    public function provider(string|object|null $name = null, ?string $url = null): static
    {
        $this->links('provider');

        if (is_object($name)) {
            if ($url !== null) {
                throw new InvalidArgumentException('provider() takes "url" only with a name.');
            }

            $provider = $this->resolveEntity('provider', $name, [
                HasLocalBusiness::class => LocalBusiness::class,
                HasRestaurant::class => Restaurant::class,
                HasOrganization::class => Organization::class,
                HasPerson::class => Person::class,
            ], [OrganizationContract::class, PersonContract::class]);
        } else {
            $provider = self::filled(Schema::organization(), ['name' => $name, 'url' => $url]);
        }

        return $this->put('provider', $provider);
    }

    /**
     * Where the service is offered: names of cities, states or countries, or nodes such as Schema::city().
     */
    public function areaServed(string|Node|Stringable|null ...$areas): static
    {
        return $this->append('areaServed', ...$areas);
    }

    protected static function contract(): string
    {
        return HasService::class;
    }

    protected function createNode(): Node
    {
        return Schema::service();
    }
}
