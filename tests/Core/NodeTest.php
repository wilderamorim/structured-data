<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Tests\Core;

use DateTime;
use DateTimeImmutable;
use ElePHPant\StructuredData\GenericNode;
use ElePHPant\StructuredData\Reference;
use ElePHPant\StructuredData\Tests\Core\Fixtures\Availability;
use ElePHPant\StructuredData\Tests\Core\Fixtures\Person;
use InvalidArgumentException;
use LogicException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use stdClass;
use Stringable;

final class NodeTest extends TestCase
{
    public function testMakeUsesTheTypeConstantAndOmitsContext(): void
    {
        $person = Person::make()->set('name', 'Ana');

        self::assertSame(['@type' => 'Person', 'name' => 'Ana'], $person->toArray());
    }

    public function testIdIsOptionalAndEmittedAfterType(): void
    {
        $person = Person::make();

        self::assertNull($person->getId());

        $person->set('name', 'Ana')->id('https://example.com/#ana');

        self::assertSame('https://example.com/#ana', $person->getId());
        self::assertSame(['@type', '@id', 'name'], array_keys($person->toArray()));
    }

    public function testEmptyIdIsOmitted(): void
    {
        $person = Person::make()->id('');

        self::assertNull($person->getId());
        self::assertSame(['@type' => 'Person'], $person->toArray());
    }

    public function testSeveralTypesBecomeAnArrayWithoutDuplicates(): void
    {
        $person = Person::make()->addType('Patient')->addType('Person');

        self::assertSame(['@type' => ['Person', 'Patient']], $person->toArray());
    }

    public function testGenericNodeTakesItsTypes(): void
    {
        self::assertSame(['@type' => 'Thing'], GenericNode::of('Thing')->toArray());
        self::assertSame(['@type' => ['Book', 'Product']], GenericNode::of('Book', 'Product')->toArray());
    }

    public function testGenericNodeRequiresAType(): void
    {
        $this->expectException(InvalidArgumentException::class);

        GenericNode::of();
    }

    public function testEmptyValuesAreOmittedRecursively(): void
    {
        $person = Person::make()
            ->set('a', null)
            ->set('b', '')
            ->set('c', [])
            ->set('d', [null, '', []])
            ->set('e', ['x' => ['y' => null]])
            ->set('f', new class implements Stringable {
                public function __toString(): string
                {
                    return '';
                }
            })
            ->set('g', [null, 'kept', '']);

        self::assertSame(['@type' => 'Person', 'g' => ['kept']], $person->toArray());
    }

    public function testZeroAndFalseAreKept(): void
    {
        $person = Person::make()->set('a', 0)->set('b', '0')->set('c', false)->set('d', 0.0);

        self::assertSame(['@type' => 'Person', 'a' => 0, 'b' => '0', 'c' => false, 'd' => 0.0], $person->toArray());
    }

    public function testValuesAreNormalized(): void
    {
        $person = Person::make()
            ->set('date', new DateTimeImmutable('2026-12-28 10:30:00 -03:00'))
            ->set('enum', Availability::InStock)
            ->set('text', new class implements Stringable {
                public function __toString(): string
                {
                    return 'from object';
                }
            })
            ->set('knows', [Person::make()->set('name', 'Bia'), new Reference('https://example.com/#caio')]);

        self::assertSame([
            '@type' => 'Person',
            'date' => '2026-12-28T10:30:00-03:00',
            'enum' => 'https://schema.org/InStock',
            'text' => 'from object',
            'knows' => [
                ['@type' => 'Person', 'name' => 'Bia'],
                ['@id' => 'https://example.com/#caio'],
            ],
        ], $person->toArray());
    }

    public function testOtherObjectsAreRejected(): void
    {
        $person = Person::make()->set('bad', [new stdClass()]);

        $this->expectException(InvalidArgumentException::class);

        $person->toArray();
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function reservedNames(): iterable
    {
        yield 'empty' => [''];
        yield 'context' => ['@context'];
        yield 'type' => ['@type'];
        yield 'id' => ['@id'];
    }

    #[DataProvider('reservedNames')]
    public function testReservedPropertyNamesAreRejected(string $name): void
    {
        $this->expectException(InvalidArgumentException::class);

        Person::make()->set($name, 'x');
    }

    public function testGetAndHas(): void
    {
        $person = Person::make()->set('name', 'Ana')->set('empty', '')->set('zero', 0);

        self::assertSame('Ana', $person->get('name'));
        self::assertSame('', $person->get('empty'));
        self::assertNull($person->get('missing'));
        self::assertTrue($person->has('name'));
        self::assertTrue($person->has('zero'));
        self::assertFalse($person->has('empty'));
        self::assertFalse($person->has('missing'));
    }

    public function testReferencePointsToTheId(): void
    {
        $reference = Person::make()->id('https://example.com/#ana')->reference();

        self::assertSame('https://example.com/#ana', $reference->id);
    }

    public function testReferenceWithoutIdIsNotInvented(): void
    {
        $this->expectException(LogicException::class);

        Person::make()->reference();
    }

    public function testReferenceRejectsAnEmptyId(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new Reference('');
    }

    public function testCloneIsDeep(): void
    {
        $friend = Person::make()->set('name', 'Bia');
        $date = new DateTime('2026-12-28 00:00:00 +00:00');
        $original = Person::make()->set('knows', [$friend])->set('birthDate', $date);
        $before = $original->toArray();

        $copy = clone $original;
        $knows = $copy->get('knows');
        self::assertIsArray($knows);
        self::assertInstanceOf(Person::class, $knows[0]);
        $knows[0]->set('name', 'changed');
        $birthDate = $copy->get('birthDate');
        self::assertInstanceOf(DateTime::class, $birthDate);
        $birthDate->modify('+1 day');

        self::assertSame($before, $original->toArray());
    }

    public function testCyclesAreRejected(): void
    {
        $ana = Person::make();
        $bia = Person::make()->set('knows', $ana);

        $this->expectException(InvalidArgumentException::class);

        $ana->set('knows', [$bia]);
    }

    public function testAnArrayThatContainsItselfIsRejected(): void
    {
        $values = [];
        $values['self'] = &$values;

        $this->expectException(InvalidArgumentException::class);
        GenericNode::of('Thing')->set('data', $values);
    }
}
