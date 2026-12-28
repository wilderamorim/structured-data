<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Tests\Validation;

use ElePHPant\StructuredData\GenericNode;
use ElePHPant\StructuredData\Graph;
use ElePHPant\StructuredData\Schema;
use ElePHPant\StructuredData\Validation\Profile;
use ElePHPant\StructuredData\Validation\Profiles;
use ElePHPant\StructuredData\Validation\ValidationException;
use ElePHPant\StructuredData\Validation\Validator;
use InvalidArgumentException;
use stdClass;

final class ValidatorTest extends ValidatorTestCase
{
    private const PRODUCT = [
        'snippet' => ['types' => ['Product'], 'required' => ['name'], 'oneOf' => [['review', 'offers']]],
        'listing' => ['types' => ['Product'], 'required' => ['name', 'image', 'offers.price'], 'recommended' => ['sku']],
    ];

    public function testWithoutAProfileTheLeastDemandingOneAppliesAndTheOthersAreNotices(): void
    {
        $report = self::check(Schema::product()->set('name', 'W'), self::PRODUCT);

        self::assertSame(['missing_one_of review|offers'], self::summary($report->errors()));
        self::assertSame([], $report->warnings());
        self::assertSame(
            ['missing_required image', 'missing_required offers.price'],
            self::summary($report->notices()),
        );
        self::assertSame('listing', $report->notices()[0]->profile);
    }

    public function testAProfileCanBeForced(): void
    {
        $report = self::check(Schema::product()->set('name', 'W'), self::PRODUCT, 'listing');

        self::assertSame(['missing_required image', 'missing_required offers.price'], self::summary($report->errors()));
        self::assertSame(['missing_recommended sku'], self::summary($report->warnings()));
        self::assertSame([], $report->notices());
    }

    public function testUnknownOrUnrelatedForcedProfileIsAnError(): void
    {
        self::assertSame(
            ['unknown_profile '],
            self::summary(self::check(Schema::product(), self::PRODUCT, 'nope')->errors()),
        );
        self::assertSame(
            ['profile_mismatch '],
            self::summary(self::check(Schema::person(), self::PRODUCT, 'listing')->errors()),
        );
    }

    public function testSubtypesMatchAndTheMostSpecificProfileWins(): void
    {
        $rules = [
            'organization' => ['types' => ['Organization'], 'recommended' => ['logo']],
            'local' => ['types' => ['LocalBusiness'], 'required' => ['name', 'address']],
        ];

        $report = self::check(Schema::restaurant(), $rules);
        self::assertSame(['missing_required name', 'missing_required address'], self::summary($report->errors()));
        self::assertSame([], $report->warnings());
        self::assertSame([], $report->notices());

        self::assertSame(['missing_recommended logo'], self::summary(self::check(Schema::corporation(), $rules)->warnings()));
    }

    public function testAutomaticSelectionCanBeConditionalOrDisabled(): void
    {
        $rules = [
            'courses' => [
                'types' => ['ItemList'],
                'when' => [['path' => 'itemListElement.item', 'type' => 'Course']],
                'required' => ['name'],
            ],
            'feed' => ['types' => ['ItemList'], 'auto' => false, 'required' => ['author']],
        ];

        self::assertSame([], self::check(Schema::itemList(), $rules)->errors());

        $list = Schema::itemList()->set('itemListElement', [['item' => Schema::course()]]);
        self::assertSame(['missing_required name'], self::summary(self::check($list, $rules)->errors()));
        self::assertSame(['missing_required author'], self::summary(self::check($list, $rules, 'feed')->errors()));
    }

    public function testAdditiveProfilesApplyOnTopOfTheMainOne(): void
    {
        $rules = [
            'article' => ['types' => ['Article'], 'required' => ['headline']],
            'speakable' => [
                'types' => ['Article'],
                'additive' => true,
                'when' => [['path' => 'speakable', 'present' => true]],
                'nested' => ['speakable' => ['oneOf' => [['cssSelector', 'xpath']]]],
            ],
        ];

        self::assertSame(['missing_required headline'], self::summary(self::check(Schema::article(), $rules)->errors()));

        $report = self::check(Schema::article()->set('speakable', ['@type' => 'SpeakableSpecification']), $rules);
        self::assertSame(
            ['missing_required headline', 'missing_one_of speakable.cssSelector|speakable.xpath'],
            self::summary($report->errors()),
        );
        self::assertSame([], $report->notices());
    }

    public function testNoticeOfAProfile(): void
    {
        $report = self::check(Schema::service(), ['service' => ['types' => ['Service'], 'notice' => 'No rich result.']]);

        self::assertTrue($report->passes());
        self::assertSame(['notice '], self::summary($report->notices()));
        self::assertSame('No rich result.', $report->notices()[0]->message);
    }

    public function testNestedNodeOnlyFollowsTheParentContext(): void
    {
        $rules = [
            'article' => ['types' => ['Article'], 'required' => ['headline']],
            'organization' => ['types' => ['Organization'], 'required' => ['logo']],
        ];
        $node = Schema::article()->set('headline', 'H')->set('publisher', Schema::organization());

        $report = self::check($node, $rules);

        self::assertSame([], $report->errors());
        self::assertSame([], $report->notices());
    }

    public function testUnknownPropertyIsAWarning(): void
    {
        $node = Schema::article()
            ->set('headlin', 'x')
            ->set('mathExpression-input', 'required name=x')
            ->set('startOffset-input', 'required name=y')
            ->set('author', Schema::person()->set('nam', 'x'));

        $report = self::check($node);

        self::assertTrue($report->passes());
        self::assertSame(['unknown_property headlin', 'unknown_property author.nam'], self::summary($report->warnings()));
    }

    public function testSeveralTypesShareTheirPropertiesAndUnknownTypesAreReported(): void
    {
        $node = GenericNode::of('Book', 'Product')->set('isbn', '1')->set('sku', '2');
        self::assertSame([], self::check($node)->warnings());

        $report = self::check(['@type' => 'Prodct', 'whatever' => 1]);
        self::assertSame(['unknown_type @type'], self::summary($report->warnings()));

        $report = self::check(['@type' => 'https://schema.org/Product', 'sku' => '1'], ['w' => ['types' => ['Product'], 'required' => ['name']]]);
        self::assertSame(['missing_required name'], self::summary($report->errors()));
        self::assertSame([], $report->warnings());

        self::assertSame([], self::check(['@type' => 'DayOfWeek'], ['w' => ['types' => ['Product']]])->warnings());
    }

    public function testGraphValidatesEachNodeAndFollowsReferences(): void
    {
        $organization = Schema::organization()->id('https://example.com/#org');
        $article = Schema::article()->set('publisher', $organization->reference())->set('author', ['@id' => 'https://elsewhere/#me']);
        $rules = [
            'article' => ['types' => ['Article'], 'required' => ['publisher.name', 'author.name']],
        ];

        $report = Graph::make()->add($organization, $article);

        self::assertSame(['missing_required @graph[1].publisher.name'], self::summary(self::check($report, $rules)->errors()));
        self::assertSame(
            ['missing_required @graph[1].publisher.name'],
            self::summary(self::check(['@context' => 'https://schema.org'] + $report->toArray(), $rules)->errors()),
        );
        self::assertSame(
            ['missing_required @graph[1].publisher.name'],
            self::summary(self::check([$organization->toArray(), $article->toArray()], $rules)->errors()),
        );
        self::assertSame([], self::check(Graph::make())->errors());
    }

    public function testValidationNeverThrows(): void
    {
        self::assertSame(
            ['unsupported_value '],
            self::summary(self::check(Schema::product()->set('name', new stdClass()))->errors()),
        );
        self::assertSame(['unsupported_value '], self::summary(self::check(['name' => new stdClass()])->errors()));
        self::assertSame(['missing_type @type'], self::summary(self::check(['name' => 'x'])->warnings()));
    }

    public function testNodesAreNotChanged(): void
    {
        $node = Schema::product()->set('name', '');
        $before = serialize($node);

        $node->validate();

        self::assertSame($before, serialize($node));
    }

    public function testNodeAndGraphShortcutsUseTheBundledProfiles(): void
    {
        $node = Schema::thing()->set('nope', 1);

        self::assertSame(['unknown_property nope'], self::summary($node->validate()->warnings()));
        self::assertSame(['unknown_property nope'], self::summary(Graph::make()->add($node)->validate()->warnings()));
        self::assertSame($node, $node->assertValid());
    }

    public function testAssertValidThrowsWithTheReport(): void
    {
        $node = Schema::thing()->set('url', '/x');

        try {
            $node->assertValid();
            self::fail('Expected a ValidationException.');
        } catch (ValidationException $exception) {
            self::assertSame(['invalid_url url'], self::summary($exception->report->errors()));
            self::assertStringContainsString('url', $exception->getMessage());
        }
    }

    public function testProfilesAreLoadedFromADirectoryByFileName(): void
    {
        $profiles = Profiles::fromDirectory(__DIR__ . '/fixtures/rules');

        self::assertSame(['widget'], array_keys($profiles->all()));
        self::assertSame(
            ['missing_required name'],
            self::summary((new Validator($profiles))->validate(Schema::product())->errors()),
        );
    }

    public function testBundledProfilesAreWellFormed(): void
    {
        foreach (Profiles::bundled()->all() as $name => $profile) {
            self::assertSame($name, $profile->name);
            self::assertMatchesRegularExpression('~^https://~', $profile->source);
        }

        self::addToAssertionCount(1);
    }

    public function testMistakesInARuleFileAreRejected(): void
    {
        $valid = ['types' => ['Product'], 'source' => 'https://example.com', 'checked' => '2026-12-28'];

        foreach ([
            ['requird' => ['name']] + $valid,
            ['nested' => ['offers' => ['requred' => ['price']]]] + $valid,
            ['types' => []] + $valid,
            ['types' => ['Prodct']] + $valid,
            ['checked' => '28/12/2026'] + $valid,
            ['source' => ''] + $valid,
            ['required' => 'name'] + $valid,
            ['conditional' => [['then' => []]]] + $valid,
            ['conditional' => [['if' => ['path' => 'name'], 'then' => []]]] + $valid,
            ['conditional' => [['if' => ['path' => 'name', 'present' => 'false'], 'then' => []]]] + $valid,
            ['conditional' => [['if' => ['path' => 'price', 'greaterThan' => '0'], 'then' => []]]] + $valid,
            ['requiredExceptLast' => ['item']] + $valid,
        ] as $definition) {
            try {
                Profile::fromArray('x', $definition);
                self::fail('Accepted: ' . json_encode($definition));
            } catch (InvalidArgumentException $exception) {
                self::assertStringContainsString('"x"', $exception->getMessage());
            }
        }
    }
}
