<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Tests\Laravel;

use ElePHPant\StructuredData\Laravel\Facades\StructuredData as Facade;
use ElePHPant\StructuredData\Laravel\PageGraph;
use ElePHPant\StructuredData\StructuredData;
use Illuminate\Routing\Router;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Log;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;

final class MetaTagsTest extends TestCase
{
    protected function defineRoutes($router): void
    {
        self::assertInstanceOf(Router::class, $router);
        $router->get('{any?}', static fn(): string => Blade::render('@metaTags'))->where('any', '.*');
    }

    /**
     * @param array<string, mixed> $values
     */
    private function meta(array $values): void
    {
        foreach ($values as $key => $value) {
            config(['structured-data.meta.' . $key => $value]);
        }

        app()->forgetScopedInstances();
    }

    public function testTheDirectivePrintsNothingWithoutPageMetaOrConfig(): void
    {
        config(['app.url' => 'https://acme.test', 'app.name' => 'Acme']);

        self::assertSame('', Blade::render('@metaTags'));
        self::assertSame('', $this->get('https://acme.test/about')->getContent());
    }

    public function testConfigDefaultsPrintOnlyThroughTheDirective(): void
    {
        $this->meta(['site_name' => 'Acme', 'description' => 'We make things.']);
        Facade::add(StructuredData::organization(['name' => 'Acme']));

        self::assertStringNotContainsString('<meta', Blade::render('@structuredData'));
        self::assertStringContainsString('<meta property="og:site_name" content="Acme">', Blade::render('@metaTags'));
        self::assertStringContainsString('<meta name="description" content="We make things.">', Blade::render('@metaTags'));
    }

    public function testConfigFillsSiteNameLocaleTitleFormatTwitterAndVerification(): void
    {
        $this->meta([
            'site_name' => 'Acme',
            'locale' => 'pt-BR',
            'title_format' => '{title} | Acme',
            'twitter' => ['site' => 'acme', 'creator' => '@ann'],
            'verification' => ['google' => 'g-token', 'bing' => 'b-token', 'custom-check' => 'c-token', 'yandex' => null],
        ]);
        Facade::meta()->title('Contact');
        $html = Blade::render('@metaTags');

        foreach ([
            '<title>Contact | Acme</title>',
            '<meta property="og:title" content="Contact">',
            '<meta property="og:site_name" content="Acme">',
            '<meta property="og:locale" content="pt_BR">',
            '<meta name="twitter:site" content="@acme">',
            '<meta name="twitter:creator" content="@ann">',
            '<meta name="google-site-verification" content="g-token">',
            '<meta name="msvalidate.01" content="b-token">',
            '<meta name="custom-check" content="c-token">',
        ] as $tag) {
            self::assertStringContainsString($tag, $html);
        }

        self::assertStringNotContainsString('yandex', $html);
    }

    public function testAVerificationTokenOfZeroIsWritten(): void
    {
        $this->meta(['verification' => ['custom-check' => '0']]);

        self::assertStringContainsString('<meta name="custom-check" content="0">', Blade::render('@metaTags'));
    }

    public function testAVerificationListWritesNoTagNamedByNumber(): void
    {
        $this->meta(['verification' => ['loose-token', 'google' => 'g-token']]);
        $html = Blade::render('@metaTags');

        self::assertStringContainsString('<meta name="google-site-verification" content="g-token">', $html);
        self::assertStringNotContainsString('loose-token', $html);
    }

    public function testThePageWinsOverTheConfig(): void
    {
        $this->meta(['site_name' => 'Acme', 'title_format' => '{title} | Acme', 'description' => 'Default.']);
        Facade::meta()->title('Home')->withoutTitleFormat()->siteName('Other')->description('Own.');
        $html = Blade::render('@metaTags');

        self::assertStringContainsString('<title>Home</title>', $html);
        self::assertStringContainsString('content="Other"', $html);
        self::assertStringContainsString('content="Own."', $html);
        self::assertStringNotContainsString('Default.', $html);

        // Null gives the configured value back.
        Facade::meta()->siteName(null);
        self::assertStringContainsString('<meta property="og:site_name" content="Acme">', Blade::render('@metaTags'));
    }

    public function testARecipeWinsOverTheDefaultsAndIsNotChanged(): void
    {
        $this->meta(['description' => 'Default.', 'image' => '/default.png']);
        $recipe = StructuredData::blogPost()->headline('Hi')->description('From the recipe.')
            ->image('https://acme.test/post.png');
        $before = serialize($recipe);

        Facade::meta($recipe);
        $html = Blade::render('@metaTags');

        self::assertStringContainsString('<title>Hi</title>', $html);
        self::assertStringContainsString('content="From the recipe."', $html);
        self::assertStringContainsString('content="https://acme.test/post.png"', $html);
        self::assertStringNotContainsString('default.png', $html);
        self::assertSame($before, serialize($recipe));
    }

    public function testARecipeGivenLaterKeepsWhatWasSetByHand(): void
    {
        Facade::meta()->title('By hand');
        Facade::meta(StructuredData::article()->headline('Recipe')->description('Said by it.'));

        $html = (string) Facade::meta();

        self::assertStringContainsString('<title>By hand</title>', $html);
        self::assertStringContainsString('Said by it.', $html);
    }

    #[DataProvider('images')]
    public function testAConfiguredImageIsMadeAbsoluteWithTheAppUrl(mixed $image, string $expected): void
    {
        config(['app.url' => 'https://acme.test/shop/']);
        $this->meta(['image' => $image]);

        self::assertStringContainsString(
            sprintf('<meta property="og:image" content="%s">', $expected),
            Blade::render('@metaTags'),
        );
    }

    /**
     * @return iterable<string, array{mixed, string}>
     */
    public static function images(): iterable
    {
        yield 'path from the root' => ['/img/a.png', 'https://acme.test/shop/img/a.png'];
        yield 'relative path' => ['img/a.png', 'https://acme.test/shop/img/a.png'];
        yield 'absolute' => ['http://cdn.test/a.png', 'http://cdn.test/a.png'];
        yield 'without scheme' => ['//cdn.test/a.png', 'https://cdn.test/a.png'];
        yield 'array' => [['url' => '/a.png', 'alt' => 'Logo'], 'https://acme.test/shop/a.png'];
    }

    public function testAConfiguredImageKeepsWhatDescribesIt(): void
    {
        config(['app.url' => 'https://acme.test']);
        $this->meta(['image' => ['url' => '/a.png', 'width' => 1200, 'height' => '630', 'alt' => 'Logo']]);
        $html = Blade::render('@metaTags');

        self::assertStringContainsString('<meta property="og:image:width" content="1200">', $html);
        self::assertStringContainsString('<meta property="og:image:height" content="630">', $html);
        self::assertStringContainsString('<meta property="og:image:alt" content="Logo">', $html);
    }

    public function testTheCurrentUrlIsNotTheCanonicalUnlessAsked(): void
    {
        $this->meta(['site_name' => 'Acme']);

        self::assertStringNotContainsString('canonical', (string) $this->get('https://acme.test/about')->getContent());
    }

    public function testTheCurrentUrlAsCanonicalKeepsOnlyTheConfiguredQuery(): void
    {
        $this->meta(['canonical' => ['current_url' => true]]);

        $html = (string) $this->get('https://acme.test/blog?utm_source=x&page=2&q=%22')->getContent();

        self::assertStringContainsString('<link rel="canonical" href="https://acme.test/blog?page=2">', $html);
        self::assertStringContainsString('<meta property="og:url" content="https://acme.test/blog?page=2">', $html);
    }

    public function testTheKeptQueryParametersAreConfigurable(): void
    {
        $this->meta(['canonical' => ['current_url' => true, 'keep_query' => ['tag', 'q']]]);

        $html = (string) $this->get('https://acme.test/blog?page=2&q=%22%3E&tag%5B0%5D=a&utm=1')->getContent();

        self::assertStringContainsString(
            '<link rel="canonical" href="https://acme.test/blog?tag%5B0%5D=a&amp;q=%22%3E">',
            $html,
        );
    }

    public function testTheRecipeAndTheUrlSetByHandWinOverTheCurrentUrl(): void
    {
        $this->meta(['canonical' => ['current_url' => true]]);
        Facade::meta(StructuredData::article()->url('https://acme.test/post'));

        self::assertStringContainsString('href="https://acme.test/post"', Blade::render('@metaTags'));

        Facade::meta()->url('https://acme.test/other');

        self::assertStringContainsString('href="https://acme.test/other"', Blade::render('@metaTags'));
    }

    public function testAConfiguredTitleFormatWithoutThePlaceholderIsLoggedAndDropped(): void
    {
        Log::shouldReceive('warning')->once()->withArgs(
            static fn(string $message, array $context): bool => str_contains($message, 'title_format')
                && ($context['title_format'] ?? null) === '%s | Acme',
        );
        $this->meta(['title_format' => '%s | Acme']);
        Facade::meta()->title('Home');

        self::assertStringContainsString('<title>Home</title>', Blade::render('@metaTags'));
    }

    public function testAPageStillRendersWithAWrongTitleFormat(): void
    {
        $this->meta(['title_format' => 'Acme', 'site_name' => 'Acme']);

        $this->get('https://acme.test/about')->assertOk()->assertSee('og:site_name', false);
    }

    public function testATitleFormatGivenInCodeWithoutThePlaceholderThrows(): void
    {
        $this->expectException(InvalidArgumentException::class);

        Facade::meta()->titleFormat('Acme');
    }

    public function testTheDefaultImageOfThePageWinsOverTheConfiguredOne(): void
    {
        $this->meta(['image' => 'https://acme.test/site.png']);

        self::assertStringContainsString('site.png', Blade::render('@metaTags'));

        Facade::meta()->defaultImage('https://acme.test/section.png');
        $html = Blade::render('@metaTags');

        self::assertStringContainsString('<meta property="og:image" content="https://acme.test/section.png">', $html);
        self::assertStringNotContainsString('site.png', $html);
    }

    public function testNullGivesEveryConfiguredValueBack(): void
    {
        $this->meta(['description' => 'Configured.', 'twitter' => ['site' => 'acme', 'creator' => 'ann']]);
        $meta = Facade::meta()->twitterSite('@other')->twitterCreator('@bob')->defaultDescription('Section.');
        $html = $meta->toHtml();

        self::assertStringContainsString('<meta name="twitter:site" content="@other">', $html);
        self::assertStringContainsString('<meta name="twitter:creator" content="@bob">', $html);
        self::assertStringContainsString('content="Section."', $html);
        self::assertStringNotContainsString('@acme', $html);

        $html = $meta->twitterSite(null)->twitterCreator(null)->defaultDescription(null)->toHtml();

        self::assertStringContainsString('<meta name="twitter:site" content="@acme">', $html);
        self::assertStringContainsString('<meta name="twitter:creator" content="@ann">', $html);
        self::assertStringContainsString('content="Configured."', $html);
        self::assertSame(1, substr_count($html, 'twitter:site'));
    }

    public function testTheDirectiveTakesARecipeOrAnArray(): void
    {
        $recipe = StructuredData::article()->headline('From the view');

        self::assertStringContainsString(
            '<title>From the view</title>',
            Blade::render('@metaTags($recipe)', ['recipe' => $recipe]),
        );
        self::assertStringContainsString('<title>Array</title>', Blade::render("@metaTags(['title' => 'Array'])"));
    }

    public function testTheMetaIsOnePerRequest(): void
    {
        $first = Facade::meta()->title('First');

        self::assertSame($first, Facade::meta());
        self::assertSame($first, app(PageGraph::class)->meta());

        // What Octane and the queue worker do between two requests or jobs.
        app()->forgetScopedInstances();

        self::assertNotSame($first, Facade::meta());
        self::assertSame('', Blade::render('@metaTags'));
    }

    public function testTheGraphAndTheMetaDoNotTouchEachOther(): void
    {
        Facade::add(StructuredData::article()->headline('Added'));

        self::assertSame('', Blade::render('@metaTags'));

        app()->forgetScopedInstances();
        Facade::meta(['title' => 'Only meta']);

        self::assertTrue(app(PageGraph::class)->isEmpty());
        self::assertSame('', Blade::render('@structuredData'));
    }

    public function testMetaFromAnArray(): void
    {
        $page = Facade::meta([
            'title' => 'T',
            'description' => 'D',
            'url' => 'https://acme.test/t',
            'image' => ['https://acme.test/1.png', ['url' => 'https://acme.test/2.png', 'alt' => 'Two']],
            'alternate' => ['pt_BR' => 'https://acme.test/pt', 'en' => 'https://acme.test/en'],
            'author' => ['name' => 'Ann', 'url' => 'https://acme.test/ann'],
            'type' => 'article',
            'articleTag' => ['a', 'b'],
            'robots' => 'noarchive',
            'noindex' => true,
            'nofollow' => false,
            'og' => ['determiner' => 'the'],
            'twitter' => ['title' => 'On Twitter'],
            'name' => ['theme-color' => '#fff'],
            'property' => ['fb:app_id' => '1'],
            'link' => ['rel' => 'icon', 'href' => '/favicon.ico'],
        ]);
        $html = $page->toHtml();

        foreach ([
            '<title>T</title>',
            'content="https://acme.test/1.png"',
            'content="https://acme.test/2.png"',
            'content="Two"',
            'hreflang="pt-BR"',
            '<meta name="author" content="Ann">',
            '<meta property="article:author" content="https://acme.test/ann">',
            '<meta property="article:tag" content="b">',
            '<meta name="robots" content="noarchive, noindex">',
            '<meta property="og:determiner" content="the">',
            '<meta name="twitter:title" content="On Twitter">',
            '<meta name="theme-color" content="#fff">',
            '<meta property="fb:app_id" content="1">',
            '<link rel="icon" href="/favicon.ico">',
        ] as $tag) {
            self::assertStringContainsString($tag, $html);
        }
    }

    #[DataProvider('refused')]
    public function testMetaRefusesAnArrayItCannotRead(string $key, mixed $value): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage($key);

        Facade::meta([$key => $value]);
    }

    /**
     * @return iterable<string, array{string, mixed}>
     */
    public static function refused(): iterable
    {
        yield 'unknown key' => ['spaceship', 'x'];
        yield 'method that is not a setter' => ['toHtml', 'x'];
        yield 'internal method' => ['about', 'x'];
        yield 'wrong type' => ['title', ['a']];
        yield 'unknown argument' => ['image', ['src' => 'a.png']];
        yield 'not a flag' => ['noindex', 'yes'];
        yield 'not a map' => ['og', 'x'];
    }

    public function testTheArrayOfTheTagsIsReadyForInertia(): void
    {
        $this->meta(['site_name' => 'Acme']);
        Facade::meta(['title' => 'T']);

        $tags = Facade::meta()->toArray();

        self::assertContains('og:site_name', array_column($tags, 'key'));
        self::assertSame(array_unique(array_column($tags, 'key')), array_column($tags, 'key'));
        self::assertStringContainsString('"attributes":[]', (string) json_encode($tags));
    }

    public function testTheDirectiveEscapes(): void
    {
        Facade::meta()->title('</title><script>alert(1)</script>');

        self::assertStringNotContainsString('<script>', Blade::render('@metaTags'));
    }

    public function testAPublishedConfigOfVersionOneStillWorks(): void
    {
        config(['structured-data.meta' => null]);
        app()->forgetScopedInstances();

        self::assertSame('', Blade::render('@metaTags'));
    }
}
