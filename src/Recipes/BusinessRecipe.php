<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Recipes;

use BackedEnum;
use DateTimeInterface;
use ElePHPant\StructuredData\Contracts\HasLocalBusiness;
use ElePHPant\StructuredData\Contracts\HasRestaurant;
use ElePHPant\StructuredData\DateOnly;
use ElePHPant\StructuredData\Node;
use ElePHPant\StructuredData\Recipes\Concerns\Breadcrumbs;
use ElePHPant\StructuredData\Recipes\Concerns\CommercePolicies;
use ElePHPant\StructuredData\Recipes\Concerns\ContactDetails;
use ElePHPant\StructuredData\Recipes\Concerns\Images;
use ElePHPant\StructuredData\Recipes\Concerns\Names;
use ElePHPant\StructuredData\Recipes\Concerns\Ratings;
use ElePHPant\StructuredData\Recipes\Concerns\Reviews;
use ElePHPant\StructuredData\Recipes\Concerns\SameAs;
use ElePHPant\StructuredData\Recipes\Concerns\Subtype;
use ElePHPant\StructuredData\Schema;
use ElePHPant\StructuredData\Schema\Contracts\LocalBusinessContract;
use ElePHPant\StructuredData\Validation\Types;
use Stringable;

/**
 * Shared by local businesses and restaurants.
 *
 * Local business: https://developers.google.com/search/docs/appearance/structured-data/local-business
 *
 * Give the most specific type with type(): "Dentist", "Store", "HairSalon". For a restaurant there is
 * StructuredData::restaurant().
 *
 * aggregateRating() and review() are only for sites that collect reviews about other businesses: Google shows no
 * stars for a business that rates itself. Google asks for at least 5 decimal places in the coordinates.
 *
 * @template N of Node
 * @extends Recipe<N>
 */
abstract class BusinessRecipe extends Recipe
{
    use Breadcrumbs;
    use CommercePolicies;
    use ContactDetails;
    use Images;
    use Names;
    use Ratings;
    use Reviews;
    use SameAs;
    use Subtype;

    public const PROFILE = 'local-business';

    /**
     * @param string|Node|Stringable|null $logo a URL or an ImageObject
     */
    public function logo(string|Node|Stringable|null $logo): static
    {
        return $this->put('logo', $logo);
    }

    public function geo(int|float|string|null $latitude = null, int|float|string|null $longitude = null): static
    {
        return $this->put('geo', self::filled(Schema::geoCoordinates(), [
            'latitude' => $latitude,
            'longitude' => $longitude,
        ]));
    }

    /**
     * Such as "$$" or "R$ 20-50", shorter than 100 characters.
     */
    public function priceRange(string|Stringable|null $range): static
    {
        return $this->put('priceRange', $range);
    }

    /**
     * One set of opening hours; call it once per set. Hours past midnight stay in one set, as "18:00" to "03:00".
     *
     * @param string|BackedEnum|array<array-key, string|BackedEnum|null>|null $days such as "Monday" or a list of days
     * @param string|null $opens "HH:MM"
     * @param string|null $closes "HH:MM"
     * @param DateTimeInterface|Stringable|string|null $validFrom first day of seasonal hours
     * @param DateTimeInterface|Stringable|string|null $validThrough last day of seasonal hours
     */
    #[Repeatable]
    public function openingHours(
        string|BackedEnum|array|null $days = null,
        ?string $opens = null,
        ?string $closes = null,
        DateTimeInterface|Stringable|string|null $validFrom = null,
        DateTimeInterface|Stringable|string|null $validThrough = null,
    ): static {
        return $this->append('openingHoursSpecification', self::filled(Schema::openingHoursSpecification(), [
            'dayOfWeek' => self::days($days),
            'opens' => $opens,
            'closes' => $closes,
            'validFrom' => self::day($validFrom),
            'validThrough' => self::day($validThrough),
        ]));
    }

    /**
     * Open all day on these days; called without any, every day of the week.
     *
     * @param string|BackedEnum|array<array-key, string|BackedEnum|null>|null $days
     */
    public function open24Hours(string|BackedEnum|array|null $days = null): static
    {
        // An empty value from a model is not the same as no argument.
        if (func_num_args() === 0) {
            $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
        }

        return self::days($days) === null ? $this : $this->openingHours($days, '00:00', '23:59');
    }

    /**
     * Closed all day on these days, or between two dates.
     *
     * @param string|BackedEnum|array<array-key, string|BackedEnum|null>|null $days
     * @param DateTimeInterface|Stringable|string|null $validFrom
     * @param DateTimeInterface|Stringable|string|null $validThrough
     */
    #[Repeatable]
    public function closedOn(
        string|BackedEnum|array|null $days = null,
        DateTimeInterface|Stringable|string|null $validFrom = null,
        DateTimeInterface|Stringable|string|null $validThrough = null,
    ): static {
        if (self::days($days) === null && (string) self::day($validFrom) === '' && (string) self::day($validThrough) === '') {
            return $this;
        }

        return $this->openingHours($days, '00:00', '00:00', $validFrom, $validThrough);
    }

    /**
     * A department with its own hours or telephone, such as the pharmacy of a store. Name it with the store's name,
     * as in "Acme Pharmacy".
     *
     * @param object|array<array-key, mixed>|null ...$departments recipes, nodes, references, models or arrays
     */
    public function department(object|array|null ...$departments): static
    {
        // Not linked: a department stays inside its business, even with a URL of its own.
        foreach ($departments as $department) {
            $department = is_array($department) ? LocalBusiness::from($department) : $department;

            if ($department instanceof self && array_keys($department->node->toArray()) === ['@type']) {
                continue;
            }

            $this->append('department', $department === null ? null : $this->resolveEntity('department', $department, [
                HasLocalBusiness::class => LocalBusiness::class,
                HasRestaurant::class => Restaurant::class,
            ], [LocalBusinessContract::class]));
        }

        return $this;
    }

    protected function profile(): string
    {
        foreach (Types::of($this->node->toArray()) as $type) {
            if (Types::isA($type, 'FoodEstablishment')) {
                return 'food-establishment';
            }
        }

        return self::PROFILE;
    }

    /**
     * @param string|BackedEnum|array<array-key, string|BackedEnum|null>|null $days
     *
     * @return string|BackedEnum|list<string|BackedEnum>|null
     */
    private static function days(string|BackedEnum|array|null $days): string|BackedEnum|array|null
    {
        if (! is_array($days)) {
            return $days === '' ? null : $days;
        }

        $days = array_values(array_filter($days, static fn(mixed $day): bool => $day !== null && $day !== ''));

        return $days === [] ? null : $days;
    }

    /**
     * Opening hours take days without a time of day.
     */
    private static function day(DateTimeInterface|Stringable|string|null $date): Stringable|string|null
    {
        return $date instanceof DateTimeInterface ? DateOnly::from($date) : $date;
    }
}
