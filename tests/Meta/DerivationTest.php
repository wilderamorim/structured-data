<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Tests\Meta;

use DateTimeImmutable;
use ElePHPant\StructuredData\Schema;
use ElePHPant\StructuredData\StructuredData;
use InvalidArgumentException;

final class DerivationTest extends MetaTestCase
{
    public function testAnArticleGivesTheWholeHead(): void
    {
        $post = StructuredData::blogPost()
            ->headline('Hello')
            ->description('A first post')
            ->url('https://example.com/hello')
            ->image('https://example.com/a.jpg', 'https://example.com/b.jpg');

        $expected = <<<'HTML'
            <title>Hello</title>
            <meta name="description" content="A first post">
            <link rel="canonical" href="https://example.com/hello">
            <meta property="og:title" content="Hello">
            <meta property="og:type" content="article">
            <meta property="og:url" content="https://example.com/hello">
            <meta property="og:image" content="https://example.com/a.jpg">
            <meta property="og:description" content="A first post">
            <meta name="twitter:card" content="summary_large_image">
            <meta name="twitter:title" content="Hello">
            <meta name="twitter:description" content="A first post">
            <meta name="twitter:image" content="https://example.com/a.jpg">
            HTML;

        self::assertSame($expected, $post->meta()->toHtml());
        self::assertSame($expected, (string) $post->meta());
    }

    public function testTheRecipeItselfRendersAsBefore(): void
    {
        $post = StructuredData::blogPost()->headline('Hello')->url('https://example.com/hello');
        $before = (string) $post;
        $post->meta()->title('Other')->noindex();

        self::assertSame($before, (string) $post);
    }

    public function testTheMetaReadsTheRecipeWhenItIsRendered(): void
    {
        $post = StructuredData::article();
        $meta = $post->meta();
        $post->headline('Later');

        self::assertSame(['Later'], self::values($meta, 'title'));
    }

    public function testTitleComesFromHeadlineThenTitleThenName(): void
    {
        $job = StructuredData::jobPosting()->title('Developer');
        $product = StructuredData::product()->name('Chair');
        $article = StructuredData::article()->headline('Headline')->with(static fn($node) => $node->set('name', 'Name'));

        self::assertSame(['Developer'], self::values($job->meta(), 'og:title'));
        self::assertSame(['Chair'], self::values($product->meta(), 'og:title'));
        self::assertSame(['Headline'], self::values($article->meta(), 'og:title'));
        self::assertSame(['website'], self::values($product->meta(), 'og:type'));
        self::assertSame(['summary'], self::values($product->meta(), 'twitter:card'));
    }

    public function testNothingIsInventedForAnEmptyRecipe(): void
    {
        self::assertSame(['website'], self::values(StructuredData::product()->meta(), 'og:type'));
        self::assertCount(1, StructuredData::product()->meta()->toArray());
        self::assertSame('', StructuredData::meta()->toHtml());
        self::assertSame([], StructuredData::meta()->toArray());
    }

    public function testArticleProperties(): void
    {
        $meta = StructuredData::newsArticle()
            ->headline('News')
            ->datePublished(new DateTimeImmutable('2026-12-01T10:00:00-03:00'))
            ->dateModified('2026-12-02')
            ->section('Tech', 'Other')
            ->keywords('php, laravel', 'seo')
            ->author('Ana Souza', 'https://example.com/ana')
            ->author('Bia')
            ->author(StructuredData::organization()->name('Acme')->url('https://example.com'))
            ->meta();

        self::assertSame(['2026-12-01T10:00:00-03:00'], self::values($meta, 'article:published_time'));
        self::assertSame(['2026-12-02'], self::values($meta, 'article:modified_time'));
        self::assertSame(['Tech'], self::values($meta, 'article:section'));
        self::assertSame(['php', 'laravel', 'seo'], self::values($meta, 'article:tag'));
        self::assertSame(['https://example.com/ana'], self::values($meta, 'article:author'));
        self::assertSame(['Ana Souza', 'Bia', 'Acme'], self::values($meta, 'author'));
    }

    public function testArticlePropertiesAreLeftOutWhenTheTypeIsChanged(): void
    {
        $meta = StructuredData::article()->datePublished('2026-12-01')->meta()->type('website');

        self::assertSame([], self::values($meta, 'article:published_time'));
    }

    public function testAPersonWithASecondTypeKeepsTheProfile(): void
    {
        $person = StructuredData::person()->name('Ann')->url('https://example.com/ann');
        $person->node()->addType('Patient');
        $meta = StructuredData::article()->headline('H')->author($person)->meta();

        self::assertSame(['https://example.com/ann'], self::values($meta, 'article:author'));
    }

    public function testAProfilePageDescribesItsPerson(): void
    {
        $person = StructuredData::person()
            ->name('Ana Souza')
            ->description('Developer')
            ->image('https://example.com/ana.jpg')
            ->url('https://elsewhere.example/ana')
            ->with(static fn($node) => $node->set('givenName', 'Ana')->set('familyName', 'Souza'));
        $page = StructuredData::profilePage()->url('https://example.com/ana')->mainEntity($person);
        $meta = $page->meta();

        self::assertSame(['profile'], self::values($meta, 'og:type'));
        self::assertSame(['Ana Souza'], self::values($meta, 'og:title'));
        self::assertSame(['Developer'], self::values($meta, 'description'));
        self::assertSame(['https://example.com/ana.jpg'], self::values($meta, 'og:image'));
        self::assertSame(['https://example.com/ana'], self::values($meta, 'og:url'));
        self::assertSame(['Ana'], self::values($meta, 'profile:first_name'));
        self::assertSame(['Souza'], self::values($meta, 'profile:last_name'));
        self::assertSame(['profile'], self::values($person->meta(), 'og:type'));
        self::assertSame(['Ana'], self::values($person->meta(), 'profile:first_name'));
    }

    public function testAnImageObjectGivesItsAddressAndMeasures(): void
    {
        $image = Schema::imageObject()
            ->set('contentUrl', 'https://example.com/a.webp')
            ->set('width', 1200)
            ->set('height', '630')
            ->set('encodingFormat', 'image/webp')
            ->set('name', 'Not an alternative text');
        $meta = StructuredData::article()->image($image, 'https://example.com/b.jpg')->meta();

        self::assertSame(['https://example.com/a.webp'], self::values($meta, 'og:image'));
        self::assertSame(['image/webp'], self::values($meta, 'og:image:type'));
        self::assertSame(['1200'], self::values($meta, 'og:image:width'));
        self::assertSame(['630'], self::values($meta, 'og:image:height'));
        self::assertSame([], self::values($meta, 'og:image:alt'));
    }

    public function testAVideoRecipeGivesOgVideoAndItsThumbnail(): void
    {
        $meta = StructuredData::video()
            ->name('Demo')
            ->thumbnailUrl('https://example.com/thumb.jpg')
            ->contentUrl('https://example.com/demo.mp4')
            ->embedUrl('https://example.com/player')
            ->meta();

        self::assertSame(['https://example.com/demo.mp4'], self::values($meta, 'og:video'));
        self::assertSame(['https://example.com/thumb.jpg'], self::values($meta, 'og:image'));

        $embed = StructuredData::video()->embedUrl('https://example.com/player')->meta();

        self::assertSame(['https://example.com/player'], self::values($embed, 'og:video'));
    }

    public function testFromDoesNotAcceptMeta(): void
    {
        $this->expectException(InvalidArgumentException::class);

        StructuredData::blogPost(['meta' => ['title' => 'x']]);
    }
}
