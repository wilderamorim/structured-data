<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Recipes;

use BackedEnum;
use DateTimeInterface;
use ElePHPant\StructuredData\Contracts\HasMerchantReturnPolicy;
use ElePHPant\StructuredData\Node;
use ElePHPant\StructuredData\Schema;
use Stringable;

/**
 * Return policy: https://developers.google.com/search/docs/appearance/structured-data/return-policy
 *
 * Google reads the standard policy of a business under its Organization (organization()->merchantReturnPolicy()),
 * and an exception under the offer it applies to (the "returns" argument of offer()).
 *
 * Enumeration values are accepted short, such as "FreeReturn".
 *
 * @extends Recipe<Schema\MerchantReturnPolicy>
 */
final class MerchantReturnPolicy extends Recipe
{
    public const PROFILE = 'merchant-return-policy';

    /**
     * Where the product is sold and returned from, as ISO 3166-1 alpha-2 codes.
     */
    public function applicableCountry(?string ...$countries): static
    {
        return $this->append('applicableCountry', ...$countries);
    }

    /**
     * Where the product is sent back to.
     */
    public function returnPolicyCountry(?string ...$countries): static
    {
        return $this->append('returnPolicyCountry', ...$countries);
    }

    /**
     * @param string|BackedEnum|null $category "MerchantReturnFiniteReturnWindow", "MerchantReturnUnlimitedWindow" or
     *                                         "MerchantReturnNotPermitted"
     */
    public function returnPolicyCategory(string|BackedEnum|null $category): static
    {
        return $this->put('returnPolicyCategory', Commerce::term($category));
    }

    public function merchantReturnDays(int|float|string|null $days): static
    {
        return $this->put('merchantReturnDays', $days);
    }

    /**
     * A finite window of this many days: the category and the days in one call. An empty value changes nothing.
     */
    public function returnWindow(int|float|string|null $days): static
    {
        if ($days === null || $days === '') {
            return $this;
        }

        return $this->returnPolicyCategory('MerchantReturnFiniteReturnWindow')->merchantReturnDays($days);
    }

    public function merchantReturnLink(string|Stringable|null $url): static
    {
        return $this->put('merchantReturnLink', $url);
    }

    public function itemCondition(string|BackedEnum|null ...$conditions): static
    {
        return $this->append('itemCondition', ...array_map(Commerce::term(...), $conditions));
    }

    public function returnMethod(string|BackedEnum|null ...$methods): static
    {
        return $this->append('returnMethod', ...array_map(Commerce::term(...), $methods));
    }

    /**
     * @param string|BackedEnum|null $fees "FreeReturn", "ReturnFeesCustomerResponsibility" or "ReturnShippingFees"
     */
    public function returnFees(string|BackedEnum|null $fees): static
    {
        return $this->put('returnFees', Commerce::term($fees));
    }

    /**
     * Only with the "ReturnShippingFees" fees.
     */
    public function returnShippingFeesAmount(int|float|string|null $value = null, ?string $currency = null): static
    {
        return $this->put('returnShippingFeesAmount', Commerce::monetaryAmount($value, $currency));
    }

    public function refundType(string|BackedEnum|null ...$types): static
    {
        return $this->append('refundType', ...array_map(Commerce::term(...), $types));
    }

    /**
     * @param int|float|string|null $value a percentage of the price, or an amount when a currency is given
     */
    public function restockingFee(int|float|string|null $value = null, ?string $currency = null): static
    {
        return $this->put('restockingFee', $currency === null || $currency === '' ? $value : Commerce::monetaryAmount($value, $currency));
    }

    public function returnLabelSource(string|BackedEnum|null $source): static
    {
        return $this->put('returnLabelSource', Commerce::term($source));
    }

    /**
     * Returns because the customer changed their mind.
     */
    public function customerRemorse(
        string|BackedEnum|null $fees = null,
        int|float|string|null $amount = null,
        ?string $currency = null,
        string|BackedEnum|null $labelSource = null,
    ): static {
        return $this->reason('customerRemorse', $fees, $amount, $currency, $labelSource);
    }

    /**
     * Returns of defective products.
     */
    public function itemDefect(
        string|BackedEnum|null $fees = null,
        int|float|string|null $amount = null,
        ?string $currency = null,
        string|BackedEnum|null $labelSource = null,
    ): static {
        return $this->reason('itemDefect', $fees, $amount, $currency, $labelSource);
    }

    /**
     * Another policy for a period, such as holidays. Call it once per period.
     */
    #[Repeatable]
    public function seasonalOverride(
        string|BackedEnum|null $returnPolicyCategory = null,
        DateTimeInterface|Stringable|string|null $startDate = null,
        DateTimeInterface|Stringable|string|null $endDate = null,
        int|float|string|null $merchantReturnDays = null,
    ): static {
        return $this->append('returnPolicySeasonalOverride', Commerce::filled(Schema::merchantReturnPolicySeasonalOverride(), [
            'returnPolicyCategory' => Commerce::term($returnPolicyCategory),
            'startDate' => $startDate,
            'endDate' => $endDate,
            'merchantReturnDays' => $merchantReturnDays,
        ]));
    }

    protected static function contract(): string
    {
        return HasMerchantReturnPolicy::class;
    }

    protected function createNode(): Node
    {
        return Schema::merchantReturnPolicy();
    }

    private function reason(
        string $prefix,
        string|BackedEnum|null $fees,
        int|float|string|null $amount,
        ?string $currency,
        string|BackedEnum|null $labelSource,
    ): static {
        $this->put($prefix . 'ReturnFees', Commerce::term($fees));
        $this->put($prefix . 'ReturnShippingFeesAmount', Commerce::monetaryAmount($amount, $currency));

        return $this->put($prefix . 'ReturnLabelSource', Commerce::term($labelSource));
    }
}
