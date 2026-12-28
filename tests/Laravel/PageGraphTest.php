<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Tests\Laravel;

use BadMethodCallException;
use ElePHPant\StructuredData\Graph;
use ElePHPant\StructuredData\Laravel\Facades\StructuredData as Facade;
use ElePHPant\StructuredData\Laravel\PageGraph;
use ElePHPant\StructuredData\Recipes;
use ElePHPant\StructuredData\Schema;
use ElePHPant\StructuredData\StructuredData;
use Illuminate\Contracts\Config\Repository;
use Illuminate\Foundation\Application;

final class PageGraphTest extends TestCase
{
    private const HOME = 'https://acme.test/';

    private const ORGANIZATION = 'https://acme.test/#organization';

    protected function defineEnvironment($app): void
    {
        self::assertInstanceOf(Application::class, $app);
        $config = $app->make(Repository::class);
        $config->set('structured-data.organization', [
            'name' => 'Acme',
            'url' => self::HOME,
            'logo' => 'https://acme.test/logo.png',
            'sameAs' => ['https://social.test/acme'],
            'legalName' => null,
        ]);
        $config->set('structured-data.website', ['name' => 'Acme Blog', 'url' => self::HOME, 'language' => 'pt-BR']);
    }

    public function testRecipesStartEmpty(): void
    {
        $article = Facade::article();

        self::assertInstanceOf(Recipes\Article::class, $article);
        self::assertSame(['@type' => 'Article'], $article->toArray());
        self::assertSame(['headline' => 'Hi'], array_diff_key(Facade::blogPost(['headline' => 'Hi'])->toArray(), ['@type' => 0]));
    }

    public function testRefusesAMethodThatIsNotARecipe(): void
    {
        $this->expectException(BadMethodCallException::class);

        app(PageGraph::class)->__call('spaceship', []);
    }

    public function testConfigFillsTheOrganizationWebsiteAndPublisher(): void
    {
        self::assertSame(self::ORGANIZATION, Facade::organization()->toArray()['@id']);
        self::assertSame(['https://social.test/acme'], (array) Facade::publisher()->toArray()['sameAs']);
        self::assertArrayNotHasKey('legalName', Facade::organization()->toArray());
        self::assertSame(
            ['@type' => 'WebSite', 'url' => self::HOME, '@id' => self::HOME . '#web-site', 'name' => 'Acme Blog', 'inLanguage' => 'pt-BR'],
            array_replace(['@type' => null, 'url' => null], Facade::website()->toArray()),
        );
    }

    public function testDataGivenToARecipeIsNotMixedWithTheConfig(): void
    {
        self::assertSame(['@type' => 'Organization', 'name' => 'Other'], Facade::organization(['name' => 'Other'])->toArray());
        self::assertSame(['@type' => 'WebSite', 'name' => 'Other'], Facade::website(['name' => 'Other'])->toArray());
    }

    public function testAnEmptyConfigAddsNothingToARecipe(): void
    {
        config(['structured-data.organization' => ['name' => null, 'url' => '', 'sameAs' => []]]);
        app()->forgetScopedInstances();

        self::assertSame(['@type' => 'Organization'], Facade::organization()->toArray());
    }

    public function testANestedCopyOfATopLevelNodeBecomesAReference(): void
    {
        $organization = Schema::organization()->id(self::ORGANIZATION)->set('name', 'Acme');
        $article = Schema::article()->set('publisher', $organization)->set('sponsor', [
            ['@type' => 'Organization', '@id' => self::ORGANIZATION, 'name' => 'Acme'],
            Schema::person()->set('worksFor', $organization),
        ]);

        $page = Facade::add($organization, $article);
        $data = $page->toArray();
        $reference = ['@id' => self::ORGANIZATION];

        self::assertEquals(
            ['@graph' => [
                ['@type' => 'Organization', '@id' => self::ORGANIZATION, 'name' => 'Acme'],
                [
                    '@type' => 'Article',
                    'publisher' => $reference,
                    'sponsor' => [$reference, ['@type' => 'Person', 'worksFor' => $reference]],
                ],
            ]],
            $data,
        );
        self::assertSame($data, $page->graph()->toArray());

        // The objects that were added are left as they were.
        self::assertSame($organization, $article->get('publisher'));
        self::assertStringContainsString('"name":"Acme"', $article->toJson());
    }

    public function testANestedCopyStaysWhenItsIdIsNotTopLevel(): void
    {
        $article = Schema::article()->set('publisher', Schema::organization()->id(self::ORGANIZATION)->set('name', 'Acme'));

        self::assertSame($article->toArray(), Facade::add($article)->toArray());
    }

    public function testMergesTheSameEntityComingFromSeveralRecipes(): void
    {
        $shared = Facade::publisher();
        $before = serialize($shared);

        $page = Facade::add(
            Facade::website()->publisher($shared),
            Facade::article()->headline('Hi')->publisher($shared),
        )->add($shared);

        $graph = $page->graph();

        self::assertInstanceOf(Graph::class, $graph);
        self::assertCount(3, $graph->nodes());
        self::assertSame(1, substr_count($page->toJson(), '"name":"Acme"'));
        self::assertSame($before, serialize($shared));
    }

    public function testARecipeIsReadWhenThePageIsRendered(): void
    {
        $article = StructuredData::article();
        $page = Facade::add($article);
        $article->headline('Set later');

        self::assertStringContainsString('Set later', (string) $page);
        self::assertStringContainsString('Set later', $page->toScript());
    }

    public function testAnEmptyPageRendersNothing(): void
    {
        $page = Facade::add();

        self::assertTrue($page->isEmpty());
        self::assertSame(['', '', []], [$page->toScript(), $page->toJson(), $page->toArray()]);
    }
}
