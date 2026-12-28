<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Tests\Recipes;

use ElePHPant\StructuredData\Recipes\Books;
use ElePHPant\StructuredData\Schema;
use ElePHPant\StructuredData\StructuredData;
use ElePHPant\StructuredData\Validation\Validator;
use InvalidArgumentException;
use LogicException;

final class BookFeedTest extends RecipeTestCase
{
    public function testBuyFeed(): void
    {
        $feed = StructuredData::bookFeed()
            ->book(
                'https://example.com/work/catcher',
                'The Catcher in the Rye',
                'https://example.com/work/catcher',
                'J.D. Salinger',
                [[
                    'id' => 'https://example.com/edition/paperback',
                    'isbn' => '9787543321724',
                    'edition' => 'Mass Market Paperback',
                    'format' => 'Paperback',
                    'language' => 'en',
                    'identifiers' => ['OCLC_NUMBER' => '1057320822'],
                    'read' => [
                        'url' => 'https://example.com/store/9787543321724',
                        'platforms' => ['DesktopWebPlatform', 'AndroidPlatform'],
                        'offers' => [['category' => 'purchase', 'price' => 6.99, 'priceCurrency' => 'USD', 'regions' => ['US']]],
                    ],
                ]],
                'https://en.wikipedia.org/wiki/The_Catcher_in_the_Rye',
            )
            ->dateModified('2018-09-10T13:58:26.892Z');

        self::assertSame('DataFeed', self::at($feed, '@type'));
        self::assertSame('Book', self::at($feed, 'dataFeedElement.@type'));
        self::assertSame('https://schema.org/Paperback', self::at($feed, 'dataFeedElement.workExample.bookFormat'));
        self::assertSame('EntryPoint', self::at($feed, 'dataFeedElement.workExample.potentialAction.target.@type'));
        self::assertSame('US', self::at($feed, 'dataFeedElement.workExample.potentialAction.expectsAcceptanceOf.eligibleRegion.name'));
        self::assertSame([], self::errors($feed->validate()));
    }

    public function testLibraryFeedAndBorrow(): void
    {
        $feed = StructuredData::bookFeed()->library(
            'https://example.com/librarySystem/100',
            'The Southwestern League of Libraries',
            'https://example.com/libraries',
            'public',
            [[
                'id' => 'https://example.com/library/1001',
                'name' => 'Campbell Library',
                'streetAddress' => '77 Harrison Ave',
                'addressLocality' => 'Campbell',
                'addressRegion' => 'CA',
                'postalCode' => '95008',
                'addressCountry' => 'US',
            ]],
        )->dateModified('2026-12-28');

        self::assertSame('librarytype', self::at($feed, 'dataFeedElement.additionalProperty.name'));
        self::assertSame('PostalAddress', self::at($feed, 'dataFeedElement.member.location.@type'));
        self::assertSame([], self::errors($feed->validate()));
    }

    public function testRules(): void
    {
        $feed = StructuredData::bookFeed()->book(name: 'A', editions: [[
            'format' => 'Ebook?',
            'isbn' => '123',
            'language' => 'english',
            'borrow' => ['url' => 'https://e.com/b'],
        ]]);

        $errors = self::errors($feed->validate());

        foreach ([
            'missing_required dateModified',
            'missing_required dataFeedElement.@id',
            'missing_required dataFeedElement.url',
            'missing_required dataFeedElement.author',
            'invalid_format dataFeedElement.workExample.bookFormat',
            'invalid_format dataFeedElement.workExample.isbn',
            'invalid_format dataFeedElement.workExample.inLanguage',
            'missing_required dataFeedElement.workExample.potentialAction.lender',
        ] as $expected) {
            self::assertContains($expected, $errors);
        }
    }

    public function testNeverRendersAScript(): void
    {
        $feed = StructuredData::bookFeed()->dateModified('2026-12-28');

        self::assertStringContainsString('"DataFeed"', $feed->toJson());
        $this->expectException(LogicException::class);
        $feed->toScript();
    }

    public function testTargetsReplaceTheSingleAddress(): void
    {
        $this->expectException(InvalidArgumentException::class);
        Books::readAction('https://e.com/a', targets: [['url' => 'https://e.com/b']]);
    }

    public function testBooksAndLibrariesAreNotMixed(): void
    {
        $this->expectException(InvalidArgumentException::class);
        StructuredData::bookFeed()->book(name: 'A')->library(name: 'B');
    }

    public function testOtherFeedsAreLeftAlone(): void
    {
        self::assertSame([], (new Validator())->validate(Schema::dataFeed()->set('name', 'News'))->errors());
    }
}
