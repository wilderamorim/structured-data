<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Tests\Recipes;

use ElePHPant\StructuredData\Schema;
use ElePHPant\StructuredData\StructuredData;

final class PageTest extends RecipeTestCase
{
    public function testWebSiteGoogleExample(): void
    {
        $website = StructuredData::website()
            ->name('Example Company')
            ->alternateName('EC')
            ->url('https://example.com/');

        // Google's example, plus the @id that url() gives.
        self::assertRenders(<<<'JSON'
            {
              "@context" : "https://schema.org",
              "@type" : "WebSite",
              "@id" : "https://example.com/#web-site",
              "name" : "Example Company",
              "alternateName" : "EC",
              "url" : "https://example.com/"
            }
            JSON, $website);
        self::assertSame([], $website->validate()->issues());
    }

    public function testWebSiteNeedsNameAndUrl(): void
    {
        $report = StructuredData::website()->validate();

        self::assertSame(['missing_required name', 'missing_required url'], self::errors($report));
        self::assertSame(['missing_recommended alternateName'], self::warnings($report));
    }

    public function testProfilePageGoogleExample(): void
    {
        $page = StructuredData::profilePage()
            ->dateCreated('2024-12-23T12:34:00-05:00')
            ->dateModified('2024-12-26T14:53:00-05:00')
            ->mainEntity(
                StructuredData::person()
                    ->name('Angelo Huff')
                    ->alternateName('ahuff23')
                    ->identifier('123475623')
                    ->interactionStatistic('FollowAction', 1)
                    ->interactionStatistic('LikeAction', 5)
                    ->agentInteractionStatistic('WriteAction', 2346)
                    ->description('Defender of Truth')
                    ->image('https://example.com/avatars/ahuff23.jpg')
                    ->sameAs('https://www.example.com/real-angelo', 'https://example.com/profile/therealangelohuff'),
            );

        self::assertRenders(<<<'JSON'
            {
              "@context": "https://schema.org",
              "@type": "ProfilePage",
              "dateCreated": "2024-12-23T12:34:00-05:00",
              "dateModified": "2024-12-26T14:53:00-05:00",
              "mainEntity": {
                "@type": "Person",
                "name": "Angelo Huff",
                "alternateName": "ahuff23",
                "identifier": "123475623",
                "interactionStatistic": [{
                  "@type": "InteractionCounter",
                  "interactionType": "https://schema.org/FollowAction",
                  "userInteractionCount": 1
                },{
                  "@type": "InteractionCounter",
                  "interactionType": "https://schema.org/LikeAction",
                  "userInteractionCount": 5
                }],
                "agentInteractionStatistic": {
                  "@type": "InteractionCounter",
                  "interactionType": "https://schema.org/WriteAction",
                  "userInteractionCount": 2346
                },
                "description": "Defender of Truth",
                "image": "https://example.com/avatars/ahuff23.jpg",
                "sameAs": [
                  "https://www.example.com/real-angelo",
                  "https://example.com/profile/therealangelohuff"
                ]
              }
            }
            JSON, $page);
        self::assertSame([], $page->validate()->issues());
    }

    public function testProfilePageRequiredValues(): void
    {
        self::assertSame(['missing_required mainEntity'], self::errors(StructuredData::profilePage()->validate()));
        self::assertSame(
            ['missing_one_of mainEntity.name|mainEntity.alternateName'],
            self::errors(StructuredData::profilePage()->mainEntity(Schema::person())->validate()),
        );
        self::assertSame(
            ['missing_one_of mainEntity.name|mainEntity.alternateName'],
            self::errors(StructuredData::profilePage()->with(static fn($node) => $node->set('mainEntity', 'Ann'))->validate()),
        );
        self::assertSame(
            [],
            self::errors(StructuredData::profilePage()->mainEntity(Schema::person()->set('alternateName', 'ann'))->validate()),
        );
    }

    public function testProfilePageFromAnArrayWithABreadcrumb(): void
    {
        $page = StructuredData::profilePage([
            'url' => 'https://site.com/ann',
            'name' => 'Ann',
            'mainEntity' => StructuredData::person()->name('Ann')->url('https://site.com/ann'),
            'breadcrumb' => ['Home' => 'https://site.com/', 'Ann' => null],
        ]);
        $nodes = $page->graph()->nodes();

        self::assertSame(
            ['https://site.com/ann#profile-page', 'https://site.com/ann#person', 'https://site.com/ann#breadcrumb-list'],
            array_map(static fn($node) => $node->getId(), $nodes),
        );
        self::assertStringContainsString('"breadcrumb":{"@id":"https://site.com/ann#breadcrumb-list"}', $page->toJson());
        self::assertTrue($page->validate()->passes());
    }
}
