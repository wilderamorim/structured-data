<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Tests\Recipes;

use ElePHPant\StructuredData\StructuredData;
use ElePHPant\StructuredData\Validation\Issue;
use ElePHPant\StructuredData\Validation\Level;
use ElePHPant\StructuredData\Validation\Report;

final class RemovedFeaturesTest extends RecipeTestCase
{
    public function testFaqPage(): void
    {
        $faq = StructuredData::faqPage()
            ->question('How to find an apprenticeship?', '<p>We provide an official service.</p>')
            ->question('Whom to contact?', 'The apprenticeship office.');

        self::assertSame('FAQPage', self::at($faq, '@type'));
        self::assertSame('The apprenticeship office.', self::at($faq, 'mainEntity.1.acceptedAnswer.text'));
        self::assertSame([], self::errors($faq->validate()));
        self::assertStringContainsString('May 7, 2026', self::notices($faq->validate()));
        self::assertContains(
            'missing_required mainEntity.acceptedAnswer',
            self::errors(StructuredData::faqPage()->question('Why?')->validate()),
        );
    }

    public function testHowTo(): void
    {
        $howTo = StructuredData::howTo()
            ->name('How to tile a kitchen backsplash')
            ->totalTime(90)
            ->estimatedCost(100, 'USD')
            ->supply('tiles', 'thin-set mortar')
            ->tool('notched trowel')
            ->step('Turn off the power.', 'Prepare')
            ->step('Apply the mortar.');

        self::assertSame('PT1H30M', self::at($howTo, 'totalTime'));
        self::assertSame('HowToSupply', self::at($howTo, 'supply.0.@type'));
        self::assertSame(2, count((array) self::at($howTo, 'step')));
        self::assertSame([], self::errors($howTo->validate()));
        self::assertStringContainsString('September 13, 2023', self::notices($howTo->validate()));
    }

    public function testACookingRecipeIsNotToldAboutHowTo(): void
    {
        $report = StructuredData::recipe()->name('A')->image('https://e.com/a.jpg')->node()->validate();

        self::assertStringNotContainsString('How-to', self::notices($report));
    }

    private static function notices(Report $report): string
    {
        return implode("\n", array_map(
            static fn(Issue $issue): string => $issue->message,
            array_filter($report->issues(), static fn(Issue $issue): bool => $issue->level === Level::Notice),
        ));
    }
}
