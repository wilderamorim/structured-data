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
use Psr\Log\LoggerInterface;
use Psr\Log\NullLogger;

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

    public function testItIsBuiltWithoutTheDefaultsOfTheHeadTags(): void
    {
        $page = new PageGraph(
            organization: [],
            website: [],
            validation: 'off',
            logger: static fn(): LoggerInterface => new NullLogger(),
            nonce: static fn(): ?string => null,
        );

        self::assertSame('<title>T</title>', strtok($page->meta(['title' => 'T'])->toHtml(), "\n"));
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
            ['@type' => 'WebSite', 'url' => self::HOME, '@id' => self::HOME . '#website', 'name' => 'Acme Blog', 'inLanguage' => 'pt-BR'],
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

    public function testWhatOnlyANestedCopySaidIsKeptOnTheTopLevelNode(): void
    {
        $organization = Schema::organization()->id(self::ORGANIZATION)->set('url', self::HOME);
        $publisher = Schema::organization()->id(self::ORGANIZATION)->set('name', 'Acme')->set('url', 'https://other.test/')
            ->set('founder', Schema::person()->set('name', 'Ann'));
        $article = Schema::article()->set('publisher', $publisher)->set('sponsor', [
            [
                '@type' => ['Organization', 'NewsMediaOrganization'],
                '@id' => self::ORGANIZATION,
                'email' => 'a@acme.test',
                'name' => 'Second',
                'legalName' => '',
            ],
        ]);
        $before = serialize([$organization, $article]);

        $data = Facade::add($organization, $article)->toArray();
        $reference = ['@id' => self::ORGANIZATION];

        self::assertEquals(
            ['@graph' => [
                [
                    '@type' => ['Organization', 'NewsMediaOrganization'],
                    '@id' => self::ORGANIZATION,
                    // The top-level value wins, then the first nested copy that has one.
                    'url' => self::HOME,
                    'name' => 'Acme',
                    'founder' => ['@type' => 'Person', 'name' => 'Ann'],
                    'email' => 'a@acme.test',
                ],
                ['@type' => 'Article', 'publisher' => $reference, 'sponsor' => [$reference]],
            ]],
            $data,
        );
        self::assertSame($before, serialize([$organization, $article]));
    }

    public function testACopyNestedInsideAnotherCopyIsKeptToo(): void
    {
        $person = Schema::person()->id(self::HOME . '#ann');
        $organization = Schema::organization()->id(self::ORGANIZATION)->set('name', 'Acme');
        $article = Schema::article()->set('publisher', [
            '@id' => self::ORGANIZATION,
            'founder' => ['@id' => self::HOME . '#ann', 'name' => 'Ann'],
        ]);

        $graph = Facade::add($organization, $person, $article)->graph();

        self::assertSame(['@id' => self::HOME . '#ann'], $graph->find(self::ORGANIZATION)?->toArray()['founder']);
        self::assertSame('Ann', $graph->find(self::HOME . '#ann')?->get('name'));
        self::assertNull($person->get('name'));
    }

    public function testThePageIsValidatedWithWhatTheNestedCopyAdded(): void
    {
        config(['structured-data.validation' => 'throw']);
        app()->forgetScopedInstances();
        $event = Schema::event()->id(self::HOME . '#event')->set('name', 'Show')->set('startDate', '2026-12-28');
        $page = Facade::add(
            $event,
            Schema::webPage()->set('mainEntity', [
                '@type' => 'Event',
                '@id' => self::HOME . '#event',
                'location' => ['@type' => 'Place', 'address' => 'Main Street 1'],
            ]),
        );

        self::assertStringContainsString('Main Street 1', $page->toScript());
    }
}
