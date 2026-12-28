<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Recipes;

use BackedEnum;
use DateTimeInterface;
use ElePHPant\StructuredData\Contracts\HasShippingPolicy;
use ElePHPant\StructuredData\Node;
use ElePHPant\StructuredData\Reference;
use ElePHPant\StructuredData\Schema;
use InvalidArgumentException;
use Stringable;

/**
 * Shipping policy (ShippingService): https://developers.google.com/search/docs/appearance/structured-data/shipping-policy
 *
 * Google reads the standard shipping of a business under its Organization (organization()->shippingPolicy()), and an
 * exception under the offer it applies to (the "shipping" argument of offer()).
 *
 * Times are in days.
 *
 * @extends Recipe<Schema\ShippingService>
 */
final class ShippingPolicy extends Recipe
{
    public const PROFILE = 'shipping-policy';

    public function name(string|Stringable|null $name): static
    {
        return $this->put('name', $name);
    }

    public function description(string|Stringable|null $description): static
    {
        return $this->put('description', $description);
    }

    /**
     * @param string|BackedEnum|null $type "FulfillmentTypeDelivery" or "FulfillmentTypeCollectionPoint"
     */
    public function fulfillmentType(string|BackedEnum|null $type): static
    {
        return $this->put('fulfillmentType', Commerce::term($type));
    }

    /**
     * From the order to the parcel leaving: a fixed number of days, or a range.
     *
     * @param string|null $cutoffTime ISO 8601 time, such as "14:30:00-07:00"
     * @param list<string|BackedEnum|null>|string|null $businessDays such as ["Monday", "Friday"]
     */
    public function handlingTime(
        int|float|string|null $minDays = null,
        int|float|string|null $maxDays = null,
        int|float|string|null $days = null,
        ?string $cutoffTime = null,
        array|string|null $businessDays = null,
    ): static {
        return $this->put('handlingTime', Commerce::filled(Schema::servicePeriod(), [
            'cutoffTime' => $cutoffTime,
            'duration' => self::days($minDays, $maxDays, $days),
            'businessDays' => Commerce::terms($businessDays),
        ]));
    }

    /**
     * The member tiers the policy is for, by the ids of their nodes.
     */
    public function validForMemberTier(string|Reference|null ...$tiers): static
    {
        return $this->append('validForMemberTier', ...array_map(
            static fn(string|Reference|null $tier): ?Reference => is_string($tier) ? ($tier === '' ? null : new Reference($tier)) : $tier,
            $tiers,
        ));
    }

    /**
     * The cost and time for one set of orders. Call it once per set.
     *
     * @param list<string|null>|string|null $addressCountry ISO 3166-1 alpha-2 codes of the destinations
     * @param list<string|null>|string|null $originCountry
     * @param string|null $currency of the order values and of the rate
     * @param int|float|string|null $rate the cost of shipping, 0 when free
     * @param int|float|string|null $orderPercentage a cost that is a fraction of the order value, between 0 and 1
     * @param string|null $weightUnit "KGM" or "LBR"
     * @param list<string|BackedEnum|null>|string|null $businessDays of the transit
     */
    #[Repeatable]
    public function condition(
        array|string|null $addressCountry = null,
        ?string $addressRegion = null,
        ?string $postalCode = null,
        array|string|null $originCountry = null,
        int|float|string|null $minOrderValue = null,
        int|float|string|null $maxOrderValue = null,
        ?string $currency = null,
        int|float|string|null $rate = null,
        int|float|string|null $maxRate = null,
        int|float|string|null $orderPercentage = null,
        int|float|string|null $weightPercentage = null,
        int|float|string|null $minTransitDays = null,
        int|float|string|null $maxTransitDays = null,
        int|float|string|null $transitDays = null,
        array|string|null $businessDays = null,
        ?bool $doesNotShip = null,
        int|float|string|null $minWeight = null,
        int|float|string|null $maxWeight = null,
        ?string $weightUnit = null,
        int|float|string|null $minItems = null,
        int|float|string|null $maxItems = null,
        DateTimeInterface|Stringable|string|null $validFrom = null,
        DateTimeInterface|Stringable|string|null $validThrough = null,
    ): static {
        if (self::range($rate, $maxRate) && self::range($orderPercentage, $weightPercentage)) {
            throw new InvalidArgumentException('condition() takes an amount (rate, maxRate) or a percentage, not both.');
        }

        $settings = Commerce::filled(Schema::shippingRateSettings(), [
            'orderPercentage' => $orderPercentage,
            'weightPercentage' => $weightPercentage,
        ]);

        return $this->append('shippingConditions', Commerce::filled(Schema::shippingConditions(), [
            'shippingDestination' => self::regions($addressCountry, $addressRegion, $postalCode),
            'shippingOrigin' => self::regions($originCountry),
            'weight' => self::range($minWeight, $maxWeight) ? Commerce::quantity($minWeight, $maxWeight, unitCode: $weightUnit) : null,
            'numItems' => Commerce::quantity($minItems, $maxItems),
            'orderValue' => self::range($minOrderValue, $maxOrderValue)
                ? Commerce::monetaryAmount(currency: $currency, minValue: $minOrderValue, maxValue: $maxOrderValue)
                : null,
            'doesNotShip' => $doesNotShip,
            'shippingRate' => $settings ?? (self::range($rate, $maxRate)
                ? Commerce::monetaryAmount($rate, $currency, maxValue: $maxRate)
                : null),
            'transitTime' => Commerce::filled(Schema::servicePeriod(), [
                'duration' => self::days($minTransitDays, $maxTransitDays, $transitDays),
                'businessDays' => Commerce::terms($businessDays),
            ]),
            'seasonalOverride' => Commerce::filled(Schema::openingHoursSpecification(), [
                'validFrom' => $validFrom,
                'validThrough' => $validThrough,
            ]),
        ]));
    }

    protected static function contract(): string
    {
        return HasShippingPolicy::class;
    }

    protected function createNode(): Node
    {
        return Schema::shippingService();
    }

    private static function days(
        int|float|string|null $min,
        int|float|string|null $max,
        int|float|string|null $value,
    ): ?Schema\QuantitativeValue {
        return self::range($min, $max) || self::range($value)
            ? Commerce::quantity($min, $max, $value, 'DAY')
            : null;
    }

    private static function range(int|float|string|null ...$values): bool
    {
        foreach ($values as $value) {
            if ($value !== null && $value !== '') {
                return true;
            }
        }

        return false;
    }

    /**
     * @param list<string|null>|string|null $countries
     *
     * @return list<Schema\DefinedRegion>|Schema\DefinedRegion|null
     */
    private static function regions(
        array|string|null $countries,
        ?string $region = null,
        ?string $postalCode = null,
    ): array|Schema\DefinedRegion|null {
        $regions = [];

        foreach (is_array($countries) ? $countries : [$countries] as $country) {
            $node = Commerce::filled(Schema::definedRegion(), [
                'addressCountry' => $country,
                'addressRegion' => $region,
                'postalCode' => $postalCode,
            ]);

            if ($node !== null) {
                $regions[] = $node;
            }
        }

        return count($regions) > 1 ? $regions : $regions[0] ?? null;
    }
}
