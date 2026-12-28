<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Tests\Meta;

use DateTimeImmutable;
use ElePHPant\StructuredData\Meta\Meta;
use ElePHPant\StructuredData\StructuredData;
use InvalidArgumentException;

final class MetaTest extends MetaTestCase
{
    public function testAPageWithoutARecipe(): void
    {
        $meta = StructuredData::meta()->title('Contact')->description('Talk to us')->url('https://example.com/contact');

        self::assertSame(['Contact'], self::values($meta, 'title'));
        self::assertSame(['https://example.com/contact'], self::values($meta, 'canonical'));
        self::assertSame(['https://example.com/contact'], self::values($meta, 'og:url'));
        self::assertSame([], self::values($meta, 'og:type'));
        self::assertSame(['summary'], self::values($meta, 'twitter:card'));
    }

    public function testManualWinsOverRecipeWhichWinsOverDefault(): void
    {
        $post = StructuredData::article()->description('From the recipe');
        $meta = $post->meta()->defaultDescription('Default')->defaultImage('https://example.com/d.jpg');

        self::assertSame(['From the recipe'], self::values($meta, 'description'));
        self::assertSame(['https://example.com/d.jpg'], self::values($meta, 'og:image'));

        $meta->description('First')->description('Last');
        self::assertSame(['Last'], self::values($meta, 'description'));

        $meta->description(null);
        self::assertSame(['From the recipe'], self::values($meta, 'description'));

        $post->image('https://example.com/r.jpg');
        self::assertSame(['https://example.com/r.jpg'], self::values($meta, 'og:image'));

        self::assertSame(['Default'], self::values(StructuredData::meta()->defaultDescription('Default'), 'description'));
        self::assertSame(
            ['https://example.com/u'],
            self::values(StructuredData::meta()->defaultUrl('https://example.com/u'), 'canonical'),
        );
    }

    public function testTitleFormatAppliesToTheTitleElementOnly(): void
    {
        $meta = StructuredData::meta()->titleFormat('{title} | Acme')->title('Contact');

        self::assertSame(['Contact | Acme'], self::values($meta, 'title'));
        self::assertSame(['Contact'], self::values($meta, 'og:title'));
        self::assertSame(['Contact'], self::values($meta, 'twitter:title'));

        self::assertSame(['Contact'], self::values($meta->withoutTitleFormat(), 'title'));
        self::assertSame('', StructuredData::meta()->titleFormat('{title} | Acme')->toHtml());
    }

    public function testATitleFormatNeedsThePlaceholder(): void
    {
        $this->expectException(InvalidArgumentException::class);

        StructuredData::meta()->titleFormat('%s | Acme');
    }

    public function testWithoutTitleKeepsTheSocialTitles(): void
    {
        $meta = StructuredData::meta()->title('Contact')->withoutTitle();

        self::assertSame([], self::values($meta, 'title'));
        self::assertSame(['Contact'], self::values($meta, 'og:title'));
    }

    public function testRobots(): void
    {
        $meta = StructuredData::meta()->noindex();

        self::assertSame('<meta name="robots" content="noindex">', $meta->toHtml());

        $meta->nofollow()->maxImagePreview('large')->maxSnippet(-1)->maxSnippet(50)->maxVideoPreview(0)->robots('noimageindex', 'NOINDEX');

        self::assertSame(
            ['noindex, nofollow, max-image-preview:large, max-snippet:50, max-video-preview:0, noimageindex'],
            self::values($meta, 'robots'),
        );
    }

    public function testTheLastOfOppositeRobotsDirectivesWins(): void
    {
        self::assertSame(['index'], self::values(StructuredData::meta()->noindex()->robots('index'), 'robots'));
        self::assertSame(['noindex'], self::values(StructuredData::meta()->robots('index')->noindex(), 'robots'));
        self::assertSame(['follow'], self::values(StructuredData::meta()->nofollow()->robots('follow'), 'robots'));
        self::assertSame(['nofollow'], self::values(StructuredData::meta()->robots('follow')->nofollow(), 'robots'));
        self::assertSame(['all'], self::values(StructuredData::meta()->robots('none')->robots('all'), 'robots'));
        self::assertSame(['none'], self::values(StructuredData::meta()->robots('all')->robots('none'), 'robots'));
    }

    /** "none" is "noindex, nofollow", so taking one of them back keeps the other. */
    public function testADirectiveTakesBackItsPartOfNone(): void
    {
        self::assertSame(['nofollow, index'], self::values(StructuredData::meta()->robots('none')->robots('index'), 'robots'));
        self::assertSame(['noindex, follow'], self::values(StructuredData::meta()->robots('none')->robots('follow'), 'robots'));
        self::assertSame(['none'], self::values(StructuredData::meta()->robots('index', 'follow')->robots('none'), 'robots'));
    }

    public function testAllTakesBackEveryRestriction(): void
    {
        self::assertSame(['all'], self::values(StructuredData::meta()->noindex()->nofollow()->robots('all'), 'robots'));
        self::assertSame(
            ['follow, all'],
            self::values(StructuredData::meta()->robots('none')->robots('follow')->robots('all'), 'robots'),
        );
    }

    public function testTheRobotsTagSetByNameReplacesTheDirectives(): void
    {
        self::assertSame([], self::values(StructuredData::meta()->noindex()->name('robots', null), 'robots'));
        self::assertSame(
            ['nofollow'],
            self::values(StructuredData::meta()->noindex()->name('robots', 'index')->nofollow(), 'robots'),
        );
        // A variant with attributes is one more tag and leaves the directives.
        self::assertSame(
            ['noindex'],
            self::values(StructuredData::meta()->noindex()->name('robots', null, ['data-bot' => 'a']), 'robots'),
        );
    }

    public function testAnUnknownImagePreviewSizeIsRefused(): void
    {
        $this->expectException(InvalidArgumentException::class);

        StructuredData::meta()->maxImagePreview('huge');
    }

    public function testHreflang(): void
    {
        $meta = StructuredData::meta()
            ->locale('pt-BR')
            ->alternate('pt_br', 'https://example.com/pt')
            ->alternate('en-US', 'https://example.com/en')
            ->alternate('zh-hant-tw', 'https://example.com/zh')
            ->alternate('es', 'https://example.com/es')
            ->alternate('X-Default', 'https://example.com/')
            ->alternate('en-US', 'https://example.com/en');

        self::assertStringContainsString(
            '<link rel="alternate" hreflang="pt-BR" href="https://example.com/pt">',
            $meta->toHtml(),
        );
        self::assertStringContainsString('hreflang="zh-Hant-TW"', $meta->toHtml());
        self::assertStringContainsString('hreflang="x-default"', $meta->toHtml());
        self::assertCount(5, self::values($meta, 'alternate'));
        self::assertSame(['pt_BR'], self::values($meta, 'og:locale'));
        self::assertSame(['en_US', 'zh_TW'], self::values($meta, 'og:locale:alternate'));
        self::assertSame(['fr_FR'], self::values($meta->localeAlternate('fr-FR'), 'og:locale:alternate'));
    }

    public function testImagesKeepTheirOrderAndProperties(): void
    {
        $meta = StructuredData::article()->image('https://example.com/recipe.jpg')->meta()
            ->image('https://example.com/a.jpg', width: 1200, height: 630, alt: 'A', type: 'image/jpeg', secureUrl: 'https://example.com/a.jpg')
            ->image('https://example.com/b.jpg', alt: 'B')
            ->image(null);
        $properties = [];

        foreach ($meta->toArray() as $tag) {
            if (str_starts_with((string) ($tag['attributes']['property'] ?? ''), 'og:image')) {
                $properties[] = $tag['attributes']['property'] . '=' . $tag['attributes']['content'];
            }
        }

        self::assertSame([
            'og:image=https://example.com/a.jpg',
            'og:image:secure_url=https://example.com/a.jpg',
            'og:image:type=image/jpeg',
            'og:image:width=1200',
            'og:image:height=630',
            'og:image:alt=A',
            'og:image=https://example.com/b.jpg',
            'og:image:alt=B',
        ], $properties);
        self::assertSame(['https://example.com/a.jpg'], self::values($meta, 'twitter:image'));
        self::assertSame(['A'], self::values($meta, 'twitter:image:alt'));
    }

    public function testVideoAndAudio(): void
    {
        $meta = StructuredData::meta()
            ->video('https://example.com/v.mp4', type: 'video/mp4', width: 640, height: 360)
            ->audio('https://example.com/a.mp3', type: 'audio/mpeg');

        self::assertSame(['https://example.com/v.mp4'], self::values($meta, 'og:video'));
        self::assertSame(['640'], self::values($meta, 'og:video:width'));
        self::assertSame(['audio/mpeg'], self::values($meta, 'og:audio:type'));
    }

    public function testArticleProfileAndTwitterByHand(): void
    {
        $meta = StructuredData::meta()
            ->type('article')
            ->siteName('Acme')
            ->publishedTime(new DateTimeImmutable('2026-12-01T10:00:00+00:00'))
            ->modifiedTime('2026-12-02')
            ->expirationTime('2027-01-01')
            ->section('Tech')
            ->articleTag('php', 'seo')
            ->author('Ana', 'https://example.com/ana')
            ->profile(firstName: 'Ana', username: 'ana', gender: 'female')
            ->twitterCard('summary')
            ->twitterSite('acme')
            ->twitterCreator('@ana');

        self::assertSame(['Acme'], self::values($meta, 'og:site_name'));
        self::assertSame(['2026-12-01T10:00:00+00:00'], self::values($meta, 'article:published_time'));
        self::assertSame(['2027-01-01'], self::values($meta, 'article:expiration_time'));
        self::assertSame(['php', 'seo'], self::values($meta, 'article:tag'));
        self::assertSame(['Ana'], self::values($meta, 'author'));
        self::assertSame(['https://example.com/ana'], self::values($meta, 'article:author'));
        self::assertSame(['ana'], self::values($meta, 'profile:username'));
        self::assertSame(['summary'], self::values($meta, 'twitter:card'));
        self::assertSame(['@acme'], self::values($meta, 'twitter:site'));
        self::assertSame(['@ana'], self::values($meta, 'twitter:creator'));
    }

    public function testEachNetworkCanSayItsOwn(): void
    {
        $meta = StructuredData::article()->headline('Page')->image('https://example.com/a.jpg')->meta()
            ->image('https://example.com/a.jpg', alt: 'A')
            ->og('title', 'For Open Graph')
            ->twitter('twitter:image', 'https://example.com/x.jpg');

        self::assertSame(['Page'], self::values($meta, 'title'));
        self::assertSame(['For Open Graph'], self::values($meta, 'og:title'));
        self::assertSame(['Page'], self::values($meta, 'twitter:title'));
        self::assertSame(['https://example.com/x.jpg'], self::values($meta, 'twitter:image'));
        self::assertSame([], self::values($meta, 'twitter:image:alt'));
        self::assertSame(['https://example.com/a.jpg'], self::values($meta, 'og:image'));

        $meta->og('image', 'https://example.com/o.jpg');
        self::assertSame(['https://example.com/o.jpg'], self::values($meta, 'og:image'));
        self::assertSame([], self::values($meta, 'og:image:alt'));
    }

    public function testGenericTagsReplaceAndRepeat(): void
    {
        $meta = StructuredData::meta()
            ->description('Typed')
            ->name('description', 'Generic')
            ->name('theme-color', '#fff', ['media' => '(prefers-color-scheme: light)'])
            ->name('theme-color', '#000', ['media' => '(prefers-color-scheme: dark)'])
            ->property('video:actor', ['https://example.com/a', 'https://example.com/b'])
            ->name('og:determiner', 'the')
            ->property('fb:app_id', '1')
            ->property('fb:app_id', '2')
            ->name('gone', 'x')
            ->name('gone', null);

        self::assertSame(['Generic'], self::values($meta, 'description'));
        self::assertSame(['#fff', '#000'], self::values($meta, 'theme-color'));
        self::assertCount(2, self::values($meta, 'video:actor'));
        self::assertStringContainsString('<meta property="og:determiner" content="the">', $meta->toHtml());
        self::assertSame(['2'], self::values($meta, 'fb:app_id'));
        self::assertSame([], self::values($meta, 'gone'));
        self::assertStringContainsString(
            '<meta name="theme-color" content="#000" media="(prefers-color-scheme: dark)">',
            $meta->toHtml(),
        );
    }

    public function testLinks(): void
    {
        $meta = StructuredData::meta()
            ->url('https://example.com/a')
            ->link('canonical', 'https://example.com/b')
            ->link('preload', '/a.woff2', ['as' => 'font', 'crossorigin' => true])
            ->link('preload', '/b.woff2', ['as' => 'font'])
            ->link('preload', '/b.woff2', ['as' => 'font'])
            ->link('alternate', 'https://example.com/pt', ['hreflang' => 'pt_BR'])
            ->link('alternate', '/feed.xml', ['type' => 'application/rss+xml']);

        self::assertSame(['https://example.com/b'], self::values($meta, 'canonical'));
        self::assertSame(['/a.woff2', '/b.woff2'], self::values($meta, 'preload'));
        self::assertStringContainsString('<link rel="preload" href="/a.woff2" as="font" crossorigin>', $meta->toHtml());
        self::assertStringContainsString('hreflang="pt-BR"', $meta->toHtml());
        self::assertStringContainsString('type="application/rss+xml"', $meta->toHtml());
    }

    public function testAKeyWrittenByHandDoesNotRepeatANumberedOne(): void
    {
        $keys = array_column(StructuredData::meta()->name('foo', ['A', 'B'])->name('foo:2', 'C')->toArray(), 'key');

        self::assertSame(array_values(array_unique($keys)), $keys);
        self::assertSame(['foo', 'foo:2'], array_slice($keys, 0, 2));
    }

    public function testTheArrayFormHasOneUniqueKeyPerTag(): void
    {
        $meta = StructuredData::meta()->title('T')->url('https://example.com')->articleTag('a', 'b')
            ->alternate('en', 'https://example.com');
        $tags = $meta->toArray();
        $keys = array_column($tags, 'key');

        self::assertSame('T', $tags[0]['content'] ?? null);
        self::assertSame(
            ['tag' => 'link', 'key' => 'canonical', 'attributes' => ['rel' => 'canonical', 'href' => 'https://example.com']],
            $tags[1],
        );
        self::assertContains('alternate:en', $keys);
        self::assertContains('article:tag', $keys);
        self::assertContains('article:tag:2', $keys);
        self::assertSame(array_values(array_unique($keys)), $keys);
    }

    public function testEveryValueIsEscaped(): void
    {
        $attack = '"\'></title><script>alert(1)</script>&';
        $meta = StructuredData::meta()
            ->title($attack)
            ->description($attack)
            ->url($attack)
            ->image($attack, alt: $attack)
            ->alternate($attack, $attack)
            ->name($attack, $attack, ['data-x' => $attack])
            ->property($attack, $attack)
            ->link($attack, $attack);
        $html = $meta->toHtml();

        self::assertStringNotContainsString('<script', $html);
        self::assertSame(1, substr_count($html, '</title>'));
        self::assertStringNotContainsString($attack, $html);
        self::assertSame(0, preg_match('~="[^"]*[<>]~', $html));
        self::assertSame([$attack], self::values($meta, 'description'));
    }

    public function testInvalidUtf8IsSubstituted(): void
    {
        $meta = StructuredData::meta()->title("a\xFFb");

        self::assertStringContainsString("<title>a\u{FFFD}b</title>", $meta->toHtml());
        self::assertSame(["a\u{FFFD}b"], self::values($meta, 'og:title'));
        self::assertJson((string) json_encode($meta->toArray(), JSON_THROW_ON_ERROR));
    }

    public function testAttributeNamesThatCouldRunOrBreakMarkupAreRefused(): void
    {
        foreach (['onload', 'ONERROR', 'a b', 'x>', '"', 'href', 'content', 'property'] as $name) {
            try {
                (new Meta())->link('preload', '/a', [$name => 'x']);
                self::fail($name . ' was accepted');
            } catch (InvalidArgumentException) {
                $this->addToAssertionCount(1);
            }
        }
    }
}
