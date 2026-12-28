<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Recipes\Concerns;

use ElePHPant\StructuredData\Contracts\HasLoyaltyProgram;
use ElePHPant\StructuredData\Contracts\HasMerchantReturnPolicy;
use ElePHPant\StructuredData\Contracts\HasShippingPolicy;
use ElePHPant\StructuredData\Recipes\LoyaltyProgram;
use ElePHPant\StructuredData\Recipes\MerchantReturnPolicy;
use ElePHPant\StructuredData\Recipes\ShippingPolicy;
use ElePHPant\StructuredData\Schema\Contracts\MemberProgramContract;
use ElePHPant\StructuredData\Schema\Contracts\MerchantReturnPolicyContract;
use ElePHPant\StructuredData\Schema\Contracts\ShippingServiceContract;

/**
 * The return, shipping and loyalty policies of a business. Each takes recipes, nodes, references, models or arrays.
 */
trait CommercePolicies
{
    /**
     * @param object|array<array-key, mixed>|null ...$policies
     */
    public function merchantReturnPolicy(object|array|null ...$policies): static
    {
        foreach ($policies as $policy) {
            $policy = is_array($policy) ? MerchantReturnPolicy::from($policy) : $policy;
            $this->append('hasMerchantReturnPolicy', $policy === null ? null : $this->resolveEntity(
                'merchantReturnPolicy',
                $policy,
                [HasMerchantReturnPolicy::class => MerchantReturnPolicy::class],
                [MerchantReturnPolicyContract::class],
            ));
        }

        return $this;
    }

    /**
     * @param object|array<array-key, mixed>|null ...$policies
     */
    public function shippingPolicy(object|array|null ...$policies): static
    {
        foreach ($policies as $policy) {
            $policy = is_array($policy) ? ShippingPolicy::from($policy) : $policy;
            $this->append('hasShippingService', $policy === null ? null : $this->resolveEntity(
                'shippingPolicy',
                $policy,
                [HasShippingPolicy::class => ShippingPolicy::class],
                [ShippingServiceContract::class],
            ));
        }

        return $this;
    }

    /**
     * @param object|array<array-key, mixed>|null ...$programs
     */
    public function loyaltyProgram(object|array|null ...$programs): static
    {
        foreach ($programs as $program) {
            $program = is_array($program) ? LoyaltyProgram::from($program) : $program;
            $this->append('hasMemberProgram', $program === null ? null : $this->resolveEntity(
                'loyaltyProgram',
                $program,
                [HasLoyaltyProgram::class => LoyaltyProgram::class],
                [MemberProgramContract::class],
            ));
        }

        return $this;
    }
}
