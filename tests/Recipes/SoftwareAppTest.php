<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Tests\Recipes;

use ElePHPant\StructuredData\StructuredData;
use ElePHPant\StructuredData\Validation\Validator;

final class SoftwareAppTest extends RecipeTestCase
{
    /** The example of the software app page. */
    public function testRendersGoogleExample(): void
    {
        $app = StructuredData::softwareApp()
            ->name('Angry Birds')
            ->operatingSystem('ANDROID')
            ->applicationCategory('GameApplication')
            ->aggregateRating(4.6, 8864)
            ->offer(1.00, 'USD');

        self::assertRenders(<<<'JSON'
            {"@context": "https://schema.org", "@type": "SoftwareApplication", "name": "Angry Birds",
             "operatingSystem": "ANDROID", "applicationCategory": "GameApplication",
             "aggregateRating": {"@type": "AggregateRating", "ratingValue": 4.6, "ratingCount": 8864},
             "offers": {"@type": "Offer", "price": 1.0, "priceCurrency": "USD"}}
            JSON, $app);
        self::assertSame([], self::errors($app->validate()));
    }

    public function testReportsMissingValues(): void
    {
        self::assertSame(
            ['missing_required name', 'missing_required offers.price', 'missing_one_of aggregateRating|review'],
            self::errors(StructuredData::softwareApp()->operatingSystem('')->validate()),
        );
        self::assertSame(
            ['missing_required offers.price'],
            self::errors(StructuredData::softwareApp()->name('A')->review(5, 'Ann')->offer(null, 'BRL')->validate()),
        );
    }

    public function testAFreeAppNeedsNoCurrency(): void
    {
        $free = StructuredData::softwareApp(['name' => 'A', 'offer' => ['price' => 0], 'review' => ['ratingValue' => 5, 'author' => 'Ann']]);
        $paid = StructuredData::softwareApp(['name' => 'A', 'offer' => ['price' => '2'], 'review' => ['ratingValue' => 5, 'author' => 'Ann']]);

        self::assertStringContainsString('"price":0}', $free->toJson());
        self::assertNotContains('missing_recommended offers.priceCurrency', self::warnings($free->validate()));
        self::assertContains('missing_recommended offers.priceCurrency', self::warnings($paid->validate()));
    }

    public function testAVideoGameNeedsASecondType(): void
    {
        $game = StructuredData::softwareApp()->name('A')->offer(0)->aggregateRating(5, 1);

        self::assertSame([], self::errors($game->type('VideoGame', 'MobileApplication')->validate()));

        $alone = StructuredData::softwareApp()->name('A')->offer(0)->aggregateRating(5, 1)->node()->toArray();
        $alone['@type'] = 'VideoGame';

        self::assertSame(
            ['invalid_format @type'],
            self::errors((new Validator())->validate($alone, 'software-app')),
        );
    }

    public function testRejectsAnUnsupportedCategory(): void
    {
        $app = StructuredData::softwareApp()->name('A')->offer(0)->aggregateRating(5, 1)->applicationCategory('Games');

        self::assertSame(['invalid_format applicationCategory'], self::errors($app->validate()));
    }
}
