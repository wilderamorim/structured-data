<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Tests\Meta;

use ElePHPant\StructuredData\Meta\Meta;
use ElePHPant\StructuredData\Schema;
use ElePHPant\StructuredData\StructuredData;
use InvalidArgumentException;
use stdClass;

final class PrecedenceTest extends MetaTestCase
{
    public function testATypedCallAfterAGenericOneWins(): void
    {
        $meta = StructuredData::meta()
            ->name('robots', 'index')->noindex()
            ->name('description', 'old')->og('description', 'old og')->twitter('description', 'old x')->description('new')
            ->og('title', 'old')->title('New')
            ->og('url', 'https://example.com/old')->url('https://example.com/new')
            ->property('og:type', 'book')->type('article')
            ->og('site_name', 'old')->siteName('Site')
            ->og('locale', 'old')->locale('pt_BR')
            ->property('article:tag', 'old')->articleTag('php')
            ->name('author', 'old')->author('Ana')
            ->property('article:section', 'old')->section('Tech')
            ->property('profile:username', 'old')->profile(username: 'ana')
            ->og('video', 'https://example.com/old.mp4')->video('https://example.com/new.mp4')
            ->og('image', 'https://example.com/old.jpg')->twitter('image', 'https://example.com/old-x.jpg')
            ->image('https://example.com/new.jpg');

        $expected = [
            'robots' => ['noindex'],
            'description' => ['new'],
            'og:description' => ['new'],
            'twitter:description' => ['new'],
            'og:title' => ['New'],
            'og:url' => ['https://example.com/new'],
            'og:type' => ['article'],
            'og:site_name' => ['Site'],
            'og:locale' => ['pt_BR'],
            'article:tag' => ['php'],
            'author' => ['Ana'],
            'article:section' => ['Tech'],
            'profile:username' => ['ana'],
            'og:video' => ['https://example.com/new.mp4'],
            'og:image' => ['https://example.com/new.jpg'],
            'twitter:image' => ['https://example.com/new.jpg'],
        ];

        foreach ($expected as $name => $values) {
            self::assertSame($values, self::values($meta, $name), $name);
        }
    }

    public function testASetterGivenNullAlsoDropsTheGenericTag(): void
    {
        $post = StructuredData::article()->description('From the recipe');
        $meta = $post->meta()->name('description', 'Generic')->description(null);

        self::assertSame(['From the recipe'], self::values($meta, 'description'));
        self::assertSame(['Generic'], self::values($post->meta()->name('description', 'Generic')->defaultDescription('D'), 'description'));
    }

    public function testTheLastOfUrlAndCanonicalLinkWins(): void
    {
        $meta = StructuredData::meta()
            ->link('canonical', 'https://example.com/a', ['data-x' => 'y'])
            ->url('https://example.com/b');

        self::assertStringContainsString('<link rel="canonical" href="https://example.com/b">', $meta->toHtml());

        $meta->link('Canonical', 'https://example.com/c', ['data-x' => 'y']);

        self::assertStringContainsString('<link rel="canonical" href="https://example.com/c" data-x="y">', $meta->toHtml());
        self::assertSame(['https://example.com/b'], self::values($meta, 'og:url'));
    }

    public function testVariantsWithAttributesDoNotDependOnTheOrder(): void
    {
        $media = ['media' => '(prefers-color-scheme: dark)'];
        $before = StructuredData::meta()->name('theme-color', '#000', $media)->name('theme-color', '#fff');
        $after = StructuredData::meta()->name('theme-color', '#fff')->name('theme-color', '#000', $media);

        self::assertSame(['#fff', '#000'], self::values($before, 'theme-color'));
        self::assertSame($after->toHtml(), $before->toHtml());

        $description = StructuredData::meta()->name('description', 'Variant', ['lang' => 'en'])->name('description', 'Main');

        self::assertSame(['Main', 'Variant'], self::values($description, 'description'));
        self::assertSame([], self::values($description->name('description', null), 'description'));
    }

    public function testTwitterFollowsTheOpenGraphImage(): void
    {
        $meta = StructuredData::meta()->image('https://example.com/a.jpg', alt: 'A')->og('image', 'https://example.com/o.jpg');

        self::assertSame(['https://example.com/o.jpg'], self::values($meta, 'twitter:image'));
        self::assertSame([], self::values($meta, 'twitter:image:alt'));

        $meta->og('image:alt', 'O');
        self::assertSame(['O'], self::values($meta, 'twitter:image:alt'));
        self::assertSame(['O'], self::values($meta, 'og:image:alt'));

        $only = StructuredData::meta()->og('image', 'https://example.com/o.jpg');
        self::assertSame(['https://example.com/o.jpg'], self::values($only, 'twitter:image'));
        self::assertSame(['summary_large_image'], self::values($only, 'twitter:card'));

        $only->twitter('image', 'https://example.com/x.jpg');
        self::assertSame(['https://example.com/x.jpg'], self::values($only, 'twitter:image'));
    }

    public function testAttributeValues(): void
    {
        $meta = StructuredData::meta()->link('icon', '/i.png', ['sizes' => 32, 'data-a' => false, 'data-b' => null]);

        self::assertSame('<link rel="icon" href="/i.png" sizes="32">', $meta->toHtml());

        foreach ([1.5, [], new stdClass()] as $value) {
            try {
                // @phpstan-ignore argument.type
                (new Meta())->link('icon', '/i.png', ['sizes' => $value]);
                self::fail(get_debug_type($value) . ' was accepted');
            } catch (InvalidArgumentException) {
                $this->addToAssertionCount(1);
            }
        }
    }

    public function testAttributesOfAnHreflangLinkAreRefused(): void
    {
        $this->expectException(InvalidArgumentException::class);

        StructuredData::meta()->link('alternate', 'https://example.com', ['hreflang' => 'en', 'media' => 'print']);
    }

    public function testLocalesAreWrittenInTheUsualCase(): void
    {
        $meta = StructuredData::meta()->locale('PT-br')->localeAlternate('en-us', 'ZH_hant_tw');

        self::assertSame(['pt_BR'], self::values($meta, 'og:locale'));
        self::assertSame(['en_US', 'zh_Hant_TW'], self::values($meta, 'og:locale:alternate'));
    }

    public function testNamesAndRelsAreNotCaseSensitive(): void
    {
        $meta = StructuredData::meta()
            ->description('Typed')
            ->name('Description', 'Generic')
            ->name('OG:Title', 'T')
            ->link('ALTERNATE', 'https://example.com/pt', ['HrefLang' => 'pt']);
        $html = $meta->toHtml();

        self::assertSame(['Generic'], self::values($meta, 'description'));
        self::assertStringContainsString('<meta property="og:title" content="T">', $html);
        self::assertStringContainsString('<link rel="alternate" hreflang="pt" href="https://example.com/pt">', $html);
    }

    public function testChangingTheTypeKeepsTheAuthorTag(): void
    {
        $meta = StructuredData::article()->author('Ana', 'https://example.com/ana')->meta()->type('website');

        self::assertSame(['Ana'], self::values($meta, 'author'));
        self::assertSame([], self::values($meta, 'article:author'));
    }

    public function testTheCaptionOfARecipeImageIsItsAlternativeText(): void
    {
        $image = Schema::imageObject()->set('url', 'https://example.com/a.jpg')->set('caption', 'A chair');
        $meta = StructuredData::article()->image($image)->meta();

        self::assertSame(['A chair'], self::values($meta, 'og:image:alt'));
        self::assertSame(['A chair'], self::values($meta, 'twitter:image:alt'));
    }

    public function testTheArrayHoldsNoObjects(): void
    {
        $tags = StructuredData::meta()->title('T')->toArray();

        self::assertSame([], $tags[0]['attributes']);
        // A cache that unserializes no classes, as Laravel does with "serializable_classes" false, gives it back whole.
        self::assertSame($tags, unserialize(serialize($tags), ['allowed_classes' => false]));
        self::assertStringStartsWith(
            '[{"tag":"title","key":"title","attributes":[],"content":"T"}',
            json_encode($tags, JSON_THROW_ON_ERROR),
        );
    }
}
