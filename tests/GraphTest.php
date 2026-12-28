<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Tests;

use ElePHPant\StructuredData\GenericNode;
use ElePHPant\StructuredData\Graph;
use ElePHPant\StructuredData\Schema;
use PHPUnit\Framework\TestCase;

final class GraphTest extends TestCase
{
    private const ORG = 'https://example.com/#organization';

    public function testSingleNodeHasNoGraphKey(): void
    {
        $node = Schema::organization()->set('name', 'Acme');
        $graph = Graph::make()->add($node);

        self::assertSame($node->toArray(), $graph->toArray());
        self::assertSame($node->toJson(), $graph->toJson());
        self::assertSame($node->toScript('abc'), $graph->toScript('abc'));
        self::assertSame($node->toScript(), (string) $graph);
    }

    public function testSeveralNodesShareOneContext(): void
    {
        $graph = Graph::make()->add(
            Schema::organization()->set('name', 'Acme'),
            Schema::webSite()->set('name', 'Site'),
        );

        self::assertSame(
            '{"@context":"https://schema.org","@graph":[{"@type":"Organization","name":"Acme"},{"@type":"WebSite","name":"Site"}]}',
            $graph->toJson(),
        );
        self::assertSame('<script type="application/ld+json">' . $graph->toJson() . '</script>', $graph->toScript());
        self::assertSame($graph->toScript(), (string) $graph);
    }

    public function testEmptyGraphRendersNothing(): void
    {
        $graph = Graph::make()->add();

        self::assertTrue($graph->isEmpty());
        self::assertSame([], $graph->nodes());
        self::assertSame([], $graph->toArray());
        self::assertSame('', $graph->toJson());
        self::assertSame('', $graph->toScript('abc'));
        self::assertSame('', (string) $graph);
    }

    public function testNodesWithTheSameIdAreMerged(): void
    {
        $first = Schema::organization()->id(self::ORG)->set('name', 'Old')->set('telephone', '123');
        $other = Schema::webSite()->set('name', 'Site');
        $second = GenericNode::of('LocalBusiness', 'Organization')->id(self::ORG)
            ->set('name', 'New')
            ->set('telephone', '')
            ->set('email', 'a@example.com');

        $graph = Graph::make()->add($first, $other)->add($second);

        self::assertFalse($graph->isEmpty());
        self::assertCount(2, $graph->nodes());
        self::assertSame([
            '@type' => ['Organization', 'LocalBusiness'],
            '@id' => self::ORG,
            'name' => 'New',
            'telephone' => '123',
            'email' => 'a@example.com',
        ], $graph->nodes()[0]->toArray());
        self::assertSame($other, $graph->nodes()[1]);
    }

    public function testEmptyValuesNeverOverrideButZeroAndFalseDo(): void
    {
        $graph = Graph::make()->add(
            Schema::offer()->id('https://example.com/#offer')->set('price', 10)->set('name', 'Plan')->set('sku', 'a'),
            Schema::offer()->id('https://example.com/#offer')->set('price', 0)->set('name', null)->set('sku', [''])->set('isFamilyFriendly', false),
        );

        self::assertSame([
            '@type' => 'Offer',
            '@id' => 'https://example.com/#offer',
            'price' => 0,
            'name' => 'Plan',
            'sku' => 'a',
            'isFamilyFriendly' => false,
        ], $graph->toArray());
    }

    public function testMergingNeverMutatesCallerObjects(): void
    {
        $logo = Schema::imageObject()->set('url', 'https://example.com/logo.png');
        $first = Schema::organization()->id(self::ORG)->set('name', 'Old');
        $second = GenericNode::of('LocalBusiness')->id(self::ORG)->set('name', 'New')->set('logo', $logo);
        $before = [$first->toArray(), $second->toArray()];

        $graph = Graph::make()->add($first, $second);
        $merged = $graph->find(self::ORG);
        self::assertNotNull($merged);
        self::assertNotSame($first, $merged);
        $mergedLogo = $merged->get('logo');
        self::assertNotSame($logo, $mergedLogo);
        $graph->toScript();

        self::assertSame($before, [$first->toArray(), $second->toArray()]);
    }

    public function testSharedNodeDoesNotLeakBetweenGraphs(): void
    {
        $shared = Schema::organization()->id(self::ORG)->set('name', 'Acme');
        $first = Graph::make()->add($shared, Schema::organization()->id(self::ORG)->set('telephone', '123'));
        $second = Graph::make()->add($shared);

        self::assertArrayHasKey('telephone', $first->toArray());
        self::assertSame($shared->toArray(), $second->toArray());
        self::assertArrayNotHasKey('telephone', $shared->toArray());
    }

    public function testFind(): void
    {
        $node = Schema::organization()->id(self::ORG);
        $graph = Graph::make()->add(Schema::webSite(), $node);

        self::assertSame($node, $graph->find(self::ORG));
        self::assertNull($graph->find('https://example.com/#missing'));
        self::assertNull($graph->find(''));
    }

    public function testReferenceEmitsOnlyTheId(): void
    {
        $organization = Schema::organization()->id(self::ORG)->set('name', 'Acme');
        $graph = Graph::make()->add(
            $organization,
            Schema::article()->set('publisher', $organization->reference()),
        );

        self::assertSame(
            '{"@context":"https://schema.org","@graph":[{"@type":"Organization","@id":"' . self::ORG . '","name":"Acme"},'
            . '{"@type":"Article","publisher":{"@id":"' . self::ORG . '"}}]}',
            $graph->toJson(),
        );
    }
}
