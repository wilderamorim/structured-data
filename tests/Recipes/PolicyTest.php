<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Tests\Recipes;

use ElePHPant\StructuredData\Schema;
use ElePHPant\StructuredData\StructuredData;
use InvalidArgumentException;

final class PolicyTest extends RecipeTestCase
{
    /** The second example of the return policy page. */
    public function testRendersGoogleReturnPolicyExample(): void
    {
        $policy = StructuredData::merchantReturnPolicy()
            ->applicableCountry('DE', 'AT', 'CH')
            ->returnPolicyCountry('IE')
            ->returnWindow(60)
            ->itemCondition('NewCondition', 'DamagedCondition')
            ->returnMethod('ReturnByMail')
            ->returnFees('ReturnShippingFees')
            ->refundType('FullRefund')
            ->returnShippingFeesAmount(2.99, 'EUR')
            ->returnLabelSource('ReturnLabelInBox')
            ->customerRemorse('ReturnShippingFees', 5.99, 'EUR', 'ReturnLabelDownloadAndPrint')
            ->itemDefect('FreeReturn', labelSource: 'ReturnLabelInBox')
            ->seasonalOverride('MerchantReturnFiniteReturnWindow', '2025-12-01', '2025-01-05', 30);

        self::assertRenders(<<<'JSON'
            {"@context": "https://schema.org", "@type": "MerchantReturnPolicy",
             "applicableCountry": ["DE", "AT", "CH"], "returnPolicyCountry": "IE",
             "returnPolicyCategory": "https://schema.org/MerchantReturnFiniteReturnWindow", "merchantReturnDays": 60,
             "itemCondition": ["https://schema.org/NewCondition", "https://schema.org/DamagedCondition"],
             "returnMethod": "https://schema.org/ReturnByMail", "returnFees": "https://schema.org/ReturnShippingFees",
             "refundType": "https://schema.org/FullRefund",
             "returnShippingFeesAmount": {"@type": "MonetaryAmount", "value": 2.99, "currency": "EUR"},
             "returnLabelSource": "https://schema.org/ReturnLabelInBox",
             "customerRemorseReturnFees": "https://schema.org/ReturnShippingFees",
             "customerRemorseReturnShippingFeesAmount": {"@type": "MonetaryAmount", "value": 5.99, "currency": "EUR"},
             "customerRemorseReturnLabelSource": "https://schema.org/ReturnLabelDownloadAndPrint",
             "itemDefectReturnFees": "https://schema.org/FreeReturn",
             "itemDefectReturnLabelSource": "https://schema.org/ReturnLabelInBox",
             "returnPolicySeasonalOverride": {"@type": "MerchantReturnPolicySeasonalOverride",
              "returnPolicyCategory": "https://schema.org/MerchantReturnFiniteReturnWindow",
              "startDate": "2025-12-01", "endDate": "2025-01-05", "merchantReturnDays": 30}}
            JSON, $policy);
        self::assertSame([], self::errors($policy->validate()));
        self::assertSame(['missing_recommended restockingFee'], self::warnings($policy->validate()));
    }

    public function testReportsMissingReturnPolicyValues(): void
    {
        self::assertSame(
            ['missing_required applicableCountry', 'missing_required returnPolicyCategory'],
            self::errors(StructuredData::merchantReturnPolicy()->returnMethod('ReturnByMail')->validate()),
        );
        self::assertSame(
            ['missing_required merchantReturnDays', 'missing_required returnShippingFeesAmount'],
            self::errors(StructuredData::merchantReturnPolicy()
                ->applicableCountry('BR')
                ->returnPolicyCategory('MerchantReturnFiniteReturnWindow')
                ->returnFees('ReturnShippingFees')
                ->validate()),
        );
        self::assertSame(
            ['not_allowed returnShippingFeesAmount'],
            self::errors(StructuredData::merchantReturnPolicy()
                ->merchantReturnLink('https://example.com/returns')
                ->returnFees('FreeReturn')
                ->returnShippingFeesAmount(1, 'BRL')
                ->validate()),
        );
    }

    /** The first example of the shipping policy page, with enumeration values in their full form. */
    public function testRendersGoogleShippingPolicyExample(): void
    {
        $week = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
        $policy = StructuredData::shippingPolicy()
            ->id('#us_ca_mx_standard_shipping')
            ->name('Standard shipping policies for US, Canada and Mexico')
            ->description('US and Canada: Free 2-day shipping for orders over $29.99.')
            ->fulfillmentType('FulfillmentTypeDelivery')
            ->handlingTime(0, 1, cutoffTime: '14:30:00-07:00', businessDays: array_slice($week, 0, 5))
            ->condition(addressCountry: ['US', 'CA'], minOrderValue: 0, maxOrderValue: 29.99, currency: 'USD', rate: 3.49, minTransitDays: 1, maxTransitDays: 2, businessDays: $week)
            ->condition(addressCountry: ['US', 'CA'], minOrderValue: 30, currency: 'USD', rate: 0, minTransitDays: 1, maxTransitDays: 1, businessDays: $week)
            ->condition(addressCountry: 'MX', minOrderValue: 0, maxOrderValue: 49.99, currency: 'USD', doesNotShip: true)
            ->condition(addressCountry: 'MX', minOrderValue: 50, currency: 'USD', orderPercentage: 0.10, minTransitDays: 2, maxTransitDays: 3, businessDays: $week);
        $organization = StructuredData::organization()->shippingPolicy($policy);

        $days = static fn(int $count): string => json_encode(array_map(
            static fn(string $day): string => 'https://schema.org/' . $day,
            array_slice($week, 0, $count),
        ), JSON_THROW_ON_ERROR);
        $destinations = '[{"@type": "DefinedRegion", "addressCountry": "US"}, {"@type": "DefinedRegion", "addressCountry": "CA"}]';
        $mexico = '{"@type": "DefinedRegion", "addressCountry": "MX"}';
        $transit = static fn(int $min, int $max): string => '{"@type": "ServicePeriod", "duration": '
            . '{"@type": "QuantitativeValue", "minValue": ' . $min . ', "maxValue": ' . $max . ', "unitCode": "DAY"}, '
            . '"businessDays": ' . $days(6) . '}';

        self::assertRenders(<<<JSON
            {"@context": "https://schema.org", "@type": "Organization", "hasShippingService": {
              "@type": "ShippingService", "@id": "#us_ca_mx_standard_shipping",
              "name": "Standard shipping policies for US, Canada and Mexico",
              "description": "US and Canada: Free 2-day shipping for orders over \$29.99.",
              "fulfillmentType": "https://schema.org/FulfillmentTypeDelivery",
              "handlingTime": {"@type": "ServicePeriod", "cutoffTime": "14:30:00-07:00",
               "duration": {"@type": "QuantitativeValue", "minValue": 0, "maxValue": 1, "unitCode": "DAY"},
               "businessDays": {$days(5)}},
              "shippingConditions": [
               {"@type": "ShippingConditions", "shippingDestination": {$destinations},
                "orderValue": {"@type": "MonetaryAmount", "minValue": 0, "maxValue": 29.99, "currency": "USD"},
                "shippingRate": {"@type": "MonetaryAmount", "value": 3.49, "currency": "USD"},
                "transitTime": {$transit(1, 2)}},
               {"@type": "ShippingConditions", "shippingDestination": {$destinations},
                "orderValue": {"@type": "MonetaryAmount", "minValue": 30, "currency": "USD"},
                "shippingRate": {"@type": "MonetaryAmount", "value": 0, "currency": "USD"},
                "transitTime": {$transit(1, 1)}},
               {"@type": "ShippingConditions", "shippingDestination": {$mexico},
                "orderValue": {"@type": "MonetaryAmount", "minValue": 0, "maxValue": 49.99, "currency": "USD"},
                "doesNotShip": true},
               {"@type": "ShippingConditions", "shippingDestination": {$mexico},
                "orderValue": {"@type": "MonetaryAmount", "minValue": 50, "currency": "USD"},
                "shippingRate": {"@type": "ShippingRateSettings", "orderPercentage": 0.1},
                "transitTime": {$transit(2, 3)}}
              ]}}
            JSON, $organization);
        self::assertSame([], self::errors($organization->validate()));
        self::assertSame([], self::errors($policy->validate()));
    }

    public function testReportsMissingShippingValues(): void
    {
        self::assertSame(
            ['missing_required shippingConditions'],
            self::errors(StructuredData::shippingPolicy()->name('Standard')->condition(currency: 'USD', rate: '')->validate()),
        );
        self::assertSame(
            ['missing_required shippingConditions.shippingRate.currency'],
            self::errors(StructuredData::shippingPolicy()->condition(rate: 0)->validate()),
        );
    }

    /** The example of the loyalty program page. */
    public function testRendersGoogleLoyaltyProgramExample(): void
    {
        $program = StructuredData::loyaltyProgram()
            ->name('Membership Plus')
            ->description('For frequent shoppers this is our top-rated loyalty program')
            ->url('https://www.example.com/membership-plus')
            ->tier('silver', ['TierBenefitLoyaltyPoints'], 'https://www.example.com/membership-plus-silver', 5, id: '#plus-tier-silver')
            ->tier(
                'gold',
                ['TierBenefitLoyaltyPrice', 'TierBenefitLoyaltyPoints'],
                'https://www.example.com/membership-plus-gold',
                10,
                Schema::creditCard()->set('name', 'Example platinum card plus'),
                '#plus-tier-gold',
            );

        self::assertRenders(<<<'JSON'
            {"@context": "https://schema.org", "@type": "MemberProgram",
             "@id": "https://www.example.com/membership-plus#member-program",
             "name": "Membership Plus", "description": "For frequent shoppers this is our top-rated loyalty program",
             "url": "https://www.example.com/membership-plus",
             "hasTiers": [
              {"@type": "MemberProgramTier", "@id": "#plus-tier-silver", "name": "silver",
               "url": "https://www.example.com/membership-plus-silver",
               "hasTierBenefit": ["https://schema.org/TierBenefitLoyaltyPoints"], "membershipPointsEarned": 5},
              {"@type": "MemberProgramTier", "@id": "#plus-tier-gold", "name": "gold",
               "url": "https://www.example.com/membership-plus-gold",
               "hasTierRequirement": {"@type": "CreditCard", "name": "Example platinum card plus"},
               "hasTierBenefit": ["https://schema.org/TierBenefitLoyaltyPrice", "https://schema.org/TierBenefitLoyaltyPoints"],
               "membershipPointsEarned": 10}
             ]}
            JSON, $program);
        self::assertSame([], self::errors($program->validate()));
    }

    public function testReportsMissingLoyaltyValuesUnderTheOrganization(): void
    {
        $organization = StructuredData::organization([
            'name' => 'Acme',
            'loyaltyProgram' => ['name' => 'Club', 'tier' => ['name' => 'silver']],
            'merchantReturnPolicy' => ['applicableCountry' => 'BR'],
        ]);

        self::assertSame(
            [
                'missing_required hasMerchantReturnPolicy.returnPolicyCategory',
                'missing_required hasMemberProgram.description',
                'missing_required hasMemberProgram.hasTiers.hasTierBenefit',
            ],
            self::errors($organization->validate()),
        );
    }

    public function testRejectsValuesOutsideTheReturnPolicyLists(): void
    {
        $policy = StructuredData::merchantReturnPolicy()
            ->applicableCountry('BR')
            ->returnPolicyCategory('MerchantReturnFiniteWindow')
            ->itemCondition('New')
            ->returnMethod('ByMail')
            ->returnFees('Free')
            ->refundType('Refund')
            ->returnLabelSource('InBox')
            ->customerRemorse('Free', labelSource: 'InBox')
            ->itemDefect('Free', labelSource: 'InBox')
            ->seasonalOverride('Finite');

        self::assertSame(
            array_map(static fn(string $path): string => 'invalid_format ' . $path, [
                'returnPolicyCategory', 'itemCondition', 'returnMethod', 'returnFees', 'refundType', 'returnLabelSource',
                'customerRemorseReturnFees', 'customerRemorseReturnLabelSource', 'itemDefectReturnFees',
                'itemDefectReturnLabelSource', 'returnPolicySeasonalOverride.returnPolicyCategory',
            ]),
            self::errors($policy->validate()),
        );

        $product = StructuredData::product()->name('A')->image('https://example.com/a.jpg')->merchantListing()->offer(
            10,
            'BRL',
            returns: ['applicableCountry' => 'BR', 'returnPolicyCategory' => 'Nope', 'returnFees' => 'Free', 'returnMethod' => 'ByMail'],
        );

        self::assertSame(
            array_map(static fn(string $path): string => 'invalid_format offers.hasMerchantReturnPolicy.' . $path, [
                'returnPolicyCategory', 'returnMethod', 'returnFees',
            ]),
            self::errors($product->validate()),
        );
    }

    public function testAShippingRateIsAnAmountOrAPercentage(): void
    {
        $this->expectException(InvalidArgumentException::class);

        StructuredData::shippingPolicy()->condition(currency: 'BRL', rate: 5, orderPercentage: 0.1);
    }
}
