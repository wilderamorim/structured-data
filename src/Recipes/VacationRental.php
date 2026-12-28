<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Recipes;

use ElePHPant\StructuredData\Contracts\HasVacationRental;
use ElePHPant\StructuredData\Node;
use ElePHPant\StructuredData\Recipes\Concerns\Breadcrumbs;
use ElePHPant\StructuredData\Recipes\Concerns\ContactDetails;
use ElePHPant\StructuredData\Recipes\Concerns\Images;
use ElePHPant\StructuredData\Recipes\Concerns\Names;
use ElePHPant\StructuredData\Recipes\Concerns\Ratings;
use ElePHPant\StructuredData\Recipes\Concerns\Reviews;
use ElePHPant\StructuredData\Schema;
use Stringable;

/**
 * Vacation rental: https://developers.google.com/search/docs/appearance/structured-data/vacation-rental
 *
 * Google only reads it from sites connected to Hotel Center. It asks for at least 8 photos and 5 decimal places in the
 * coordinates. occupancy(), roomType(), bed(), amenity() and the other room setters describe the place rented.
 *
 * @extends Recipe<Schema\VacationRental>
 */
final class VacationRental extends Recipe
{
    use Breadcrumbs;
    use ContactDetails;
    use Images;
    use Names;
    use Ratings;
    use Reviews;

    public const PROFILE = 'vacation-rental';

    /** Features described by a word; without one there is nothing to say. */
    private const TEXT_AMENITIES = ['internetType', 'parkingType', 'poolType', 'licenseNum'];

    /**
     * An identifier of the property that never changes, the same in every language.
     */
    public function identifier(string|int|Stringable|null $identifier): static
    {
        return $this->put('identifier', $identifier === null ? null : (string) $identifier);
    }

    /**
     * The kind of listing, such as "Apartment", "Cabin", "House" or "Villa".
     */
    public function additionalType(string|Stringable|null $type): static
    {
        return $this->put('additionalType', $type);
    }

    /**
     * The brand id registered in Hotel Center.
     */
    public function brand(string|Stringable|null $name): static
    {
        return $this->put('brand', self::filled(Schema::brand(), ['name' => $name]));
    }

    public function geo(int|float|string|null $latitude = null, int|float|string|null $longitude = null): static
    {
        return $this->put('latitude', $latitude)->put('longitude', $longitude);
    }

    /**
     * Such as "14:00:00-03:00".
     */
    public function checkinTime(string|Stringable|null $time): static
    {
        return $this->put('checkinTime', $time);
    }

    public function checkoutTime(string|Stringable|null $time): static
    {
        return $this->put('checkoutTime', $time);
    }

    /**
     * The languages the host speaks, such as "pt-BR".
     */
    public function knowsLanguage(string|Stringable|null ...$languages): static
    {
        return $this->append('knowsLanguage', ...$languages);
    }

    /**
     * The most guests that can stay.
     */
    public function occupancy(int|string|null $guests): static
    {
        return $this->place('occupancy', self::filled(Schema::quantitativeValue(), ['value' => $guests]));
    }

    /**
     * "EntirePlace", "PrivateRoom" or "SharedRoom".
     */
    public function roomType(string|Stringable|null $type): static
    {
        return $this->place('additionalType', $type);
    }

    /**
     * Call it once per kind of bed.
     *
     * @param string|null $type such as "King", "Queen", "Double" or "Single"
     * @param int|string|null $number how many beds of this kind
     */
    #[Repeatable]
    public function bed(?string $type = null, int|string|null $number = null): static
    {
        return $this->place('bed', self::filled(Schema::bedDetails(), ['numberOfBeds' => $number, 'typeOfBed' => $type]), add: true);
    }

    /**
     * A feature of the place, in English: "wifi", "pool", "kitchen", or one with a value such as
     * amenity('parkingType', 'Free'). A null value leaves the feature out, and so does "internetType", "parkingType",
     * "poolType" or "licenseNum" without a value.
     */
    #[Repeatable]
    public function amenity(?string $name = null, bool|int|float|string|null $value = true): static
    {
        if (func_num_args() < 2 && in_array($name, self::TEXT_AMENITIES, true)) {
            return $this;
        }

        if ($name === null || $name === '' || $value === null || $value === '') {
            return $this;
        }

        return $this->place('amenityFeature', Schema::locationFeatureSpecification()->set('name', $name)->set('value', $value), add: true);
    }

    /**
     * @param int|float|string|null $value
     * @param string|null $unitCode "MTK" or "SQM" for square meters, "FTK" or "SQFT" for square feet
     */
    public function floorSize(int|float|string|null $value = null, ?string $unitCode = null): static
    {
        if ($value === null || $value === '') {
            return $this;
        }

        return $this->place('floorSize', Commerce::quantity(value: $value, unitCode: $unitCode));
    }

    /**
     * Half bathrooms count as 0.5.
     */
    public function bathrooms(int|float|string|null $number): static
    {
        return $this->place('numberOfBathroomsTotal', $number);
    }

    public function bedrooms(int|string|null $number): static
    {
        return $this->place('numberOfBedrooms', $number);
    }

    public function rooms(int|string|null $number): static
    {
        return $this->place('numberOfRooms', $number);
    }

    protected static function contract(): string
    {
        return HasVacationRental::class;
    }

    protected function createNode(): Node
    {
        return Schema::vacationRental();
    }

    /**
     * Sets a property of the accommodation the rental contains, creating it for the first value.
     */
    private function place(string $property, mixed $value, bool $add = false): static
    {
        if ($value === null || $value === '') {
            return $this;
        }

        $place = $this->node->get('containsPlace');

        if (! $place instanceof Node) {
            $place = Schema::accommodation();
            $this->node->set('containsPlace', $place);
        }

        if ($add) {
            $items = $place->get($property);
            $value = is_array($items) ? [...$items, $value] : ($items === null ? $value : [$items, $value]);
        }

        $place->set($property, $value);

        return $this;
    }
}
