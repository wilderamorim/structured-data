<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Tests\Recipes;

use ElePHPant\StructuredData\Contracts\HasBlogPost;
use ElePHPant\StructuredData\Contracts\HasOrganization;
use ElePHPant\StructuredData\Contracts\HasPerson;
use ElePHPant\StructuredData\Graph;
use ElePHPant\StructuredData\Node;
use ElePHPant\StructuredData\Recipes\Concerns\Breadcrumbs;
use ElePHPant\StructuredData\Recipes\Recipe;
use ElePHPant\StructuredData\Reference;
use ElePHPant\StructuredData\Schema;
use ElePHPant\StructuredData\StructuredData;
use InvalidArgumentException;
use ReflectionClass;
use ReflectionMethod;

final class SharedLayerTest extends RecipeTestCase
{
    public function testUrlGivesTheMainNodeAnId(): void
    {
        $page = StructuredData::blogPost()->url('https://site.com/blog/a#top');

        self::assertSame('https://site.com/blog/a#blog-posting', $page->node()->getId());
        self::assertSame('https://site.com/blog/a#top', $page->node()->get('url'));
    }

    public function testNoUrlNoId(): void
    {
        self::assertNull(StructuredData::blogPost()->headline('A')->node()->getId());
        self::assertNull(StructuredData::blogPost()->url('https://site.com/')->url(null)->node()->getId());
    }

    public function testAnExplicitIdWinsOverTheUrl(): void
    {
        $page = StructuredData::blogPost()->id('https://site.com/#post')->url('https://site.com/a');

        self::assertSame('https://site.com/#post', $page->node()->getId());
    }

    public function testFromAnArrayUsesMethodNames(): void
    {
        $page = StructuredData::blogPost([
            'headline' => 'Title',
            'author' => [['name' => 'Ann', 'url' => 'https://site.com/ann'], 'Bob'],
            'image' => ['https://site.com/a.jpg', 'https://site.com/b.jpg'],
            'publisher' => ['name' => 'Acme'],
            'breadcrumb' => ['Home' => 'https://site.com/', 'Title' => null],
        ]);

        $expected = StructuredData::blogPost()
            ->headline('Title')
            ->author(name: 'Ann', url: 'https://site.com/ann')
            ->author('Bob')
            ->image('https://site.com/a.jpg', 'https://site.com/b.jpg')
            ->publisher(name: 'Acme')
            ->breadcrumb(['Home' => 'https://site.com/', 'Title' => null]);

        self::assertSame($expected->toJson(), $page->toJson());
    }

    public function testUnknownKeyThrows(): void
    {
        foreach (['headLine', 'graph', 'with', 'validate', 'toScript', 'from', 'node', 'nope'] as $key) {
            try {
                StructuredData::blogPost([$key => 'x']);
                self::fail($key . ' was accepted');
            } catch (InvalidArgumentException $exception) {
                self::assertStringContainsString($key, $exception->getMessage());
            }
        }
    }

    public function testUnknownInnerKeyThrows(): void
    {
        $this->expectException(InvalidArgumentException::class);

        StructuredData::blogPost(['author' => ['nmae' => 'Ann']]);
    }

    public function testFromAnObjectNeedsTheContractOfTheRecipe(): void
    {
        $model = new class implements HasBlogPost {
            public function toBlogPost(): array
            {
                return ['headline' => 'From a model'];
            }
        };

        self::assertSame('From a model', StructuredData::blogPost($model)->node()->get('headline'));

        $this->expectException(InvalidArgumentException::class);
        StructuredData::newsArticle($model);
    }

    public function testEntitiesAcceptModelsAndRejectOtherObjects(): void
    {
        $user = new class implements HasPerson {
            public function toPerson(): array
            {
                return ['name' => 'Ann'];
            }
        };
        $company = new class implements HasOrganization {
            public function toOrganization(): array
            {
                return ['name' => 'Acme'];
            }
        };
        $page = StructuredData::blogPost(['author' => $user, 'publisher' => $company]);

        self::assertStringContainsString('"author":{"@type":"Person","name":"Ann"}', $page->toJson());
        self::assertStringContainsString('"publisher":{"@type":"Organization","name":"Acme"}', $page->toJson());

        // A model that does not implement the contract must not end up as its own JSON in the name.
        $this->expectException(InvalidArgumentException::class);
        StructuredData::blogPost()->author(new class implements \Stringable {
            public function __toString(): string
            {
                return '{"password":"secret"}';
            }
        });
    }

    public function testEmptyValuesFromAModelAreLeftOut(): void
    {
        $page = StructuredData::blogPost([
            'headline' => '',
            'description' => null,
            'url' => '',
            'image' => null,
            'author' => ['name' => '', 'url' => null],
            'publisher' => null,
            'breadcrumb' => [],
        ]);

        self::assertSame('{"@context":"https://schema.org","@type":"BlogPosting"}', $page->toJson());
        self::assertContains('missing_recommended headline', self::warnings($page->validate()));
        self::assertContains('missing_recommended author', self::warnings($page->validate()));
    }

    public function testASharedNodeBecomesOneTopLevelNodeAndReferences(): void
    {
        $organization = Schema::organization()->id('https://site.com/#organization')->set('name', 'Acme');
        $before = $organization->toArray();

        $page = StructuredData::blogPost()->headline('A')->author($organization)->publisher($organization);
        $data = $page->graph()->toArray();

        self::assertArrayHasKey('@graph', $data);
        self::assertSame(
            '{"@context":"https://schema.org","@graph":[{"@type":"BlogPosting","headline":"A",'
            . '"author":{"@id":"https://site.com/#organization"},"publisher":{"@id":"https://site.com/#organization"}},'
            . '{"@type":"Organization","@id":"https://site.com/#organization","name":"Acme"}]}',
            $page->toJson(),
        );
        self::assertSame($page->toJson(), $page->toJson());
        self::assertSame($before, $organization->toArray());
    }

    public function testARecipeCanBeAnEntityAndItsIdIsReadWhenRendering(): void
    {
        $organization = StructuredData::organization()->name('Acme');
        $page = StructuredData::blogPost()->publisher($organization);
        $organization->url('https://site.com/');

        self::assertStringContainsString('"publisher":{"@id":"https://site.com/#organization"}', $page->toJson());
        self::assertStringContainsString('"@id":"https://site.com/#organization","name":"Acme"', $page->toJson());
    }

    public function testReplacingAnEntityLeavesNoOrphanNode(): void
    {
        $page = StructuredData::blogPost()
            ->publisher(Schema::organization()->id('https://site.com/#old'))
            ->publisher(new Reference('https://site.com/#new'));

        self::assertSame(
            '{"@context":"https://schema.org","@type":"BlogPosting","publisher":{"@id":"https://site.com/#new"}}',
            $page->toJson(),
        );
    }

    public function testNestedEntitiesWithAnIdAreLiftedToo(): void
    {
        $person = StructuredData::person()
            ->name('Ann')
            ->url('https://site.com/ann')
            ->worksFor(StructuredData::organization()->name('Acme')->url('https://site.com/'));
        $data = StructuredData::blogPost()->author($person)->graph()->nodes();

        self::assertSame(
            [null, 'https://site.com/ann#person', 'https://site.com/#organization'],
            array_map(static fn($node) => $node->getId(), $data),
        );
    }

    public function testBreadcrumbIsASeparateNode(): void
    {
        $page = StructuredData::blogPost()
            ->breadcrumb(['Início' => 'https://site.com/', 'Post' => null])
            ->url('https://site.com/post');

        self::assertSame(
            '{"@context":"https://schema.org","@graph":[{"@type":"BlogPosting","@id":"https://site.com/post#blog-posting",'
            . '"url":"https://site.com/post"},{"@type":"BreadcrumbList","@id":"https://site.com/post#breadcrumb-list",'
            . '"itemListElement":[{"@type":"ListItem","position":1,"name":"Início","item":"https://site.com/"},'
            . '{"@type":"ListItem","position":2,"name":"Post"}]}]}',
            $page->toJson(),
        );
    }

    public function testWithAndNodeReachEverythingElse(): void
    {
        $page = StructuredData::blogPost()->with(static fn($node) => $node->set('genre', 'PHP'));

        self::assertSame('PHP', $page->node()->get('genre'));
    }

    public function testRenderingCannotBreakOutOfTheScript(): void
    {
        $page = StructuredData::blogPost()
            ->headline('</script><!--<script>' . "\xB1")
            ->breadcrumb(['</script>' => null]);

        self::assertStringStartsWith('<script type="application/ld+json" nonce="abc">', $page->toScript('abc'));
        self::assertSame(1, substr_count((string) $page, '<script'));
        self::assertSame(1, substr_count((string) $page, '</script>'));
    }

    public function testReferencedNodesOnlyReportTheirErrorsOnAPage(): void
    {
        $organization = StructuredData::organization()->name('Acme')->url('https://site.com/');
        $page = StructuredData::blogPost()
            ->url('https://site.com/blog/a')
            ->headline('T')
            ->datePublished('2026-12-28')
            ->author(name: 'Ann', url: 'https://site.com/ann')
            ->publisher($organization)
            ->breadcrumb(['Início' => 'https://site.com/', 'T' => null]);
        $report = $page->validate();

        self::assertSame(
            ['missing_recommended @graph[0].dateModified', 'missing_recommended @graph[0].image'],
            self::warnings($report),
        );
        self::assertSame([], $report->errors());
        self::assertCount(1, $report->notices());
        self::assertSame('@graph[1]', $report->notices()[0]->path);

        // Asked for by name, or validated on its own, the organization reports everything.
        self::assertContains('missing_recommended @graph[1].logo', self::warnings($page->validate('organization')));
        self::assertContains('missing_recommended logo', self::warnings($organization->validate()));
    }

    public function testReferencedNodesStillReportErrors(): void
    {
        $page = StructuredData::blogPost()->publisher(StructuredData::organization()->url('/x'));

        self::assertSame(['invalid_url @graph[1].url'], self::errors($page->validate()));
    }

    public function testPublisherAndAuthorRejectOtherRecipes(): void
    {
        foreach (['publisher', 'author'] as $method) {
            try {
                StructuredData::blogPost()->$method(StructuredData::website());
                self::fail($method . ' accepted a website');
            } catch (InvalidArgumentException $exception) {
                self::assertStringContainsString($method, $exception->getMessage());
            }
        }

        $page = StructuredData::blogPost()->publisher(StructuredData::person()->name('Ann'));

        self::assertStringContainsString('"publisher":{"@type":"Person","name":"Ann"}', $page->toJson());
    }

    public function testAWrongValueShapeNamesTheKey(): void
    {
        $cases = [
            'headline' => ['a', 'b'],
            'wordCount' => ['a'],
            'image' => ['url' => 'x'],
            'author' => [['name' => ['x']]],
            'breadcrumb' => 'Home',
        ];

        foreach ($cases as $key => $value) {
            try {
                StructuredData::blogPost([$key => $value]);
                self::fail($key . ' was accepted');
            } catch (InvalidArgumentException $exception) {
                self::assertStringContainsString('"' . $key . '"', $exception->getMessage());
            }
        }
    }

    public function testBreadcrumbComposesWithOtherExtraNodes(): void
    {
        $recipe = new class extends Recipe {
            use Breadcrumbs;

            public function __construct()
            {
                parent::__construct();
                $this->provides('websiteNodes');
            }

            /**
             * @return list<Node>
             */
            protected function websiteNodes(Node $main): array
            {
                return [Schema::webSite()];
            }

            protected function createNode(): Node
            {
                return Schema::webPage();
            }

            protected static function contract(): string
            {
                return HasPerson::class;
            }
        };
        $recipe->breadcrumb(['Home' => null]);

        self::assertSame(
            ['WebPage', 'WebSite', 'BreadcrumbList'],
            array_map(static fn(Node $node) => $node::TYPE, $recipe->graph()->nodes()),
        );
    }

    public function testACloneIsIndependent(): void
    {
        $original = StructuredData::article()->url('https://example.com/a')->headline('A')
            ->author(StructuredData::person()->name('Ann')->url('https://example.com/ann'))
            ->breadcrumb(['Home' => 'https://example.com/', 'A' => null]);
        $before = $original->toJson();

        $copy = (clone $original)->url('https://example.com/b')->headline('B')->breadcrumb(['B' => null]);

        self::assertSame($before, $original->toJson());
        self::assertSame('B', self::at($copy, '@graph.0.headline'));
        self::assertNotSame($original->node(), $copy->node());
        self::assertCount(5, Graph::make()->add(...$original->graph()->nodes(), ...$copy->graph()->nodes())->nodes());
    }

    public function testEveryContractIsNamedAfterItsRecipe(): void
    {
        $contracts = array_map(
            static fn(string $file): string => basename($file, '.php'),
            glob(__DIR__ . '/../../src/Contracts/*.php') ?: [],
        );
        $expected = array_map(
            static fn(ReflectionMethod $factory): string => 'Has' . ucfirst($factory->getName()),
            (new ReflectionClass(StructuredData::class))->getMethods(ReflectionMethod::IS_PUBLIC),
        );
        // meta() is not a recipe.
        $expected = array_values(array_diff($expected, ['HasMeta']));
        // "website" is one word as a method and two as a class.
        $expected = array_map(static fn(string $name): string => $name === 'HasWebsite' ? 'HasWebSite' : $name, $expected);
        sort($contracts);
        sort($expected);

        self::assertSame($expected, $contracts);
    }
}
