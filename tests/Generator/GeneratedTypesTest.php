<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Tests\Generator;

use ElePHPant\StructuredData\Node;
use ElePHPant\StructuredData\Reference;
use ElePHPant\StructuredData\Schema;
use Error;
use PHPUnit\Framework\TestCase;
use ReflectionClass;
use ReflectionMethod;

final class GeneratedTypesTest extends TestCase
{
    public function testEveryTypeClassIsInstantiableAndRendersItsType(): void
    {
        $factories = (new ReflectionClass(Schema::class))->getMethods(ReflectionMethod::IS_STATIC);
        $types = [];

        foreach ($factories as $factory) {
            $node = $factory->invoke(null);

            self::assertInstanceOf(Node::class, $node);
            self::assertSame($node::class, Schema\TypeMap::classFor($node::TYPE));
            self::assertSame(['@type' => $node::TYPE], $node->toArray());
            $types[] = $node::TYPE;
        }

        self::assertCount(count((array) glob(dirname(__DIR__, 2) . '/src/Schema/*.php')) - 1, array_unique($types));
    }

    public function testEveryEnumerationImplementsItsContract(): void
    {
        $paths = (array) glob(dirname(__DIR__, 2) . '/src/Schema/Enums/*.php');
        self::assertCount(81, $paths);

        foreach ($paths as $path) {
            $type = basename((string) $path, '.php');
            $enum = 'ElePHPant\\StructuredData\\Schema\\Enums\\' . $type;

            self::assertTrue(is_subclass_of($enum, 'ElePHPant\\StructuredData\\Schema\\Contracts\\' . $type . 'Contract'));
            self::assertSame($enum, Schema\TypeMap::classFor($type));
        }
    }

    public function testLocalBusinessHasPropertiesFromBothParents(): void
    {
        $business = Schema::localBusiness()
            ->name('Padaria')
            ->address(Schema::postalAddress()->addressLocality('Visconde do Rio Branco'))
            ->legalName('Padaria Ltda')
            ->geo(new Reference('https://example.com/#geo'));

        self::assertInstanceOf(Schema\Contracts\PlaceContract::class, $business);
        self::assertInstanceOf(Schema\Contracts\OrganizationContract::class, $business);
        self::assertSame([
            '@type' => 'LocalBusiness',
            'name' => 'Padaria',
            'address' => ['@type' => 'PostalAddress', 'addressLocality' => 'Visconde do Rio Branco'],
            'legalName' => 'Padaria Ltda',
            'geo' => ['@id' => 'https://example.com/#geo'],
        ], $business->toArray());
    }

    public function testAdditionalTypeAndIdentifierAreOrdinaryProperties(): void
    {
        $thing = Schema::thing()->additionalType('https://example.com/Bakery')->identifier('abc');

        self::assertSame(
            ['@type' => 'Thing', 'additionalType' => 'https://example.com/Bakery', 'identifier' => 'abc'],
            $thing->toArray(),
        );
        self::assertNull($thing->getId());
    }

    public function testUnknownMethodThrows(): void
    {
        $this->expectException(Error::class);

        // @phpstan-ignore method.notFound
        Schema::thing()->nmae('typo');
    }

    public function testEnumerationCasesRenderTheirUrl(): void
    {
        self::assertSame('https://schema.org/Monday', Schema\Enums\DayOfWeek::Monday->value);
        self::assertSame(
            'https://schema.org/Monday',
            Schema::openingHoursSpecification()->dayOfWeek(Schema\Enums\DayOfWeek::Monday)->toArray()['dayOfWeek'],
        );
    }

    public function testTypeMap(): void
    {
        self::assertSame(Schema\ThreeDModel::class, Schema\TypeMap::classFor('3DModel'));
        self::assertSame(Schema\SchemaClass::class, Schema\TypeMap::classFor('Class'));
        self::assertNull(Schema\TypeMap::classFor('Text'));
        self::assertNull(Schema\TypeMap::classFor('Nope'));
        self::assertTrue(Schema\TypeMap::hasProperty('Dentist', 'name'));
        self::assertTrue(Schema\TypeMap::hasProperty('Dentist', 'legalName'));
        self::assertTrue(Schema\TypeMap::hasProperty('Dentist', 'geo'));
        self::assertTrue(Schema\TypeMap::hasProperty('DayOfWeek', 'name'));
        self::assertFalse(Schema\TypeMap::hasProperty('Thing', 'legalName'));
        self::assertFalse(Schema\TypeMap::hasProperty('Dentist', 'nope'));
        self::assertFalse(Schema\TypeMap::hasProperty('Nope', 'name'));
    }
}
