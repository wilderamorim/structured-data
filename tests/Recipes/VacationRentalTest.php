<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Tests\Recipes;

use ElePHPant\StructuredData\Recipes\VacationRental;
use ElePHPant\StructuredData\StructuredData;

final class VacationRentalTest extends RecipeTestCase
{
    /**
     * @return list<string>
     */
    private static function photos(int $count = 8): array
    {
        return array_map(static fn(int $n): string => "https://example.com/mylisting/unit_image{$n}.png", range(1, $count));
    }

    private static function listing(): VacationRental
    {
        return StructuredData::vacationRental()
            ->additionalType('HolidayVillageRental')
            ->brand('brandIdName')
            ->roomType('EntirePlace')
            ->bed('Queen', 1)
            ->bed('Single', 2)
            ->occupancy(2)
            ->amenity('ac')
            ->amenity('airportShuttle')
            ->amenity('balcony')
            ->amenity('beachAccess')
            ->amenity('childFriendly')
            ->floorSize(75, 'MTK')
            ->bathrooms(1)
            ->bedrooms(3)
            ->rooms(5)
            ->identifier('abc123')
            ->geo('42.12345', '101.12345')
            ->name('My Beautiful Vacation Rental')
            ->address('1600 Amphitheatre Pkwy, Unit 6E', 'Mountain View', 'California', '94043', 'US')
            ->aggregateRating(4.5, 10, 3, 5)
            ->image(...self::photos())
            ->checkinTime('18:00:00+08:00')
            ->checkoutTime('11:00:00+08:00')
            ->description('A great Vacation Rental in the perfect neighborhood.')
            ->knowsLanguage('en-US', 'fr-FR')
            ->review(StructuredData::review()->rating(4, 5)->author('Lillian Ruiz')->datePublished('2024-12-01')->contentReferenceTime('2024-11-17'))
            ->review(StructuredData::review()->rating(5, 5)->author('John S.')->datePublished('2024-10-01')->contentReferenceTime('2024-09-28'));
    }

    /** The example of the vacation rental page, plus the "@type" it leaves out of the address and the rating. */
    public function testRendersGoogleExample(): void
    {
        $listing = self::listing();

        self::assertRenders(<<<'JSON'
            {"@context": "https://schema.org", "@type": "VacationRental", "additionalType": "HolidayVillageRental",
             "brand": {"@type": "Brand", "name": "brandIdName"},
             "containsPlace": {"@type": "Accommodation", "additionalType": "EntirePlace",
               "bed": [{"@type": "BedDetails", "numberOfBeds": 1, "typeOfBed": "Queen"},
                       {"@type": "BedDetails", "numberOfBeds": 2, "typeOfBed": "Single"}],
               "occupancy": {"@type": "QuantitativeValue", "value": 2},
               "amenityFeature": [
                 {"@type": "LocationFeatureSpecification", "name": "ac", "value": true},
                 {"@type": "LocationFeatureSpecification", "name": "airportShuttle", "value": true},
                 {"@type": "LocationFeatureSpecification", "name": "balcony", "value": true},
                 {"@type": "LocationFeatureSpecification", "name": "beachAccess", "value": true},
                 {"@type": "LocationFeatureSpecification", "name": "childFriendly", "value": true}],
               "floorSize": {"@type": "QuantitativeValue", "value": 75, "unitCode": "MTK"},
               "numberOfBathroomsTotal": 1, "numberOfBedrooms": 3, "numberOfRooms": 5},
             "identifier": "abc123", "latitude": "42.12345", "longitude": "101.12345",
             "name": "My Beautiful Vacation Rental",
             "address": {"@type": "PostalAddress", "streetAddress": "1600 Amphitheatre Pkwy, Unit 6E",
               "addressLocality": "Mountain View", "addressRegion": "California", "postalCode": "94043",
               "addressCountry": "US"},
             "aggregateRating": {"@type": "AggregateRating", "ratingValue": 4.5, "ratingCount": 10, "reviewCount": 3,
               "bestRating": 5},
             "image": ["https://example.com/mylisting/unit_image1.png", "https://example.com/mylisting/unit_image2.png",
               "https://example.com/mylisting/unit_image3.png", "https://example.com/mylisting/unit_image4.png",
               "https://example.com/mylisting/unit_image5.png", "https://example.com/mylisting/unit_image6.png",
               "https://example.com/mylisting/unit_image7.png", "https://example.com/mylisting/unit_image8.png"],
             "checkinTime": "18:00:00+08:00", "checkoutTime": "11:00:00+08:00",
             "description": "A great Vacation Rental in the perfect neighborhood.",
             "knowsLanguage": ["en-US", "fr-FR"],
             "review": [
               {"@type": "Review", "reviewRating": {"@type": "Rating", "ratingValue": 4, "bestRating": 5},
                "author": {"@type": "Person", "name": "Lillian Ruiz"}, "datePublished": "2024-12-01",
                "contentReferenceTime": "2024-11-17"},
               {"@type": "Review", "reviewRating": {"@type": "Rating", "ratingValue": 5, "bestRating": 5},
                "author": {"@type": "Person", "name": "John S."}, "datePublished": "2024-10-01",
                "contentReferenceTime": "2024-09-28"}]}
            JSON, $listing);

        $report = $listing->validate();
        self::assertSame([], self::errors($report));
        self::assertStringContainsString('Hotel Center', $report->notices()[0]->message);
    }

    public function testReportsMissingValues(): void
    {
        $empty = StructuredData::vacationRental()
            ->name('')->occupancy('')->bed(null)->bed('', '')->amenity('')->amenity('wifi', null)->floorSize(null, 'MTK')
            ->roomType(null)->bedrooms('')->geo(null, '');

        self::assertSame('{"@context":"https://schema.org","@type":"VacationRental"}', $empty->toJson());
        self::assertSame(
            [
                'missing_required containsPlace', 'missing_required containsPlace.occupancy',
                'missing_required containsPlace.occupancy.value', 'missing_required identifier', 'missing_required image',
                'missing_required name', 'missing_one_of latitude|geo.latitude', 'missing_one_of longitude|geo.longitude',
            ],
            self::errors($empty->validate()),
        );
    }

    public function testNeedsEightPhotosAndDatedReviews(): void
    {
        $listing = StructuredData::vacationRental()
            ->name('A')->identifier(7)->occupancy(2)->geo(-20.12345, -41.12345)
            ->image(...self::photos(7))
            ->review(5, 'Ann');

        self::assertSame(['min_items image', 'missing_required review.datePublished'], self::errors($listing->validate()));
    }

    public function testListingsInFranceNeedTheDayOfTheStay(): void
    {
        $listing = self::listing()->review(5, 'Ann', datePublished: '2026-01-01');

        self::assertSame([], self::errors($listing->validate()));

        $french = StructuredData::vacationRental()
            ->name('A')->identifier('1')->occupancy(2)->geo(48.85661, 2.35222)->image(...self::photos())
            ->address(addressLocality: 'Paris', addressCountry: 'FR')
            ->review(5, 'Ann', datePublished: '2026-01-01');

        self::assertSame(['missing_required review.contentReferenceTime'], self::errors($french->validate()));
    }

    public function testRejectsWrongValues(): void
    {
        $listing = self::listing()->roomType('Suite')->floorSize(75, 'M2')->amenity('sauna');

        self::assertSame(
            [
                'invalid_format containsPlace.additionalType',
                'invalid_format containsPlace.amenityFeature[5].name',
                'invalid_format containsPlace.floorSize.unitCode',
            ],
            self::errors($listing->validate()),
        );
    }

    /** These features are described by a word, so there is nothing to say without one. */
    public function testATextAmenityWithoutAValueIsLeftOut(): void
    {
        $listing = StructuredData::vacationRental()
            ->amenity('internetType')->amenity('parkingType')->amenity('poolType')->amenity('licenseNum');

        self::assertNull(self::at($listing, 'containsPlace'));
        self::assertNull(self::at(StructuredData::vacationRental(['amenity' => ['poolType']]), 'containsPlace'));
        self::assertSame('Free', self::at($listing->amenity('parkingType', 'Free'), 'containsPlace.amenityFeature.value'));
    }

    public function testFromArrays(): void
    {
        $listing = StructuredData::vacationRental([
            'occupancy' => 4,
            'bed' => [['type' => 'King', 'number' => 1], ['type' => 'Single']],
            'amenity' => ['pool', ['name' => 'poolType', 'value' => 'Outdoor']],
        ]);

        self::assertSame('Single', self::at($listing, 'containsPlace.bed.1.typeOfBed'));
        self::assertTrue(self::at($listing, 'containsPlace.amenityFeature.0.value'));
        self::assertSame('Outdoor', self::at($listing, 'containsPlace.amenityFeature.1.value'));
    }
}
