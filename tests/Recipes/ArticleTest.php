<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Tests\Recipes;

use ElePHPant\StructuredData\Schema;
use ElePHPant\StructuredData\StructuredData;

final class ArticleTest extends RecipeTestCase
{
    public function testGoogleExample(): void
    {
        $article = StructuredData::newsArticle()
            ->headline('Title of a News Article')
            ->image(
                'https://example.com/photos/1x1/photo.jpg',
                'https://example.com/photos/4x3/photo.jpg',
                'https://example.com/photos/16x9/photo.jpg',
            )
            ->datePublished('2024-01-05T08:00:00+08:00')
            ->dateModified('2024-02-05T09:20:00+08:00')
            ->author(name: 'Jane Doe', url: 'https://example.com/profile/janedoe123')
            ->author(name: 'John Doe', url: 'https://example.com/profile/johndoe123');

        self::assertRenders(<<<'JSON'
            {
              "@context": "https://schema.org",
              "@type": "NewsArticle",
              "headline": "Title of a News Article",
              "image": [
                "https://example.com/photos/1x1/photo.jpg",
                "https://example.com/photos/4x3/photo.jpg",
                "https://example.com/photos/16x9/photo.jpg"
               ],
              "datePublished": "2024-01-05T08:00:00+08:00",
              "dateModified": "2024-02-05T09:20:00+08:00",
              "author": [{
                  "@type": "Person",
                  "name": "Jane Doe",
                  "url": "https://example.com/profile/janedoe123"
                },{
                  "@type": "Person",
                  "name": "John Doe",
                  "url": "https://example.com/profile/johndoe123"
              }]
            }
            JSON, $article);
        self::assertSame([], $article->validate()->issues());
    }

    public function testPaywalledGoogleExample(): void
    {
        $article = StructuredData::newsArticle()
            ->headline('Article headline')
            ->image('https://example.org/thumbnail1.jpg')
            ->datePublished('2025-02-05T08:00:00+08:00')
            ->dateModified('2025-02-05T09:20:00+08:00')
            ->author(name: 'John Doe', url: 'https://example.com/profile/johndoe123')
            ->description('A most wonderful article')
            ->paywalled('.paywall');

        self::assertRenders(<<<'JSON'
            {
              "@context": "https://schema.org",
              "@type": "NewsArticle",
              "headline": "Article headline",
              "image": "https://example.org/thumbnail1.jpg",
              "datePublished": "2025-02-05T08:00:00+08:00",
              "dateModified": "2025-02-05T09:20:00+08:00",
              "author": {
                "@type": "Person",
                "name": "John Doe",
                "url": "https://example.com/profile/johndoe123"
              },
              "description": "A most wonderful article",
              "isAccessibleForFree": false,
              "hasPart":
                {
                "@type": "WebPageElement",
                "isAccessibleForFree": false,
                "cssSelector" : ".paywall"
                }
            }
            JSON, $article);
        self::assertSame([], $article->validate()->issues());
    }

    public function testSeveralPaywalledSections(): void
    {
        $article = StructuredData::newsArticle()->paywalled('.section1', '.section2');

        self::assertStringContainsString(
            '"hasPart":[{"@type":"WebPageElement","isAccessibleForFree":false,"cssSelector":".section1"},'
            . '{"@type":"WebPageElement","isAccessibleForFree":false,"cssSelector":".section2"}]',
            $article->toJson(),
        );
    }

    public function testPaywallSelectorsMustBeClasses(): void
    {
        $report = StructuredData::newsArticle()->paywalled('#main', '.ok', 'div .x')->validate();

        self::assertSame(['invalid_format hasPart[0].cssSelector', 'invalid_format hasPart[2].cssSelector'], self::errors($report));
    }

    public function testAnEmptySelectorDoesNotMarkThePageAsPaywalled(): void
    {
        self::assertSame(
            '{"@context":"https://schema.org","@type":"NewsArticle"}',
            StructuredData::newsArticle(['paywalled' => null])->toJson(),
        );
    }

    public function testNothingIsRequiredAndRecommendedPropertiesAreWarnings(): void
    {
        foreach (['article', 'blogPost', 'newsArticle'] as $recipe) {
            $report = StructuredData::$recipe()->validate();

            self::assertTrue($report->passes());
            self::assertSame(
                [
                    'missing_recommended author',
                    'missing_recommended dateModified',
                    'missing_recommended datePublished',
                    'missing_recommended headline',
                    'missing_recommended image',
                ],
                self::warnings($report),
            );
        }
    }

    public function testAuthorWithoutNameOrLink(): void
    {
        $report = StructuredData::blogPost()->author(Schema::person()->set('jobTitle', 'x'))->validate();

        self::assertContains('missing_recommended author.name', self::warnings($report));
        self::assertContains('missing_recommended author.url|author.sameAs', self::warnings($report));
    }

    public function testBadDatesAndUrlsAreErrors(): void
    {
        $report = StructuredData::article()
            ->datePublished('28/12/2026')
            ->dateModified('2026')
            ->url('/a')
            ->image('a.png')
            ->author('Ann', '/ann')
            ->validate();

        self::assertSame(
            [
                'invalid_date datePublished',
                'invalid_date dateModified',
                'invalid_url url',
                'invalid_url image',
                'invalid_url author.url',
            ],
            self::errors($report),
        );
    }

    public function testTheOtherProperties(): void
    {
        $post = StructuredData::blogPost()
            ->section('PHP')
            ->keywords('a', 'b')
            ->language('pt-BR')
            ->wordCount(10)
            ->mainEntityOfPage('https://site.com/post')
            ->datePublished(new \DateTimeImmutable('2026-12-28T10:00:00-03:00'))
            ->publisher(name: 'Acme', url: 'https://site.com/', logo: 'https://site.com/logo.png');

        self::assertRenders(<<<'JSON'
            {
              "@context": "https://schema.org",
              "@type": "BlogPosting",
              "articleSection": "PHP",
              "keywords": ["a", "b"],
              "inLanguage": "pt-BR",
              "wordCount": 10,
              "mainEntityOfPage": {"@type": "WebPage", "@id": "https://site.com/post"},
              "datePublished": "2026-12-28T10:00:00-03:00",
              "publisher": {
                "@type": "Organization",
                "name": "Acme",
                "url": "https://site.com/",
                "logo": "https://site.com/logo.png"
              }
            }
            JSON, $post);
        self::assertNotContains('unknown_property', array_column($post->validate()->warnings(), 'code'));
    }
}
