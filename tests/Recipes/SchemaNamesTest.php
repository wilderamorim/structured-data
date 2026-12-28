<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Tests\Recipes;

use ElePHPant\StructuredData\Recipes\Commerce;
use ElePHPant\StructuredData\StructuredData;

/**
 * Parameters that write a schema.org property carry its name.
 */
final class SchemaNamesTest extends RecipeTestCase
{
    private const ADDRESS = [
        'streetAddress' => 'Rua A, 1',
        'addressLocality' => 'Vitória',
        'addressRegion' => 'ES',
        'postalCode' => '29000-000',
        'addressCountry' => 'BR',
    ];

    public function testAddresses(): void
    {
        $expected = ['@type' => 'PostalAddress'] + self::ADDRESS;

        self::assertSame($expected, self::at(StructuredData::organization(['address' => self::ADDRESS]), 'address'));
        self::assertSame($expected, self::at(StructuredData::localBusiness(['address' => self::ADDRESS]), 'address'));
        self::assertSame($expected, self::at(StructuredData::event(['location' => self::ADDRESS]), 'location.address'));
        self::assertSame($expected, self::at(StructuredData::jobPosting(['jobLocation' => self::ADDRESS]), 'jobLocation.address'));

        $feed = StructuredData::bookFeed()->library(
            id: 'https://site.com/#library',
            name: 'City',
            members: [self::ADDRESS],
        );
        self::assertSame($expected, self::at($feed, 'dataFeedElement.member.location'));
    }

    public function testShippingDestinations(): void
    {
        $policy = StructuredData::shippingPolicy(['condition' => [
            'addressCountry' => 'BR',
            'addressRegion' => 'ES',
            'originCountry' => 'PT',
        ]]);

        self::assertSame('BR', self::at($policy, 'shippingConditions.shippingDestination.addressCountry'));
        self::assertSame('ES', self::at($policy, 'shippingConditions.shippingDestination.addressRegion'));
        self::assertSame('PT', self::at($policy, 'shippingConditions.shippingOrigin.addressCountry'));

        $product = StructuredData::product(['offer' => [
            'price' => 10,
            'shipping' => ['rate' => 0, 'currency' => 'BRL', 'addressCountry' => 'BR', 'addressRegion' => 'ES'],
        ]]);

        self::assertSame('BR', self::at($product, 'offers.shippingDetails.shippingDestination.addressCountry'));
        self::assertSame('ES', self::at($product, 'offers.shippingDetails.shippingDestination.addressRegion'));
    }

    public function testRatings(): void
    {
        $scale = ['ratingValue' => 8, 'bestRating' => 10, 'worstRating' => 1];
        $product = StructuredData::product(['aggregateRating' => $scale + ['reviewCount' => 3], 'review' => $scale]);

        foreach ($scale as $name => $value) {
            self::assertSame($value, self::at($product, 'aggregateRating.' . $name));
            self::assertSame($value, self::at($product, 'review.reviewRating.' . $name));
            self::assertSame($value, self::at(StructuredData::review(['rating' => $scale]), 'reviewRating.' . $name));
            self::assertSame($value, self::at(
                StructuredData::product(['certification' => $scale + ['name' => 'Seal']]),
                'hasCertification.certificationRating.' . $name,
            ));
        }

        self::assertSame('Good', self::at(StructuredData::product(['review' => ['reviewBody' => 'Good']]), 'review.reviewBody'));
    }

    public function testPrices(): void
    {
        $product = StructuredData::product([
            'offer' => ['price' => 10, 'priceCurrency' => 'BRL', 'itemCondition' => 'NewCondition'],
        ]);

        self::assertSame('BRL', self::at($product, 'offers.priceCurrency'));
        self::assertSame('https://schema.org/NewCondition', self::at($product, 'offers.itemCondition'));

        $aggregate = StructuredData::product(['aggregateOffer' => ['lowPrice' => 1, 'priceCurrency' => 'BRL']]);
        self::assertSame('BRL', self::at($aggregate, 'offers.priceCurrency'));

        self::assertSame('BRL', Commerce::priceSpecification(price: 1, priceCurrency: 'BRL')?->get('priceCurrency'));

        $book = StructuredData::bookFeed()->book(
            id: 'https://site.com/#book',
            editions: [['isbn' => '9780', 'read' => ['url' => 'https://site.com/read', 'offers' => [
                ['category' => 'purchase', 'price' => 1, 'priceCurrency' => 'BRL'],
            ]]]],
        );
        self::assertSame(
            'BRL',
            self::at($book, 'dataFeedElement.workExample.potentialAction.expectsAcceptanceOf.priceCurrency'),
        );
    }

    public function testRanges(): void
    {
        $organization = StructuredData::organization(['numberOfEmployees' => ['minValue' => 1, 'maxValue' => 5]]);
        self::assertSame(1, self::at($organization, 'numberOfEmployees.minValue'));
        self::assertSame(5, self::at($organization, 'numberOfEmployees.maxValue'));

        $job = StructuredData::jobPosting(['baseSalary' => [
            'minValue' => 1, 'maxValue' => 5, 'currency' => 'BRL', 'unitText' => 'MONTH',
        ]]);
        self::assertSame(5, self::at($job, 'baseSalary.value.maxValue'));
        self::assertSame('MONTH', self::at($job, 'baseSalary.value.unitText'));

        self::assertSame(1, Commerce::monetaryAmount(minValue: 1)?->get('minValue'));
        self::assertSame(5, Commerce::quantity(maxValue: 5)?->get('maxValue'));
    }

    public function testSeasonalReturns(): void
    {
        $policy = StructuredData::merchantReturnPolicy(['seasonalOverride' => [
            'returnPolicyCategory' => 'MerchantReturnFiniteReturnWindow',
            'merchantReturnDays' => 60,
        ]]);

        self::assertSame(60, self::at($policy, 'returnPolicySeasonalOverride.merchantReturnDays'));
    }
}
