<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Recipes;

use BackedEnum;
use DateTimeInterface;
use ElePHPant\StructuredData\Contracts\HasEvent;
use ElePHPant\StructuredData\Contracts\HasLocalBusiness;
use ElePHPant\StructuredData\Contracts\HasOrganization;
use ElePHPant\StructuredData\Contracts\HasPerson;
use ElePHPant\StructuredData\Contracts\HasRestaurant;
use ElePHPant\StructuredData\GenericNode;
use ElePHPant\StructuredData\Node;
use ElePHPant\StructuredData\Recipes\Concerns\Breadcrumbs;
use ElePHPant\StructuredData\Recipes\Concerns\Images;
use ElePHPant\StructuredData\Recipes\Concerns\Names;
use ElePHPant\StructuredData\Recipes\Concerns\Offers;
use ElePHPant\StructuredData\Recipes\Concerns\Subtype;
use ElePHPant\StructuredData\Schema;
use ElePHPant\StructuredData\Schema\Contracts\OrganizationContract;
use ElePHPant\StructuredData\Schema\Contracts\PersonContract;
use ElePHPant\StructuredData\Schema\Contracts\PlaceContract;
use InvalidArgumentException;
use Stringable;

/**
 * Event: https://developers.google.com/search/docs/appearance/structured-data/event
 *
 * For events in a physical place; Google does not show online-only events. Call type() for "MusicEvent" and others,
 * and offer() once per kind of ticket, with 0 for a free one. A date without a known time is "2027-01-10".
 *
 * @extends Recipe<Schema\Event>
 */
final class Event extends Recipe
{
    use Breadcrumbs;
    use Images;
    use Names;
    use Offers;
    use Subtype;

    public const PROFILE = 'event';

    public function startDate(DateTimeInterface|Stringable|string|null $date): static
    {
        return $this->put('startDate', $date);
    }

    public function endDate(DateTimeInterface|Stringable|string|null $date): static
    {
        return $this->put('endDate', $date);
    }

    /**
     * The dates a rescheduled event had before; eventStatus() then has to be "EventRescheduled".
     */
    public function previousStartDate(DateTimeInterface|Stringable|string|null ...$dates): static
    {
        return $this->append('previousStartDate', ...$dates);
    }

    /**
     * @param string|BackedEnum|null $status "EventScheduled", "EventCancelled", "EventPostponed" or "EventRescheduled"
     */
    public function eventStatus(string|BackedEnum|null $status): static
    {
        return $this->put('eventStatus', Commerce::term($status));
    }

    /**
     * Where the event happens: the name of the venue and its address.
     *
     * @param string|object|null $name the name of the venue, or a Place node, a reference, a local business recipe or
     *                                 a model
     * @param string|null $addressCountry ISO 3166-1 alpha-2 code
     */
    public function location(
        string|object|null $name = null,
        ?string $streetAddress = null,
        ?string $addressLocality = null,
        ?string $addressRegion = null,
        ?string $postalCode = null,
        ?string $addressCountry = null,
    ): static {
        $this->links('location');

        if (is_object($name)) {
            if ($streetAddress !== null || $addressLocality !== null || $addressRegion !== null || $postalCode !== null || $addressCountry !== null) {
                throw new InvalidArgumentException('location() takes an object alone.');
            }

            // A virtual location is not a Place; it is rendered and reported as lacking an address.
            if ($name instanceof Schema\VirtualLocation) {
                return $this->put('location', $name);
            }

            return $this->put('location', $this->resolveEntity('location', $name, [
                HasLocalBusiness::class => LocalBusiness::class,
                HasRestaurant::class => Restaurant::class,
            ], [PlaceContract::class]));
        }

        return $this->put('location', self::filled(Schema::place(), [
            'name' => $name,
            'address' => self::filled(Schema::postalAddress(), [
                'streetAddress' => $streetAddress,
                'addressLocality' => $addressLocality,
                'addressRegion' => $addressRegion,
                'postalCode' => $postalCode,
                'addressCountry' => $addressCountry,
            ]),
        ]));
    }

    /**
     * Call it once per performer.
     *
     * @param string|object|null $name the name, or a node, a reference, a recipe or a model
     * @param string|null $type only with a name: "Person" (the default) or "PerformingGroup" for a band
     */
    #[Repeatable]
    public function performer(string|object|null $name = null, ?string $type = null): static
    {
        $this->links('performer');

        if (is_object($name)) {
            if ($type !== null) {
                throw new InvalidArgumentException('performer() takes "type" only with a name.');
            }

            return $this->append('performer', $this->resolveEntity('performer', $name, [
                HasPerson::class => Person::class,
                HasOrganization::class => Organization::class,
            ], [PersonContract::class, OrganizationContract::class]));
        }

        $performer = $type === null || $type === '' ? Schema::person() : GenericNode::of($type);

        return $this->append('performer', self::filled($performer, ['name' => $name]));
    }

    /**
     * Who hosts the event; call it once per organizer.
     *
     * @param string|object|null $name the name of an organization, or a node, a reference, a recipe or a model
     * @param string|null $url only with a name
     */
    #[Repeatable]
    public function organizer(string|object|null $name = null, ?string $url = null): static
    {
        $this->links('organizer');

        if (is_object($name)) {
            if ($url !== null) {
                throw new InvalidArgumentException('organizer() takes "url" only with a name.');
            }

            return $this->append('organizer', $this->resolveEntity('organizer', $name, [
                HasOrganization::class => Organization::class,
                HasPerson::class => Person::class,
                HasLocalBusiness::class => LocalBusiness::class,
                HasRestaurant::class => Restaurant::class,
            ], [OrganizationContract::class, PersonContract::class]));
        }

        return $this->append('organizer', self::filled(Schema::organization(), ['name' => $name, 'url' => $url]));
    }

    protected static function contract(): string
    {
        return HasEvent::class;
    }

    protected function createNode(): Node
    {
        return Schema::event();
    }
}
