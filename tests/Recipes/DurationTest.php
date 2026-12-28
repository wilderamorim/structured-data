<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Tests\Recipes;

use DateInterval;
use ElePHPant\StructuredData\StructuredData;
use PHPUnit\Framework\Attributes\DataProvider;

final class DurationTest extends RecipeTestCase
{
    /**
     * @return iterable<string, array{string, string}>
     */
    public static function signedIntervals(): iterable
    {
        yield 'seconds taken from a minute' => ['1 minute -30 seconds', 'PT30S'];
        yield 'all negative' => ['-30 seconds', '-PT30S'];
        yield 'more taken than given' => ['30 seconds -1 minute', '-PT30S'];
        yield 'hour taken from a day' => ['1 day -1 hour', 'PT23H'];
        yield 'time within a date' => ['1 month 1 minute -30 seconds', 'P1MT30S'];
        yield 'negative date' => ['-1 month -1 day', '-P1M1D'];
    }

    #[DataProvider('signedIntervals')]
    public function testSignedComponentsOfAnIntervalAreAddedUp(string $text, string $expected): void
    {
        $interval = DateInterval::createFromDateString($text);
        self::assertInstanceOf(DateInterval::class, $interval);

        self::assertSame($expected, self::at(StructuredData::howTo()->totalTime($interval), 'totalTime'));
    }

    public function testMixedSignsThatCannotBeAddedUpAreReported(): void
    {
        $interval = DateInterval::createFromDateString('1 month -30 seconds');
        self::assertInstanceOf(DateInterval::class, $interval);
        $recipe = StructuredData::recipe()->totalTime($interval);

        self::assertSame('P1MT-30S', self::at($recipe, 'totalTime'));
        self::assertContains('invalid_format totalTime', self::errors($recipe->validate()));
    }

    public function testNotANumberIsKeptToBeReported(): void
    {
        $recipe = StructuredData::recipe()->totalTime(NAN);

        self::assertSame('NAN', self::at($recipe, 'totalTime'));
        self::assertContains('invalid_format totalTime', self::errors($recipe->validate()));
    }
}
