<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Tests\Core;

use DateTimeImmutable;
use ElePHPant\StructuredData\DateOnly;
use ElePHPant\StructuredData\Tests\Core\Fixtures\Person;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class DateOnlyTest extends TestCase
{
    public function testRendersOnlyTheDate(): void
    {
        $person = Person::make()
            ->set('birthDate', DateOnly::from(new DateTimeImmutable('2026-12-28 23:59:00 -03:00')))
            ->set('deathDate', DateOnly::from('2028-02-29'));

        self::assertSame(['@type' => 'Person', 'birthDate' => '2026-12-28', 'deathDate' => '2028-02-29'], $person->toArray());
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function invalidStrings(): iterable
    {
        yield 'empty' => [''];
        yield 'brazilian' => ['28/12/2026'];
        yield 'date time' => ['2026-12-28T10:00:00'];
        yield 'impossible day' => ['2026-02-29'];
        yield 'short month' => ['2026-1-05'];
        yield 'relative' => ['tomorrow'];
        yield 'trailing newline' => ["2026-12-28\n"];
    }

    #[DataProvider('invalidStrings')]
    public function testOtherStringsAreRejected(string $value): void
    {
        $this->expectException(InvalidArgumentException::class);

        DateOnly::from($value);
    }
}
