<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Tests\Recipes;

use DateTimeImmutable;
use ElePHPant\StructuredData\Contracts\HasLocalBusiness;
use ElePHPant\StructuredData\Schema;
use ElePHPant\StructuredData\Schema\Enums\DayOfWeek;
use ElePHPant\StructuredData\StructuredData;
use InvalidArgumentException;

final class LocalBusinessTest extends RecipeTestCase
{
    private const PHOTOS = [
        'https://example.com/photos/1x1/photo.jpg',
        'https://example.com/photos/4x3/photo.jpg',
        'https://example.com/photos/16x9/photo.jpg',
    ];

    /** The first example of the local business page, plus the @id that url() gives. */
    public function testRendersGoogleRestaurantExample(): void
    {
        $restaurant = StructuredData::restaurant()
            ->image(...self::PHOTOS)
            ->name('Dave\'s Steak House')
            ->address('148 W 51st St', 'New York', 'NY', '10019', 'US')
            ->review(4, 'Lillian Ruiz', 5)
            ->geo(40.761293, -73.982294)
            ->url('https://www.example.com/restaurant-locations/manhattan')
            ->telephone('+12122459600')
            ->servesCuisine('American')
            ->priceRange('$$$')
            ->openingHours(['Monday', 'Tuesday'], '11:30', '22:00')
            ->openingHours(['Wednesday', 'Thursday', 'Friday'], '11:30', '23:00')
            ->openingHours('Saturday', '16:00', '23:00')
            ->openingHours('Sunday', '16:00', '22:00')
            ->menu('https://www.example.com/menu');

        self::assertRenders(<<<'JSON'
            {"@context": "https://schema.org", "@type": "Restaurant",
             "@id": "https://www.example.com/restaurant-locations/manhattan#restaurant",
             "image": ["https://example.com/photos/1x1/photo.jpg", "https://example.com/photos/4x3/photo.jpg",
                       "https://example.com/photos/16x9/photo.jpg"],
             "name": "Dave's Steak House",
             "address": {"@type": "PostalAddress", "streetAddress": "148 W 51st St", "addressLocality": "New York",
                         "addressRegion": "NY", "postalCode": "10019", "addressCountry": "US"},
             "review": {"@type": "Review", "reviewRating": {"@type": "Rating", "ratingValue": 4, "bestRating": 5},
                        "author": {"@type": "Person", "name": "Lillian Ruiz"}},
             "geo": {"@type": "GeoCoordinates", "latitude": 40.761293, "longitude": -73.982294},
             "url": "https://www.example.com/restaurant-locations/manhattan",
             "telephone": "+12122459600", "servesCuisine": "American", "priceRange": "$$$",
             "openingHoursSpecification": [
               {"@type": "OpeningHoursSpecification", "dayOfWeek": ["Monday", "Tuesday"], "opens": "11:30", "closes": "22:00"},
               {"@type": "OpeningHoursSpecification", "dayOfWeek": ["Wednesday", "Thursday", "Friday"], "opens": "11:30", "closes": "23:00"},
               {"@type": "OpeningHoursSpecification", "dayOfWeek": "Saturday", "opens": "16:00", "closes": "23:00"},
               {"@type": "OpeningHoursSpecification", "dayOfWeek": "Sunday", "opens": "16:00", "closes": "22:00"}],
             "menu": "https://www.example.com/menu"}
            JSON, $restaurant);
        self::assertSame([], self::errors($restaurant->validate()));
    }

    /** The department example: a store with its pharmacy, which keeps its own hours and telephone. */
    public function testRendersGoogleDepartmentExample(): void
    {
        $address = ['streetAddress' => '1600 Saratoga Ave', 'addressLocality' => 'San Jose', 'addressRegion' => 'CA', 'postalCode' => '95129', 'addressCountry' => 'US'];
        $pharmacy = StructuredData::localBusiness()
            ->type('Pharmacy')
            ->image(...self::PHOTOS)
            ->name('Dave\'s Pharmacy')
            ->address(...$address)
            ->priceRange('$')
            ->telephone('+14088719385')
            ->openingHours(['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'], '09:00', '19:00')
            ->openingHours('Saturday', '09:00', '17:00')
            ->openingHours('Sunday', '11:00', '17:00');
        $store = StructuredData::localBusiness()
            ->type('Store')
            ->image(...self::PHOTOS)
            ->name('Dave\'s Department Store')
            ->address(...$address)
            ->geo(37.293058, -121.988331)
            ->url('https://www.example.com/store-locator/sl/San-Jose-Westgate-Store/1427')
            ->priceRange('$$$')
            ->telephone('+14088717984')
            ->openingHours(['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'], '08:00', '23:59')
            ->openingHours('Sunday', '08:00', '23:00')
            ->department($pharmacy);
        self::assertSame('Store', self::at($store, '@type'));
        self::assertSame('Pharmacy', self::at($store, 'department.@type'));
        self::assertSame('Dave\'s Pharmacy', self::at($store, 'department.name'));
        self::assertSame('17:00', self::at($store, 'department.openingHoursSpecification.2.closes'));
        self::assertSame([], self::errors($store->validate()));
    }

    /** A department with its own page address is still part of the store, and judged the same way. */
    public function testADepartmentWithAUrlStaysNested(): void
    {
        $store = StructuredData::localBusiness()->name('A')->address('Rua A, 1')->url('https://site.com/')
            ->department(StructuredData::localBusiness()->name('A Pharmacy')->url('https://site.com/pharmacy'));

        self::assertSame('A Pharmacy', self::at($store, 'department.name'));
        self::assertSame('https://site.com/pharmacy', self::at($store, 'department.url'));
        self::assertSame([], self::errors($store->validate()));
    }

    /** A list given to geo() would otherwise call it twice and leave the longitude as the latitude. */
    public function testAListForASetterThatReplacesIsRejected(): void
    {
        $cases = [
            static fn() => StructuredData::localBusiness(['geo' => [-21.01, -42.83]]),
            static fn() => StructuredData::vacationRental(['geo' => [-21.01, -42.83]]),
            static fn() => StructuredData::vacationRental(['floorSize' => [75, 'MTK']]),
            static fn() => StructuredData::blogPost(['publisher' => ['Acme', 'https://site.com/']]),
            static fn() => StructuredData::jobPosting(['baseSalary' => [3000, 'BRL', 'MONTH']]),
        ];

        foreach ($cases as $case) {
            try {
                $case();
                self::fail('A list was accepted');
            } catch (InvalidArgumentException $exception) {
                self::assertStringContainsString('list', $exception->getMessage());
            }
        }

        self::assertSame('{"@context":"https://schema.org","@type":"LocalBusiness"}', StructuredData::localBusiness(['geo' => []])->toJson());
    }

    public function testOpen24HoursWithoutDaysIsEveryDay(): void
    {
        $business = StructuredData::localBusiness()->open24Hours();

        self::assertSame(
            ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'],
            self::at($business, 'openingHoursSpecification.dayOfWeek'),
        );
        self::assertSame('23:59', self::at($business, 'openingHoursSpecification.closes'));
    }

    public function testALongPriceRangeIsOnlyAWarning(): void
    {
        $report = StructuredData::localBusiness()->name('A')->address('Rua A, 1')->priceRange(str_repeat('$', 100))->validate();

        self::assertSame([], self::errors($report));
        self::assertContains('invalid_format priceRange', self::warnings($report));
    }

    public function testReportsMissingValues(): void
    {
        self::assertSame(
            ['missing_required address', 'missing_required name'],
            self::errors(StructuredData::localBusiness()->name('')->telephone(null)->validate()),
        );
        self::assertSame(
            ['missing_required department.name'],
            self::errors(StructuredData::localBusiness()->name('A')->address('Rua A, 1')->department(['telephone' => '+55'])->validate()),
        );

        $warnings = self::warnings(StructuredData::localBusiness()->name('A')->address('Rua A, 1')->validate());

        self::assertContains('missing_recommended openingHoursSpecification', $warnings);
        // Ratings are only for sites that review other businesses; a menu only for places that serve food.
        self::assertNotContains('missing_recommended aggregateRating', $warnings);
        self::assertNotContains('missing_recommended menu', $warnings);
        self::assertContains('missing_recommended menu', self::warnings(StructuredData::restaurant()->name('A')->validate()));
    }

    public function testHoursHelpers(): void
    {
        $business = StructuredData::localBusiness()
            ->name('A')
            ->address('Rua A, 1')
            ->open24Hours('Saturday')
            ->closedOn(DayOfWeek::Sunday)
            ->closedOn(validFrom: new DateTimeImmutable('2026-12-24 10:00'), validThrough: '2027-01-02');

        self::assertSame('00:00', self::at($business, 'openingHoursSpecification.0.opens'));
        self::assertSame('23:59', self::at($business, 'openingHoursSpecification.0.closes'));
        self::assertSame('https://schema.org/Sunday', self::at($business, 'openingHoursSpecification.1.dayOfWeek'));
        self::assertSame('00:00', self::at($business, 'openingHoursSpecification.1.closes'));
        self::assertSame(
            ['@type' => 'OpeningHoursSpecification', 'opens' => '00:00', 'closes' => '00:00', 'validFrom' => '2026-12-24', 'validThrough' => '2027-01-02'],
            self::at($business, 'openingHoursSpecification.2'),
        );
        self::assertSame([], self::errors($business->validate()));
    }

    public function testEmptyHoursAreLeftOut(): void
    {
        $business = StructuredData::localBusiness()
            ->openingHours(null, '', null)
            ->open24Hours(null)
            ->open24Hours('')
            ->open24Hours([])
            ->closedOn()
            ->closedOn('', null, '')
            ->department(['telephone' => ''], null)
            ->geo('', null)
            ->priceRange('');

        self::assertSame('{"@context":"https://schema.org","@type":"LocalBusiness"}', $business->toJson());
    }

    public function testRejectsWrongValues(): void
    {
        $report = StructuredData::localBusiness()
            ->name('A')
            ->address('Rua A, 1')
            ->openingHours('Segunda', '9h', '18:00', '24/12/2026')
            ->geo('20,5', -41)
            ->department(StructuredData::localBusiness()->name('B')->openingHours('Weekdays', '09:00', '18:00'))
            ->validate();

        self::assertSame(
            [
                'invalid_format openingHoursSpecification.dayOfWeek',
                'invalid_format openingHoursSpecification.opens',
                'invalid_date openingHoursSpecification.validFrom',
                'invalid_value geo.latitude',
                'invalid_format department.openingHoursSpecification.dayOfWeek',
            ],
            self::errors($report),
        );
    }

    public function testSeveralTypesAndArrays(): void
    {
        $business = StructuredData::localBusiness([
            'type' => ['Electrician', 'Plumber'],
            'name' => 'A',
            'geo' => ['latitude' => '-21.01000', 'longitude' => '-42.83000'],
            'openingHours' => [['days' => 'Monday', 'opens' => '08:00', 'closes' => '18:00']],
            'closedOn' => ['Sunday'],
            'department' => [['name' => 'B']],
        ]);
        self::assertSame(['Electrician', 'Plumber'], self::at($business, '@type'));
        self::assertSame('B', self::at($business, 'department.name'));
        self::assertSame('Dentist', self::at(StructuredData::localBusiness()->type(null, '')->type('Dentist'), '@type'));
    }

    public function testFromAModel(): void
    {
        $model = new class implements HasLocalBusiness {
            public function toLocalBusiness(): array
            {
                return ['name' => 'Padaria', 'address' => ['streetAddress' => 'Praça 28 de Setembro, 1', 'addressLocality' => 'Visconde do Rio Branco', 'addressRegion' => 'MG', 'addressCountry' => 'BR']];
            }
        };

        self::assertStringContainsString('"name":"Padaria"', StructuredData::localBusiness($model)->toJson());
        self::assertStringContainsString('"provider":{"@type":"LocalBusiness","name":"Padaria"', StructuredData::service()->provider($model)->toJson());

        $this->expectException(InvalidArgumentException::class);
        StructuredData::restaurant($model);
    }

    public function testRestaurantExtras(): void
    {
        $restaurant = StructuredData::restaurant()
            ->servesCuisine('Mineira', null, 'Brasileira')
            ->acceptsReservations(false)
            ->type('CafeOrCoffeeShop');

        self::assertSame(
            '{"@context":"https://schema.org","@type":"CafeOrCoffeeShop","servesCuisine":["Mineira","Brasileira"],"acceptsReservations":false}',
            $restaurant->toJson(),
        );
    }

    /** The restaurant carousel is limited to a few providers, so its rules only apply when asked for. */
    public function testRestaurantCarouselRules(): void
    {
        $restaurant = StructuredData::restaurant()->name('Trattoria Luigi');

        self::assertSame(['missing_required image'], self::errors($restaurant->validate('restaurant-carousel')));
        self::assertSame(
            [],
            self::errors($restaurant->image(...self::PHOTOS)->priceRange('$$$')->servesCuisine('Italian')->validate('restaurant-carousel')),
        );
    }

    /** Google has no rich result for a service; the recipe says so. */
    public function testService(): void
    {
        $service = StructuredData::service()
            ->url('https://site.com/sites')
            ->name('Criação de sites')
            ->serviceType('Web design')
            ->provider('Uebi', 'https://site.com/')
            ->areaServed('Visconde do Rio Branco', 'Ubá')
            ->areaServed(Schema::country()->set('name', 'BR'))
            ->offer(997, 'BRL');

        self::assertRenders(<<<'JSON'
            {"@context": "https://schema.org", "@type": "Service", "@id": "https://site.com/sites#service",
             "url": "https://site.com/sites", "name": "Criação de sites", "serviceType": "Web design",
             "provider": {"@type": "Organization", "name": "Uebi", "url": "https://site.com/"},
             "areaServed": ["Visconde do Rio Branco", "Ubá", {"@type": "Country", "name": "BR"}],
             "offers": {"@type": "Offer", "price": 997, "priceCurrency": "BRL"}}
            JSON, $service);

        $report = $service->validate();
        self::assertSame([], self::errors($report));
        self::assertSame([], self::warnings($report));
        self::assertStringContainsString('no rich result', $report->notices()[0]->message);
    }

    public function testServiceProviderWithAnIdBecomesItsOwnNode(): void
    {
        $business = StructuredData::localBusiness()->name('A')->address('Rua A, 1')->url('https://site.com/');
        $service = StructuredData::service()->name('S')->provider($business);

        self::assertStringContainsString('"provider":{"@id":"https://site.com/#local-business"}', $service->toJson());
        self::assertSame([], self::errors($service->validate()));
    }

    public function testProviderTakesUrlOnlyWithAName(): void
    {
        $this->expectException(InvalidArgumentException::class);

        StructuredData::service()->provider(Schema::organization(), 'https://site.com/');
    }
}
