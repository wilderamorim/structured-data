<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Tests\Recipes;

use ElePHPant\StructuredData\StructuredData;

final class BreadcrumbTest extends RecipeTestCase
{
    /** Single trail example of https://developers.google.com/search/docs/appearance/structured-data/breadcrumb */
    private const GOOGLE = <<<'JSON'
        {
          "@context": "https://schema.org",
          "@type": "BreadcrumbList",
          "itemListElement": [{
            "@type": "ListItem",
            "position": 1,
            "name": "Books",
            "item": "https://example.com/books"
          },{
            "@type": "ListItem",
            "position": 2,
            "name": "Science Fiction",
            "item": "https://example.com/books/sciencefiction"
          },{
            "@type": "ListItem",
            "position": 3,
            "name": "Award Winners"
          }]
        }
        JSON;

    public function testGoogleExample(): void
    {
        $breadcrumb = StructuredData::breadcrumb()->trail([
            'Books' => 'https://example.com/books',
            'Science Fiction' => 'https://example.com/books/sciencefiction',
            'Award Winners' => null,
        ]);

        self::assertRenders(self::GOOGLE, $breadcrumb);
        self::assertSame([], $breadcrumb->validate()->issues());
    }

    public function testItemByItem(): void
    {
        $breadcrumb = StructuredData::breadcrumb(['item' => [
            ['name' => 'Books', 'url' => 'https://example.com/books'],
            ['name' => 'Science Fiction', 'url' => 'https://example.com/books/sciencefiction'],
            ['name' => 'Award Winners'],
        ]]);

        self::assertRenders(self::GOOGLE, $breadcrumb);
    }

    public function testNumericNamesStayText(): void
    {
        $breadcrumb = StructuredData::breadcrumb()->trail(['2026' => 'https://example.com/2026', 'May' => null]);

        self::assertStringContainsString('"name":"2026"', $breadcrumb->toJson());
    }

    public function testMissingAndInvalidValues(): void
    {
        self::assertSame(
            ['missing_required itemListElement'],
            self::errors(StructuredData::breadcrumb()->validate()),
        );
        self::assertSame(
            ['min_items itemListElement'],
            self::errors(StructuredData::breadcrumb()->item('Home', 'https://example.com/')->validate()),
        );
        self::assertSame(
            [
                'invalid_url itemListElement[1].item',
                'missing_required itemListElement[0].item',
                'missing_one_of itemListElement[2].name|itemListElement[2].item.name',
            ],
            self::errors(
                StructuredData::breadcrumb()
                    ->item('Home', null)
                    ->item('Books', '/books')
                    ->item(null, 'https://example.com/a')
                    ->validate(),
            ),
        );
    }

    public function testAListIsNotATrail(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('name => url');

        StructuredData::blogPost()->breadcrumb(['Home', 'Blog']);
    }
}
