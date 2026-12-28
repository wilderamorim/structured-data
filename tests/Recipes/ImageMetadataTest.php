<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Tests\Recipes;

use ElePHPant\StructuredData\Schema;
use ElePHPant\StructuredData\StructuredData;
use ElePHPant\StructuredData\Validation\Validator;

final class ImageMetadataTest extends RecipeTestCase
{
    public function testGoogleExample(): void
    {
        $image = StructuredData::imageMetadata()
            ->contentUrl('https://example.com/photos/320/black-labrador-puppy-800w.jpg')
            ->license('https://example.com/license')
            ->acquireLicensePage('https://example.com/how-to-use-my-images')
            ->creditText('Labrador PhotoLab')
            ->creator('Brixton Brownstone')
            ->copyrightNotice('Clara Kent');

        self::assertRenders(<<<'JSON'
            {
              "@context": "https://schema.org",
              "@type": "ImageObject",
              "contentUrl": "https://example.com/photos/320/black-labrador-puppy-800w.jpg",
              "license": "https://example.com/license",
              "acquireLicensePage": "https://example.com/how-to-use-my-images",
              "creditText": "Labrador PhotoLab",
              "creator": {"@type": "Person", "name": "Brixton Brownstone"},
              "copyrightNotice": "Clara Kent"
            }
            JSON, $image);

        self::assertSame([], self::errors($image->validate()));
        self::assertSame([], self::warnings($image->validate()));
    }

    public function testNeedsContentUrlAndOneCredit(): void
    {
        $image = StructuredData::imageMetadata()->license('/license');

        self::assertEqualsCanonicalizing(
            ['missing_one_of contentUrl|url', 'invalid_url license'],
            self::errors($image->validate()),
        );
        self::assertContains(
            'missing_one_of creator|creditText|copyrightNotice|license',
            self::errors(StructuredData::imageMetadata()->contentUrl('https://e.com/a.jpg')->validate()),
        );
    }

    public function testImagesWithoutALicenceAreNotJudged(): void
    {
        $logo = Schema::imageObject()->set('url', 'https://example.com/logo.png');

        self::assertSame([], (new Validator())->validate($logo)->errors());
    }

    public function testUrlKeyIsAccepted(): void
    {
        $image = StructuredData::imageMetadata(['url' => 'https://e.com/a.jpg', 'creditText' => 'Ann']);

        self::assertSame([], self::errors($image->validate()));
    }
}
