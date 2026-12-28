<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Tests\Recipes;

use ElePHPant\StructuredData\Contracts\HasProduct;
use ElePHPant\StructuredData\Recipes\Commerce;
use ElePHPant\StructuredData\Recipes\Product;
use ElePHPant\StructuredData\Reference;
use ElePHPant\StructuredData\StructuredData;
use ElePHPant\StructuredData\Validation\Validator;
use InvalidArgumentException;

final class ProductTest extends RecipeTestCase
{
    /** The "product page with an offer" example. */
    public function testRendersGoogleProductExample(): void
    {
        $images = [
            'https://example.com/photos/1x1/photo.jpg',
            'https://example.com/photos/4x3/photo.jpg',
            'https://example.com/photos/16x9/photo.jpg',
        ];
        $product = StructuredData::product()
            ->name('Executive Anvil')
            ->image(...$images)
            ->description('Sleeker than ACME\'s Classic Anvil.')
            ->sku('0446310786')
            ->mpn('925872')
            ->brand('ACME')
            ->review(4, 'Fred Benson', bestRating: 5)
            ->aggregateRating(4.4, reviewCount: 89)
            ->offer(119.99, 'USD', 'InStock', 'https://example.com/anvil', '2027-11-20', 'UsedCondition')
            ->merchantListing();

        self::assertRenders(<<<'JSON'
            {"@context": "https://schema.org", "@type": "Product", "name": "Executive Anvil",
             "image": ["https://example.com/photos/1x1/photo.jpg", "https://example.com/photos/4x3/photo.jpg",
              "https://example.com/photos/16x9/photo.jpg"],
             "description": "Sleeker than ACME's Classic Anvil.", "sku": "0446310786", "mpn": "925872",
             "brand": {"@type": "Brand", "name": "ACME"},
             "review": {"@type": "Review", "reviewRating": {"@type": "Rating", "ratingValue": 4, "bestRating": 5},
              "author": {"@type": "Person", "name": "Fred Benson"}},
             "aggregateRating": {"@type": "AggregateRating", "ratingValue": 4.4, "reviewCount": 89},
             "offers": {"@type": "Offer", "url": "https://example.com/anvil",
              "itemCondition": "https://schema.org/UsedCondition", "availability": "https://schema.org/InStock",
              "price": 119.99, "priceCurrency": "USD", "priceValidUntil": "2027-11-20"}}
            JSON, $product);
        self::assertSame([], self::errors($product->validate()));
    }

    /** The shipping details example of the merchant listing page. */
    public function testRendersGoogleShippingDetailsExample(): void
    {
        $product = StructuredData::product()
            ->sku('trinket-12345')
            ->gtin14('00012345600012')
            ->name('Nice trinket')
            ->offer(
                39.99,
                'USD',
                'InStock',
                'https://www.example.com/trinket_offer',
                '2027-11-20',
                'NewCondition',
                shipping: [
                    'rate' => 3.49, 'currency' => 'USD', 'addressCountry' => 'US',
                    'minHandlingDays' => 0, 'maxHandlingDays' => 1, 'minTransitDays' => 1, 'maxTransitDays' => 5,
                ],
            );

        self::assertRenders(<<<'JSON'
            {"@context": "https://schema.org", "@type": "Product", "sku": "trinket-12345", "gtin14": "00012345600012",
             "name": "Nice trinket",
             "offers": {"@type": "Offer", "url": "https://www.example.com/trinket_offer",
              "itemCondition": "https://schema.org/NewCondition", "availability": "https://schema.org/InStock",
              "price": 39.99, "priceCurrency": "USD", "priceValidUntil": "2027-11-20",
              "shippingDetails": {"@type": "OfferShippingDetails",
               "shippingRate": {"@type": "MonetaryAmount", "value": 3.49, "currency": "USD"},
               "shippingDestination": {"@type": "DefinedRegion", "addressCountry": "US"},
               "deliveryTime": {"@type": "ShippingDeliveryTime",
                "handlingTime": {"@type": "QuantitativeValue", "minValue": 0, "maxValue": 1, "unitCode": "DAY"},
                "transitTime": {"@type": "QuantitativeValue", "minValue": 1, "maxValue": 5, "unitCode": "DAY"}}}}}
            JSON, $product);
        self::assertSame([], self::errors($product->validate()));
    }

    /** The pros and cons example of the product snippet page. */
    public function testRendersGoogleProsAndConsExample(): void
    {
        $product = StructuredData::product()->name('Cheese Grater Pro')->review(
            name: 'Cheese Knife Pro review',
            author: 'Pascal Van Cleeff',
            pros: ['Consistent results', 'Still sharp after many uses'],
            cons: ['No child protection', 'Lacking advanced features'],
        );
        $item = static fn(int $position, string $name): string => sprintf(
            '{"@type": "ListItem", "position": %d, "name": "%s"}',
            $position,
            $name,
        );

        self::assertRenders(sprintf(
            '{"@context": "https://schema.org", "@type": "Product", "name": "Cheese Grater Pro", "review": '
            . '{"@type": "Review", "name": "Cheese Knife Pro review", "author": {"@type": "Person", "name": "Pascal Van Cleeff"},'
            . ' "positiveNotes": {"@type": "ItemList", "itemListElement": [%s, %s]},'
            . ' "negativeNotes": {"@type": "ItemList", "itemListElement": [%s, %s]}}}',
            $item(1, 'Consistent results'),
            $item(2, 'Still sharp after many uses'),
            $item(1, 'No child protection'),
            $item(2, 'Lacking advanced features'),
        ), $product);
        self::assertSame([], self::errors($product->validate()));
    }

    public function testProsAndConsNeedTwoStatements(): void
    {
        $product = StructuredData::product()->name('Grater')->review(author: 'Ann', pros: ['Sharp']);

        self::assertSame(['min_items review.positiveNotes.itemListElement'], self::errors($product->validate()));

        $product = StructuredData::product()->name('Grater')->review(author: 'Ann', pros: ['Sharp'], cons: ['Small']);

        self::assertSame([], self::errors($product->validate()));
    }

    /** Sale price, list price and member price examples. */
    public function testRendersGooglePricingExamples(): void
    {
        $product = StructuredData::product()->name('Nice trinket')
            ->offer(10, 'GBP', url: 'https://www.example.com/trinket_offer', listPrice: 15);

        self::assertRenders(<<<'JSON'
            {"@context": "https://schema.org", "@type": "Product", "name": "Nice trinket",
             "offers": {"@type": "Offer", "url": "https://www.example.com/trinket_offer", "price": 10,
              "priceCurrency": "GBP", "priceSpecification": {"@type": "UnitPriceSpecification",
               "priceType": "https://schema.org/StrikethroughPrice", "price": 15, "priceCurrency": "GBP"}}}
            JSON, $product);

        $member = StructuredData::product()->name('Nice trinket')->offer(10, 'GBP', priceSpecification: Commerce::priceSpecification(
            8,
            'GBP',
            memberTier: 'https://www.example.com/com/members#tier_gold',
        ));

        self::assertRenders(<<<'JSON'
            {"@context": "https://schema.org", "@type": "Product", "name": "Nice trinket",
             "offers": {"@type": "Offer", "price": 10, "priceCurrency": "GBP",
              "priceSpecification": {"@type": "UnitPriceSpecification", "price": 8, "priceCurrency": "GBP",
               "validForMemberTier": {"@type": "MemberProgramTier", "@id": "https://www.example.com/com/members#tier_gold"}}}}
            JSON, $member);
    }

    public function testRendersAnAggregateOffer(): void
    {
        $product = StructuredData::product()->name('Executive Anvil')->aggregateOffer(119.99, 199.99, 'USD');

        self::assertRenders(<<<'JSON'
            {"@context": "https://schema.org", "@type": "Product", "name": "Executive Anvil",
             "offers": {"@type": "AggregateOffer", "lowPrice": 119.99, "highPrice": 199.99, "priceCurrency": "USD"}}
            JSON, $product);
        self::assertSame([], self::errors($product->validate()));
        self::assertContains('missing_required offers.price', self::errors($product->merchantListing()->validate()));
    }

    public function testReportsMissingValues(): void
    {
        self::assertSame(
            ['missing_required name', 'missing_one_of review|aggregateRating|offers'],
            self::errors(StructuredData::product()->sku('1')->offer('', null)->validate()),
        );
        self::assertSame(
            ['missing_required offers.price'],
            self::errors(StructuredData::product()->name('A')->offer('', 'BRL')->validate()),
        );
        self::assertSame(
            [
                'missing_required image',
                'missing_required offers.priceCurrency',
            ],
            self::errors(StructuredData::product()->name('A')->offer(10)->merchantListing()->validate()),
        );
    }

    public function testAProductIsASnippetUnlessToldOtherwise(): void
    {
        $product = StructuredData::product()->name('A')->offer(0, 'BRL');

        self::assertSame([], self::errors($product->validate()));
        self::assertSame([], self::errors($product->graph()->validate()));
        self::assertSame(
            ['missing_required image', 'invalid_value offers.price'],
            self::errors($product->merchantListing()->validate()),
        );
        self::assertStringContainsString('"price":0,', $product->toJson());
    }

    public function testOfferLevelShippingAndReturns(): void
    {
        $product = StructuredData::product()->name('A')->image('https://example.com/a.jpg')->merchantListing()
            ->offer(10, 'BRL', shipping: ['rate' => 0], returns: ['applicableCountry' => 'BR']);

        self::assertSame(
            [
                'missing_required offers.hasMerchantReturnPolicy.returnPolicyCategory',
                'missing_required offers.shippingDetails.deliveryTime',
                'missing_required offers.shippingDetails.shippingDestination',
                'missing_required offers.shippingDetails.shippingRate.currency',
            ],
            self::errors($product->validate()),
        );

        $product = StructuredData::product()->name('A')->image('https://example.com/a.jpg')->merchantListing()->offer(
            10,
            'BRL',
            shipping: Commerce::shippingDetails(service: 'https://example.com/shipping#policy'),
            returns: new Reference('https://example.com/returns#policy'),
        );

        self::assertSame([], self::errors($product->validate()));
    }

    public function testRejectsUnknownShippingKeys(): void
    {
        $this->expectException(InvalidArgumentException::class);

        StructuredData::product(['offer' => ['price' => 1, 'shipping' => ['cost' => 1]]]);
    }

    public function testBuildsFromAModel(): void
    {
        $model = new class implements HasProduct {
            public function toProduct(): array
            {
                return [
                    'name' => 'Anvil', 'sku' => 10, 'gtin' => '', 'brand' => null, 'merchantListing' => true,
                    'offer' => ['price' => '0', 'priceCurrency' => 'BRL', 'availability' => 'OutOfStock'],
                    'aggregateRating' => ['ratingValue' => null, 'ratingCount' => ''],
                ];
            }
        };

        self::assertSame(
            [
                '@type' => 'Product', 'name' => 'Anvil', 'sku' => '10',
                'offers' => [
                    '@type' => 'Offer', 'availability' => 'https://schema.org/OutOfStock', 'price' => '0',
                    'priceCurrency' => 'BRL',
                ],
            ],
            Product::from($model)->toArray(),
        );
    }

    /** The single page example with the variants nested in the group. */
    public function testRendersGoogleVariantsExample(): void
    {
        $variant = static fn(string $sku, string $name, string $color, string $size, float $price): Product => StructuredData::product()
            ->sku($sku)
            ->name($name)
            ->color($color)
            ->size($size)
            ->offer(
                $price,
                'USD',
                'InStock',
                itemCondition: 'NewCondition',
                shipping: new Reference('#shipping_policy'),
                returns: new Reference('#return_policy'),
            );
        $group = StructuredData::productGroup()
            ->name('Wool winter coat')
            ->description('Wool coat, new for the coming winter season')
            ->brand('Good brand')
            ->audience('unisex', 13)
            ->productGroupID('44E01')
            ->pattern('striped')
            ->material('wool')
            ->variesBy('size', 'color')
            ->variant($variant('44E01-M11000', 'Small green coat', 'Green', 'small', 39.99))
            ->variant($variant('44E01-X1100000', 'Large light blue coat', 'light blue', 'large', 49.99));
        $json = static fn(string $sku, string $name, string $color, string $size, float $price): string => sprintf(
            '{"@type": "Product", "sku": "%s", "name": "%s", "color": "%s", "size": "%s", "offers": {"@type": "Offer",'
            . ' "itemCondition": "https://schema.org/NewCondition", "availability": "https://schema.org/InStock",'
            . ' "price": %s, "priceCurrency": "USD", "shippingDetails": {"@id": "#shipping_policy"},'
            . ' "hasMerchantReturnPolicy": {"@id": "#return_policy"}}}',
            $sku,
            $name,
            $color,
            $size,
            $price,
        );

        self::assertRenders(sprintf(
            '{"@context": "https://schema.org", "@type": "ProductGroup", "name": "Wool winter coat",'
            . ' "description": "Wool coat, new for the coming winter season", "brand": {"@type": "Brand", "name": "Good brand"},'
            . ' "audience": {"@type": "PeopleAudience", "suggestedGender": "unisex",'
            . ' "suggestedAge": {"@type": "QuantitativeValue", "minValue": 13, "unitCode": "ANN"}},'
            . ' "productGroupID": "44E01", "pattern": "striped", "material": "wool",'
            . ' "variesBy": ["https://schema.org/size", "https://schema.org/color"], "hasVariant": [%s, %s]}',
            $json('44E01-M11000', 'Small green coat', 'Green', 'small', 39.99),
            $json('44E01-X1100000', 'Large light blue coat', 'light blue', 'large', 49.99),
        ), $group);
        self::assertSame([], self::errors($group->validate()));
        self::assertSame(
            ['missing_required hasVariant[0].image', 'missing_required hasVariant[1].image'],
            self::errors($group->merchantListing()->validate()),
        );
    }

    public function testReportsMissingGroupValues(): void
    {
        $group = StructuredData::productGroup([
            'variesBy' => ['weight'],
            'variant' => ['https://example.com/coat/green', ['offer' => ['price' => 1]]],
        ]);

        self::assertSame(
            ['missing_required name', 'invalid_format variesBy', 'missing_one_of hasVariant[1].name|hasVariant[1].url'],
            self::errors($group->validate()),
        );
    }

    public function testASeparateVariantPointsToItsGroup(): void
    {
        $group = StructuredData::productGroup()->id('#coat_parent')->name('Coat');
        $product = StructuredData::product()->name('Small coat')->offer(1, 'BRL')->isVariantOf($group);

        self::assertStringContainsString('"isVariantOf":{"@id":"#coat_parent"}', $product->toJson());
    }

    public function testAListOrMemberPriceIsNotTheActivePrice(): void
    {
        $listOnly = StructuredData::product()->name('A')->image('https://example.com/a.jpg')->offer(listPrice: 15, priceCurrency: 'BRL');
        $memberOnly = StructuredData::product()->name('A')->image('https://example.com/a.jpg')
            ->offer(priceSpecification: Commerce::priceSpecification(8, 'BRL', memberTier: '#gold'));

        foreach ([$listOnly, $memberOnly] as $product) {
            self::assertSame(['missing_required offers.price'], self::errors($product->merchantListing(false)->validate()));
            self::assertSame(['missing_required offers.price'], self::errors($product->merchantListing()->validate()));
        }

        $active = StructuredData::product()->name('A')->image('https://example.com/a.jpg')->merchantListing()->offer(
            listPrice: 15,
            priceCurrency: 'BRL',
            priceSpecification: Commerce::priceSpecification(10, 'BRL'),
        );

        self::assertSame([], self::errors($active->validate()));
    }

    public function testAPriceHasToBeANumber(): void
    {
        $product = StructuredData::product()->name('A')->offer('R$ 10', 'BRL');

        self::assertSame(['invalid_value offers.price'], self::errors($product->validate()));
        self::assertSame(
            ['invalid_value offers.lowPrice'],
            self::errors(StructuredData::product()->name('A')->aggregateOffer('a lot', priceCurrency: 'BRL')->validate()),
        );
    }

    public function testRejectsAnUnsupportedPriceType(): void
    {
        $product = StructuredData::product()->name('A')->image('https://example.com/a.jpg')->merchantListing()
            ->offer(10, 'BRL', priceSpecification: Commerce::priceSpecification(15, 'BRL', 'StrikeThroughPrice'));

        self::assertContains('invalid_format offers.priceSpecification.priceType', self::errors($product->validate()));
    }

    public function testRejectsMoreArgumentsWithAnOfferNode(): void
    {
        $this->expectException(InvalidArgumentException::class);

        StructuredData::product()->offer(new Reference('#offer'), 'BRL');
    }

    /** The first page of the multi-page example with the variants separate from the group. */
    public function testAcceptsGoogleVariantStubsOfOtherPages(): void
    {
        $document = json_decode(<<<'JSON'
            [
              {"@context": "https://schema.org/", "@type": "ProductGroup", "@id": "#coat_parent", "name": "Wool winter coat",
               "productGroupID": "44E01", "variesBy": ["https://schema.org/size", "https://schema.org/color"]},
              {"@context": "https://schema.org", "@type": "Product", "isVariantOf": {"@id": "#coat_parent"},
               "sku": "44E01-K11000", "name": "Small light blue coat", "image": "https://www.example.com/coat_lightblue.jpg",
               "offers": {"@type": "Offer", "url": "https://www.example.com/coat/lightblue?size=small",
                "priceCurrency": "USD", "price": 39.99}},
              {"@context": "https://schema.org", "@type": "Product", "isVariantOf": {"@id": "#coat_parent"},
               "url": "https://www.example.com/coat/green?size=small"}
            ]
            JSON, true, flags: JSON_THROW_ON_ERROR);
        $validator = new Validator();

        foreach ([null, 'product-snippet', 'merchant-listing'] as $profile) {
            self::assertSame([], self::errors($validator->validate($document, $profile)), (string) $profile);
        }
    }

    public function testAStubAloneIsStillCheckedWhenItsProfileIsAskedFor(): void
    {
        $stub = StructuredData::product()->url('https://example.com/coat')->isVariantOf('#coat');

        self::assertContains('missing_required name', self::errors($stub->validate()));

        $product = StructuredData::product()->url('https://example.com/coat')->sku('1')->isVariantOf('#coat');

        self::assertContains('missing_required name', self::errors($product->graph()->validate()));
    }

    public function testAListOfValuesIsNotAListOfOffers(): void
    {
        try {
            StructuredData::product(['offer' => [30, 'BRL']]);
            self::fail('Nothing was thrown.');
        } catch (InvalidArgumentException $exception) {
            self::assertStringContainsString('"offer"', $exception->getMessage());
        }

        $product = StructuredData::product(['offer' => [['price' => 30], ['price' => 40]]]);
        self::assertSame(40, self::at($product, 'offers.1.price'));
    }
}
