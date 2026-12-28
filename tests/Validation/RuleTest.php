<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Tests\Validation;

use ElePHPant\StructuredData\Schema;
use ElePHPant\StructuredData\Validation\Level;

final class RuleTest extends ValidatorTestCase
{
    public function testForbiddenPropertiesAreErrors(): void
    {
        $report = self::check(
            Schema::product()->set('name', 'Widget')->set('sku', 'W1')->set('mpn', ''),
            ['widget' => ['types' => ['Product'], 'forbidden' => ['sku', 'mpn']]],
        );

        self::assertSame(['not_allowed sku'], self::summary($report->errors()));
    }

    public function testGreaterThanRejectsOtherValues(): void
    {
        $rules = ['widget' => ['types' => ['Offer'], 'greaterThan' => ['price' => 0]]];

        foreach ([0, -1, '0.00', 'free'] as $price) {
            self::assertSame(
                ['invalid_value price'],
                self::summary(self::check(Schema::offer()->set('price', $price), $rules)->errors()),
            );
        }

        foreach ([0.01, '39.99', null] as $price) {
            self::assertTrue(self::check(Schema::offer()->set('price', $price), $rules)->passes());
        }
    }

    public function testOnlyConditionHoldsWhenNoOtherValueIsThere(): void
    {
        $rules = ['widget' => [
            'types' => ['VideoGame'],
            'conditional' => [['if' => ['path' => '@type', 'only' => ['VideoGame']], 'then' => ['required' => ['name']]]],
        ]];

        self::assertFalse(self::check(['@type' => 'VideoGame'], $rules)->passes());
        self::assertTrue(self::check(['@type' => ['VideoGame', 'MobileApplication']], $rules)->passes());
    }

    public function testMissingRequiredIsAnError(): void
    {
        $report = self::check(
            Schema::product()->set('description', 'A widget'),
            ['widget' => ['types' => ['Product'], 'required' => ['name']]],
        );

        self::assertFalse($report->passes());
        self::assertSame(['missing_required name'], self::summary($report->errors()));

        $issue = $report->errors()[0];
        self::assertSame(Level::Error, $issue->level);
        self::assertSame('widget', $issue->profile);
        self::assertSame('https://example.com/widget', $issue->source);
        self::assertStringContainsString('name', $issue->message);
    }

    public function testMissingRecommendedIsAWarning(): void
    {
        $report = self::check(
            Schema::product()->set('name', 'Widget'),
            ['widget' => ['types' => ['Product'], 'required' => ['name'], 'recommended' => ['image']]],
        );

        self::assertTrue($report->passes());
        self::assertSame(['missing_recommended image'], self::summary($report->warnings()));
    }

    public function testEmptyValuesAreMissingButZeroAndFalseAreNot(): void
    {
        $report = self::check(
            ['@type' => 'Product', 'name' => '', 'description' => null, 'image' => [''], 'price' => 0, 'isFamilyFriendly' => false],
            ['widget' => ['types' => ['Thing'], 'required' => ['name', 'description', 'image', 'price', 'isFamilyFriendly']]],
        );

        self::assertSame(
            ['missing_required name', 'missing_required description', 'missing_required image'],
            self::summary($report->errors()),
        );
    }

    public function testOneOf(): void
    {
        $rules = ['widget' => [
            'types' => ['Product'],
            'oneOf' => [['review', 'aggregateRating', 'offers']],
            'recommendedOneOf' => [['gtin', 'mpn']],
        ]];
        $report = self::check(Schema::product(), $rules);

        self::assertSame(['missing_one_of review|aggregateRating|offers'], self::summary($report->errors()));
        self::assertSame(['missing_recommended gtin|mpn'], self::summary($report->warnings()));

        $report = self::check(Schema::product()->set('offers', ['@type' => 'Offer'])->set('mpn', 'x'), $rules);

        self::assertSame([], $report->errors());
        self::assertSame([], $report->warnings());
    }

    public function testNestedDottedPathCoversEveryItem(): void
    {
        $rules = ['widget' => ['types' => ['Product'], 'required' => ['offers.price']]];

        self::assertSame(['missing_required offers.price'], self::summary(self::check(Schema::product(), $rules)->errors()));
        self::assertSame(
            ['missing_required offers[1].price'],
            self::summary(self::check(
                Schema::product()->set('offers', [Schema::offer()->set('price', 0), Schema::offer()]),
                $rules,
            )->errors()),
        );
    }

    public function testMinItems(): void
    {
        $rules = ['crumbs' => ['types' => ['BreadcrumbList'], 'minItems' => ['itemListElement' => 2]]];
        $list = Schema::breadcrumbList()->set('itemListElement', [['@type' => 'ListItem', 'position' => 1]]);

        self::assertSame(['min_items itemListElement'], self::summary(self::check($list, $rules)->errors()));
        self::assertSame([], self::check(Schema::breadcrumbList(), $rules)->errors());

        $list->set('itemListElement', [['position' => 1], ['position' => 2]]);
        self::assertSame([], self::check($list, $rules)->errors());
    }

    public function testNestedRuleSetsApplyOnlyWhenTheValueIsThere(): void
    {
        $rules = ['widget' => ['types' => ['Product'], 'nested' => [
            'offers' => [
                ['types' => ['AggregateOffer'], 'required' => ['lowPrice']],
                ['types' => ['Offer'], 'required' => ['price'], 'recommended' => ['availability']],
            ],
        ]]];

        self::assertSame([], self::check(Schema::product(), $rules)->errors());

        $report = self::check(
            Schema::product()->set('offers', [Schema::offer(), Schema::aggregateOffer()]),
            $rules,
        );
        self::assertSame(
            ['missing_required offers[0].price', 'missing_required offers[1].lowPrice'],
            self::summary($report->errors()),
        );
        self::assertSame(['missing_recommended offers[0].availability'], self::summary($report->warnings()));

        $report = self::check(Schema::product()->set('offers', ['price' => 1, 'availability' => 'x']), $rules);
        self::assertSame(['missing_required offers.lowPrice'], self::summary($report->errors()), 'first variant');
    }

    public function testPlainTextWhereANodeIsExpected(): void
    {
        $node = Schema::article()->set('author', 'Ann');
        $set = ['required' => ['name'], 'recommended' => ['url']];

        $report = self::check($node, ['a' => ['types' => ['Article'], 'nested' => ['author' => $set]]]);
        self::assertSame(['missing_required author.name'], self::summary($report->errors()));
        self::assertSame([], $report->warnings());

        $report = self::check($node, ['a' => ['types' => ['Article'], 'nested' => ['author' => $set + ['allowText' => true]]]]);
        self::assertSame([], $report->errors());
    }

    public function testConditionals(): void
    {
        $rules = ['job' => ['types' => ['JobPosting'], 'conditional' => [
            ['if' => ['path' => 'jobLocationType', 'equals' => 'TELECOMMUTE'], 'then' => ['required' => ['applicantLocationRequirements']]],
            ['if' => ['path' => 'jobLocationType', 'present' => false], 'then' => ['required' => ['jobLocation']]],
            ['if' => ['path' => 'hiringOrganization', 'type' => 'Organization'], 'then' => ['required' => ['hiringOrganization.name']]],
        ]]];

        self::assertSame(['missing_required jobLocation'], self::summary(self::check(Schema::jobPosting(), $rules)->errors()));
        self::assertSame(
            ['missing_required applicantLocationRequirements', 'missing_required hiringOrganization.name'],
            self::summary(self::check(
                Schema::jobPosting()->set('jobLocationType', 'TELECOMMUTE')->set('hiringOrganization', Schema::organization()),
                $rules,
            )->errors()),
        );
    }

    public function testDates(): void
    {
        $rules = ['a' => ['types' => ['Article'], 'dates' => ['datePublished', 'temporal']]];

        foreach (['2026-12-28', '2026-12-28T10:30', '2026-12-28T10:30:00-03:00', '2026-12-28T10:30:00.5Z'] as $date) {
            $node = Schema::article()->set('datePublished', $date)->set('dateModified', $date);
            self::assertSame([], self::check($node, $rules)->errors(), $date);
        }

        foreach (['28/12/2026', '2026-02-30', '2026-12-28 10:30', '2026-12-28T25:00', 'today', '2026', 2026] as $date) {
            $node = Schema::article()->set('datePublished', $date);
            self::assertSame(['invalid_date datePublished'], self::summary(self::check($node, $rules)->errors()), (string) $date);
        }

        self::assertSame(['invalid_date temporal'], self::summary(self::check(Schema::article()->set('temporal', '1/2'), $rules)->errors()));
    }

    public function testWellKnownDatePropertiesAreCheckedWithoutAnyRule(): void
    {
        $node = Schema::person()->set('birthDate', '1980')->set('subjectOf', Schema::event()->set('startDate', '28/12/2026'));

        self::assertSame(['invalid_date subjectOf.startDate'], self::summary(self::check($node)->errors()));
    }

    public function testRelativeUrlsAreErrors(): void
    {
        $node = Schema::organization()
            ->set('url', '/about')
            ->set('logo', '//cdn.example.com/logo.png')
            ->set('image', ['https://example.com/a.png', 'b.png', Schema::imageObject()->set('url', 'c.png')])
            ->set('sameAs', ['mailto:a@example.com', 'https:///x']);

        self::assertSame(
            [
                'invalid_url url',
                'invalid_url logo',
                'invalid_url image[1]',
                'invalid_url image[2].url',
                'invalid_url sameAs[1]',
            ],
            self::summary(self::check($node)->errors()),
        );
    }

    public function testRulesCanListMoreUrlFields(): void
    {
        $rules = ['crumbs' => ['types' => ['BreadcrumbList'], 'urls' => ['itemListElement.item']]];
        $list = Schema::breadcrumbList()->set('itemListElement', [['item' => 'https://example.com/a'], ['item' => '/b']]);

        self::assertSame(['invalid_url itemListElement[1].item'], self::summary(self::check($list, $rules)->errors()));
    }

    public function testRequiredOnEveryItemButTheLast(): void
    {
        $rules = ['crumbs' => [
            'types' => ['BreadcrumbList'],
            'nested' => ['itemListElement' => ['required' => ['name'], 'requiredExceptLast' => ['item']]],
        ]];
        $list = Schema::breadcrumbList()->set('itemListElement', [
            ['name' => 'a', 'item' => 'https://example.com/a'],
            ['name' => 'b'],
            ['name' => 'c'],
        ]);

        self::assertSame(['missing_required itemListElement[1].item'], self::summary(self::check($list, $rules)->errors()));

        $list->set('itemListElement', ['name' => 'only']);
        self::assertSame([], self::check($list, $rules)->errors());

        $list->set('itemListElement', ['text', ['name' => 'b']]);
        self::assertSame(
            ['missing_required itemListElement[0].name', 'missing_required itemListElement[0].item'],
            self::summary(self::check($list, $rules)->errors()),
        );
    }

    public function testConditionOnAPositiveNumber(): void
    {
        $rules = ['app' => ['types' => ['SoftwareApplication'], 'nested' => ['offers' => [
            'required' => ['price'],
            'conditional' => [['if' => ['path' => 'price', 'greaterThan' => 0], 'then' => ['required' => ['priceCurrency']]]],
        ]]]];

        foreach ([0, '0', '0.00', 'free'] as $price) {
            $node = Schema::softwareApplication()->set('offers', ['price' => $price]);
            self::assertSame([], self::check($node, $rules)->errors(), (string) $price);
        }

        foreach ([1, 0.5, '9.90'] as $price) {
            $node = Schema::softwareApplication()->set('offers', [['price' => 0], ['price' => $price]]);
            self::assertSame(
                ['missing_required offers[1].priceCurrency'],
                self::summary(self::check($node, $rules)->errors()),
                (string) $price,
            );
        }
    }

    public function testPatterns(): void
    {
        $rules = ['widget' => ['types' => ['Product'], 'patterns' => ['sku' => '/^[A-Z]+$/D']]];
        $node = Schema::product()->set('sku', ['AB', 'ab', 3]);

        self::assertSame(
            ['invalid_format sku[1]', 'invalid_format sku[2]'],
            self::summary(self::check($node, $rules)->errors()),
        );
        self::assertSame([], self::check(Schema::product(), $rules)->errors());
    }

    public function testABrokenPatternIsRejected(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        self::check(Schema::product(), ['widget' => ['types' => ['Product'], 'patterns' => ['sku' => '/(']]]);
    }

    public function testPlainTextWhereANodeNeedsOneOfSomething(): void
    {
        $rules = ['a' => ['types' => ['Article'], 'nested' => ['author' => ['oneOf' => [['name', 'alternateName']]]]]];

        self::assertSame(
            ['missing_one_of author.name|author.alternateName'],
            self::summary(self::check(Schema::article()->set('author', 'Ann'), $rules)->errors()),
        );
    }

    public function testNumbersThatJsonCannotHold(): void
    {
        $node = Schema::product()
            ->set('name', NAN)
            ->set('offers', [Schema::offer()->set('price', INF), Schema::offer()->set('price', -INF)]);

        self::assertSame(
            ['unsupported_value name', 'unsupported_value offers[0].price', 'unsupported_value offers[1].price'],
            self::summary(self::check($node)->errors()),
        );
    }

    public function testNumbersRejectsOtherValues(): void
    {
        $rules = ['widget' => ['types' => ['Offer'], 'numbers' => ['price']]];

        self::assertSame(['invalid_value price'], self::summary(self::check(Schema::offer()->set('price', 'R$ 10'), $rules)->errors()));

        foreach ([0, -1, '39.99', null] as $price) {
            self::assertTrue(self::check(Schema::offer()->set('price', $price), $rules)->passes());
        }
    }

    public function testLacksItemHoldsWhenNoItemQualifies(): void
    {
        $condition = ['path' => 'priceSpecification', 'lacksItem' => ['with' => ['price'], 'without' => ['priceType']]];
        $rules = ['widget' => [
            'types' => ['Offer'],
            'conditional' => [['if' => $condition, 'then' => ['required' => ['price']]]],
        ]];

        foreach ([null, [['price' => 1, 'priceType' => 'x']], [['name' => 'x']]] as $specification) {
            self::assertFalse(self::check(['@type' => 'Offer', 'priceSpecification' => $specification], $rules)->passes());
        }

        foreach ([['price' => 0], [['price' => 1, 'priceType' => 'x'], ['price' => 2]], ['@id' => '#elsewhere']] as $specification) {
            self::assertTrue(self::check(['@type' => 'Offer', 'priceSpecification' => $specification], $rules)->passes());
        }
    }

    public function testRecommendedPatternsAreWarnings(): void
    {
        $rules = ['widget' => ['types' => ['Product'], 'recommendedPatterns' => ['sku' => '~^\\d+$~']]];
        $report = self::check(Schema::product()->set('sku', 'A'), $rules);

        self::assertTrue($report->passes());
        self::assertSame(['invalid_format sku'], self::summary($report->warnings()));
        self::assertSame([], self::check(Schema::product()->set('sku', '1'), $rules)->warnings());
    }

    public function testLacksTypeHoldsWhenNoValueIsOfTheType(): void
    {
        $rules = ['widget' => [
            'types' => ['JobPosting'],
            'conditional' => [['if' => ['path' => 'jobLocation', 'lacksType' => 'Place'], 'then' => ['required' => ['title']]]],
        ]];

        foreach ([null, 'Ubá', ['@type' => 'Person', 'name' => 'Ann']] as $location) {
            self::assertFalse(self::check(['@type' => 'JobPosting', 'jobLocation' => $location], $rules)->passes());
        }

        // A subtype counts, and so does a reference to what is not in the data.
        foreach ([['@type' => 'CivicStructure'], [['@type' => 'Person'], ['@type' => 'Place']], ['@id' => '#elsewhere']] as $location) {
            self::assertTrue(self::check(['@type' => 'JobPosting', 'jobLocation' => $location], $rules)->passes());
        }
    }

    public function testAStubGetsNoAutomaticProfile(): void
    {
        $rules = ['widget' => ['types' => ['Product'], 'required' => ['name'], 'stub' => ['isVariantOf', 'url']]];
        $stub = ['@type' => 'Product', 'isVariantOf' => ['@id' => '#g'], 'url' => 'https://example.com/a'];

        self::assertTrue(self::check($stub, $rules)->passes());
        self::assertFalse(self::check($stub + ['sku' => '1'], $rules)->passes());
        self::assertFalse(self::check(['@type' => 'Product', 'url' => 'https://example.com/a'], $rules)->passes());
    }
}
