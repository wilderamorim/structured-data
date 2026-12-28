<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Tests\Recipes;

use ElePHPant\StructuredData\Schema;
use ElePHPant\StructuredData\StructuredData;
use ElePHPant\StructuredData\Validation\Validator;

final class MathAndSpeakableTest extends RecipeTestCase
{
    public function testGoogleMathSolver(): void
    {
        $solver = StructuredData::mathSolver()
            ->name('An awesome math solver')
            ->url('https://www.mathdomain.com/')
            ->usageInfo('https://www.mathdomain.com/privacy')
            ->language('en')
            ->solve('https://mathdomain.com/solve?q={math_expression_string}', ['Polynomial Equation', 'Derivative'])
            ->solve('https://mathdomain.com/trig?q={math_expression_string}', 'Trigonometric Equation');

        self::assertSame(['MathSolver', 'LearningResource'], self::at($solver, '@type'));
        self::assertSame('Math solver', self::at($solver, 'learningResourceType'));
        self::assertSame('required name=math_expression_string', self::at($solver, 'potentialAction.1.mathExpression-input'));
        self::assertSame(['Polynomial Equation', 'Derivative'], self::at($solver, 'potentialAction.0.eduQuestionType'));
        self::assertSame([], self::errors($solver->validate()));
        self::assertSame([], self::warnings($solver->validate()));
    }

    public function testMathSolverRules(): void
    {
        self::assertEqualsCanonicalizing([
            'missing_required potentialAction',
            'missing_required url',
            'missing_required usageInfo',
        ], self::errors(StructuredData::mathSolver()->validate()));

        $solver = StructuredData::mathSolver()->url('https://e.com/')->usageInfo('https://e.com/p')
            ->solve('https://e.com/solve');
        self::assertContains('invalid_format potentialAction.target', self::warnings($solver->validate()));
    }

    public function testSpeakableByCss(): void
    {
        $page = StructuredData::speakable()
            ->name('Quick Brown Fox')
            ->url('https://www.example.com/quick-brown-fox')
            ->cssSelector('.headline', '.summary');

        self::assertSame('WebPage', self::at($page, '@type'));
        self::assertSame('SpeakableSpecification', self::at($page, 'speakable.@type'));
        self::assertSame('.summary', self::at($page, 'speakable.cssSelector.1'));
        self::assertSame([], self::errors($page->validate()));
    }

    public function testSpeakableNeedsOneKindOfSelector(): void
    {
        $empty = StructuredData::speakable()->name('A')->url('https://e.com/a');
        self::assertContains('missing_required speakable', self::errors($empty->validate()));

        $both = StructuredData::speakable()->cssSelector('.a')->xPath('/html/head/title');
        self::assertContains('not_allowed speakable.xPath', self::errors($both->validate()));
    }

    public function testSpeakableOnArticles(): void
    {
        $article = StructuredData::article()->headline('A')->speakable('.headline');

        self::assertSame('.headline', self::at($article, 'speakable.cssSelector'));
        self::assertSame([], self::errors($article->validate()));

        $bad = (new Validator())->validate(Schema::article()->set('speakable', Schema::speakableSpecification()));
        self::assertContains('missing_one_of speakable.cssSelector|speakable.xPath', self::errors($bad));
    }
}
