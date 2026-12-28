<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Recipes\Concerns;

use BackedEnum;
use DateTimeInterface;
use ElePHPant\StructuredData\Contracts\HasMerchantReturnPolicy;
use ElePHPant\StructuredData\Node;
use ElePHPant\StructuredData\Recipes\Commerce;
use ElePHPant\StructuredData\Recipes\MerchantReturnPolicy;
use ElePHPant\StructuredData\Recipes\Repeatable;
use ElePHPant\StructuredData\Reference;
use ElePHPant\StructuredData\Schema;
use ElePHPant\StructuredData\Schema\Contracts\MerchantReturnPolicyContract;
use InvalidArgumentException;
use ReflectionMethod;
use ReflectionParameter;
use Stringable;

/**
 * offer(): call it once per offer. The currency is never filled in.
 */
trait Offers
{
    /**
     * @param int|float|string|object|null $price 0 for something free, or an Offer node or a reference
     * @param string|null $priceCurrency ISO 4217 code, such as "BRL"
     * @param string|BackedEnum|null $availability such as "InStock"
     * @param DateTimeInterface|Stringable|string|null $priceValidUntil a string has to be ISO 8601
     * @param string|BackedEnum|null $itemCondition such as "NewCondition"
     * @param int|float|string|null $listPrice the price before a sale, shown struck through
     * @param Node|list<Node|null>|null $priceSpecification see Commerce::priceSpecification()
     * @param object|array<array-key, mixed>|null $shipping the arguments of Commerce::shippingDetails(), a node or a
     *                                                      reference, or a list of them
     * @param object|array<array-key, mixed>|null $returns a return policy recipe, node, reference, model or array
     */
    #[Repeatable(scalarItems: false)]
    public function offer(
        int|float|string|object|null $price = null,
        ?string $priceCurrency = null,
        string|BackedEnum|null $availability = null,
        ?string $url = null,
        DateTimeInterface|Stringable|string|null $priceValidUntil = null,
        string|BackedEnum|null $itemCondition = null,
        int|float|string|null $listPrice = null,
        Node|array|null $priceSpecification = null,
        object|array|null $shipping = null,
        object|array|null $returns = null,
        DateTimeInterface|Stringable|string|null $validFrom = null,
        DateTimeInterface|Stringable|string|null $validThrough = null,
    ): static {
        if ($price instanceof Node || $price instanceof Reference) {
            $others = [
                $priceCurrency, $availability, $url, $priceValidUntil, $itemCondition, $listPrice, $priceSpecification, $shipping,
                $returns, $validFrom, $validThrough,
            ];

            if (array_filter($others, static fn(mixed $value): bool => $value !== null) !== []) {
                throw new InvalidArgumentException('offer() takes a node or a reference alone.');
            }

            return $this->append('offers', $price);
        }

        if (is_object($price)) {
            throw new InvalidArgumentException('offer() takes a price, a node or a reference.');
        }

        $specifications = array_values(array_filter(is_array($priceSpecification) ? $priceSpecification : [$priceSpecification]));

        if ($listPrice !== null && $listPrice !== '') {
            $specifications[] = Commerce::priceSpecification($listPrice, $priceCurrency, 'StrikethroughPrice');
        }

        return $this->append('offers', Commerce::filled(Schema::offer(), [
            'url' => $url,
            'itemCondition' => Commerce::term($itemCondition),
            'availability' => Commerce::term($availability),
            'price' => $price,
            'priceCurrency' => $priceCurrency,
            'priceValidUntil' => $priceValidUntil,
            'validFrom' => $validFrom,
            'validThrough' => $validThrough,
            'priceSpecification' => count($specifications) > 1 ? $specifications : $specifications[0] ?? null,
            'shippingDetails' => $this->shippingDetailsOf($shipping),
            'hasMerchantReturnPolicy' => $this->returnPolicyOf($returns),
        ]));
    }

    /**
     * @param object|array<array-key, mixed>|null $shipping
     */
    private function shippingDetailsOf(object|array|null $shipping): mixed
    {
        if ($shipping === null || $shipping === []) {
            return null;
        }

        if (is_array($shipping)) {
            if (array_is_list($shipping)) {
                return array_map(fn(mixed $item): mixed => is_array($item) || is_object($item) ? $this->shippingDetailsOf($item) : null, $shipping);
            }

            $builder = new ReflectionMethod(Commerce::class, 'shippingDetails');
            $names = array_map(static fn(ReflectionParameter $parameter): string => $parameter->getName(), $builder->getParameters());
            $unknown = array_diff(array_keys($shipping), $names);

            if ($unknown !== []) {
                throw new InvalidArgumentException(sprintf('Unknown key "%s" in "shipping".', implode('", "', $unknown)));
            }

            return $builder->invokeArgs(null, $shipping);
        }

        if ($shipping instanceof Node || $shipping instanceof Reference) {
            return $shipping;
        }

        throw new InvalidArgumentException('"shipping" takes an array, a node or a reference.');
    }

    /**
     * @param object|array<array-key, mixed>|null $policy
     */
    private function returnPolicyOf(object|array|null $policy): ?object
    {
        if (is_array($policy)) {
            $policy = $policy === [] ? null : MerchantReturnPolicy::from($policy);
        }

        return $policy === null ? null : $this->resolveEntity('returns', $policy, [
            HasMerchantReturnPolicy::class => MerchantReturnPolicy::class,
        ], [MerchantReturnPolicyContract::class]);
    }
}
