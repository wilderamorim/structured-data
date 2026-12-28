<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Recipes;

use BackedEnum;
use DateTimeInterface;
use ElePHPant\StructuredData\Node;
use ElePHPant\StructuredData\Reference;
use ElePHPant\StructuredData\Schema;
use Stringable;

/**
 * The nested nodes of the commerce recipes, for when a recipe method is not enough.
 *
 * Every builder leaves out null and '', keeps 0 and false, never fills in a value such as a currency, and returns
 * null when nothing is given.
 *
 * priceSpecification() is for you to call; the other builders are internal.
 */
final class Commerce
{
    /**
     * The schema.org URL of an enumeration member: "InStock" gives "https://schema.org/InStock". A value with a "/"
     * is kept.
     *
     * @internal
     */
    public static function term(string|BackedEnum|null $value): ?string
    {
        $value = $value instanceof BackedEnum ? (string) $value->value : (string) $value;

        if ($value === '') {
            return null;
        }

        return str_contains($value, '/') ? $value : 'https://schema.org/' . $value;
    }

    /**
     * @param list<string|BackedEnum|null>|string|BackedEnum|null $values
     *
     * @return list<string>|string|null
     *
     * @internal
     */
    public static function terms(array|string|BackedEnum|null $values): array|string|null
    {
        if (! is_array($values)) {
            return self::term($values);
        }

        $terms = array_values(array_filter(array_map(self::term(...), $values), static fn(?string $term): bool => $term !== null));

        return count($terms) > 1 ? $terms : $terms[0] ?? null;
    }

    /**
     * @internal
     */
    public static function rating(
        int|float|string|null $ratingValue = null,
        int|float|string|null $bestRating = null,
        int|float|string|null $worstRating = null,
    ): ?Schema\Rating {
        return self::filled(Schema::rating(), ['ratingValue' => $ratingValue, 'bestRating' => $bestRating, 'worstRating' => $worstRating]);
    }

    /**
     * @internal
     */
    public static function aggregateRating(
        int|float|string|null $ratingValue = null,
        int|float|string|null $ratingCount = null,
        int|float|string|null $reviewCount = null,
        int|float|string|null $bestRating = null,
        int|float|string|null $worstRating = null,
    ): ?Schema\AggregateRating {
        return self::filled(Schema::aggregateRating(), [
            'ratingValue' => $ratingValue,
            'ratingCount' => $ratingCount,
            'reviewCount' => $reviewCount,
            'bestRating' => $bestRating,
            'worstRating' => $worstRating,
        ]);
    }

    /**
     * The pros or cons of an editorial review, in order.
     *
     * @param array<array-key, string|Stringable|null>|null $statements
     *
     * @internal
     */
    public static function notes(?array $statements): ?Schema\ItemList
    {
        $items = [];

        foreach ($statements ?? [] as $statement) {
            $statement = (string) $statement;

            if ($statement !== '') {
                $items[] = Schema::listItem()->set('position', count($items) + 1)->set('name', $statement);
            }
        }

        return $items === [] ? null : Schema::itemList()->set('itemListElement', $items);
    }

    /**
     * @internal
     */
    public static function monetaryAmount(
        int|float|string|null $value = null,
        ?string $currency = null,
        int|float|string|null $minValue = null,
        int|float|string|null $maxValue = null,
    ): ?Schema\MonetaryAmount {
        return self::filled(Schema::monetaryAmount(), [
            'value' => $value,
            'minValue' => $minValue,
            'maxValue' => $maxValue,
            'currency' => $currency,
        ]);
    }

    /**
     * @internal
     */
    public static function quantity(
        int|float|string|null $minValue = null,
        int|float|string|null $maxValue = null,
        int|float|string|null $value = null,
        ?string $unitCode = null,
    ): ?Schema\QuantitativeValue {
        return self::filled(Schema::quantitativeValue(), [
            'value' => $value,
            'minValue' => $minValue,
            'maxValue' => $maxValue,
            'unitCode' => $unitCode,
        ]);
    }

    /**
     * A price for offer(..., priceSpecification:): a list price, a member price, points or a unit price.
     *
     * @param string|null $priceType "StrikethroughPrice" for the price before a sale
     * @param list<string>|string|null $memberTier ids of the member tiers the price is for
     */
    public static function priceSpecification(
        int|float|string|null $price = null,
        ?string $priceCurrency = null,
        ?string $priceType = null,
        array|string|null $memberTier = null,
        int|float|string|null $points = null,
        ?Node $referenceQuantity = null,
        DateTimeInterface|Stringable|string|null $validFrom = null,
        DateTimeInterface|Stringable|string|null $validThrough = null,
    ): ?Schema\UnitPriceSpecification {
        $tiers = [];

        foreach ((array) $memberTier as $id) {
            if ($id !== '') {
                $tiers[] = Schema::memberProgramTier()->id($id);
            }
        }

        return self::filled(Schema::unitPriceSpecification(), [
            'priceType' => self::term($priceType),
            'price' => $price,
            'priceCurrency' => $priceCurrency,
            'membershipPointsEarned' => $points,
            'validForMemberTier' => count($tiers) > 1 ? $tiers : $tiers[0] ?? null,
            'referenceQuantity' => $referenceQuantity,
            'validFrom' => $validFrom,
            'validThrough' => $validThrough,
        ]);
    }

    /**
     * How one offer ships, for offer(..., shipping:). Times are in days.
     *
     * @param int|float|string|null $rate the cost of shipping, 0 when free
     * @param string|null $currency of the rate, the same as the offer's
     * @param string|null $addressCountry ISO 3166-1 alpha-2 code of the destination
     * @param string|Reference|null $service id of the shipping policy of the business, instead of the details
     *
     * @internal
     */
    public static function shippingDetails(
        int|float|string|null $rate = null,
        ?string $currency = null,
        ?string $addressCountry = null,
        ?string $addressRegion = null,
        ?string $postalCode = null,
        int|float|string|null $minHandlingDays = null,
        int|float|string|null $maxHandlingDays = null,
        int|float|string|null $minTransitDays = null,
        int|float|string|null $maxTransitDays = null,
        string|Reference|null $service = null,
    ): ?Schema\OfferShippingDetails {
        $days = static function (int|float|string|null $min, int|float|string|null $max): ?Schema\QuantitativeValue {
            $given = ($min !== null && $min !== '') || ($max !== null && $max !== '');

            return $given ? self::quantity($min, $max, unitCode: 'DAY') : null;
        };

        return self::filled(Schema::offerShippingDetails(), [
            'hasShippingService' => is_string($service) ? ($service === '' ? null : new Reference($service)) : $service,
            'shippingRate' => $rate === null || $rate === '' ? null : self::monetaryAmount($rate, $currency),
            'shippingDestination' => self::filled(Schema::definedRegion(), [
                'addressCountry' => $addressCountry,
                'addressRegion' => $addressRegion,
                'postalCode' => $postalCode,
            ]),
            'deliveryTime' => self::filled(Schema::shippingDeliveryTime(), [
                'handlingTime' => $days($minHandlingDays, $maxHandlingDays),
                'transitTime' => $days($minTransitDays, $maxTransitDays),
            ]),
        ]);
    }

    /**
     * @template N of Node
     *
     * @param N $node
     * @param array<string, mixed> $properties
     *
     * @return N|null
     *
     * @internal
     */
    public static function filled(Node $node, array $properties): ?Node
    {
        $filled = false;

        foreach ($properties as $name => $value) {
            $node->set($name, $value);
            $filled = $filled || $node->has($name);
        }

        return $filled ? $node : null;
    }
}
