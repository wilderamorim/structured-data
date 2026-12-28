<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Tests\Generator;

use ElePHPant\StructuredData\Build\Generator\Generator;
use ElePHPant\StructuredData\Build\Generator\Vocabulary;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use RuntimeException;

final class GeneratorTest extends TestCase
{
    public function testGeneratesOneFileSetFromSchemaTermsOnly(): void
    {
        $files = (new Generator(self::vocabulary([
            self::type('Thing'),
            self::type('Place', ['schema:Thing', 'gs1:Location']),
            ['@id' => 'gs1:Location', '@type' => 'rdfs:Class', 'rdfs:comment' => 'External.'],
            self::property('name', ['Thing'], ['schema:Text']),
            self::property('geo', ['Place', 'gs1:Location'], ['schema:Place']),
        ])))->files();

        self::assertSame([
            'Schema.php',
            'Schema/Contracts/PlaceContract.php',
            'Schema/Contracts/ThingContract.php',
            'Schema/Place.php',
            'Schema/Properties/HasGeo.php',
            'Schema/Properties/HasName.php',
            'Schema/Thing.php',
            'Schema/TypeMap.php',
        ], array_keys($files));
        self::assertStringContainsString('interface PlaceContract extends ThingContract', $files['Schema/Contracts/PlaceContract.php']);
        self::assertStringContainsString('use HasName;', $files['Schema/Place.php']);
        self::assertStringNotContainsString('HasGeo', $files['Schema/Thing.php']);
        self::assertStringContainsString('CC BY-SA 3.0', $files['Schema/Thing.php']);
    }

    public function testRenamesTypesThatPhpCannotName(): void
    {
        $files = (new Generator(self::vocabulary([self::type('3DModel'), self::type('Class')])))->files();

        self::assertStringContainsString("public const TYPE = '3DModel';", $files['Schema/ThreeDModel.php']);
        self::assertStringContainsString("public const TYPE = 'Class';", $files['Schema/SchemaClass.php']);
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function reservedNames(): iterable
    {
        foreach (['set', 'id', 'toArray', 'validate', 'assertValid', 'reference'] as $name) {
            yield $name => [$name];
        }
    }

    #[DataProvider('reservedNames')]
    public function testFailsWhenAPropertyCollidesWithANodeMethod(string $name): void
    {
        $generator = new Generator(self::vocabulary([self::type('Thing'), self::property($name, ['Thing'], [])]));

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage($name);

        $generator->files();
    }

    public function testDescriptionsCannotBreakTheDocblock(): void
    {
        $thing = ['rdfs:comment' => "Ends */ here.\\n\\n@type at line start, see [[Place]]."] + self::type('Thing');
        $file = (new Generator(self::vocabulary([$thing])))->files()['Schema/Thing.php'];

        self::assertStringNotContainsString('*/ here', $file);
        self::assertStringNotContainsString('* @type', $file);
        self::assertStringContainsString('see Place.', $file);
    }

    public function testMarksSupersededAndPendingTerms(): void
    {
        $old = ['schema:supersededBy' => ['@id' => 'schema:name']] + self::property('title', ['Thing'], []);
        $thing = ['schema:isPartOf' => ['@id' => 'https://pending.schema.org']] + self::type('Thing');
        $files = (new Generator(self::vocabulary([$thing, $old])))->files();

        self::assertStringContainsString('@deprecated Superseded by name.', $files['Schema/Properties/HasTitle.php']);
        self::assertStringContainsString('Pending', $files['Schema/Thing.php']);
    }

    public function testCommittedFilesMatchTheVocabulary(): void
    {
        $root = dirname(__DIR__, 2);
        $vocabulary = Vocabulary::fromFile($root . '/build/vocabulary/schemaorg-30.1.jsonld', '30.1');

        // schema.org 30.1: 939 classes, 18 of them data types.
        self::assertCount(921, $vocabulary->types);
        self::assertCount(1538, $vocabulary->properties);
        self::assertCount(81, $vocabulary->members);

        $generator = new Generator($vocabulary);
        $files = $generator->files();

        self::assertSame($files, $generator->files(), 'The generator is not deterministic.');

        $committed = ['Schema.php'];

        foreach (['', 'Contracts/', 'Properties/', 'Enums/'] as $directory) {
            foreach ((array) glob($root . '/src/Schema/' . $directory . '*.php') as $path) {
                $committed[] = substr((string) $path, strlen($root . '/src/'));
            }
        }

        sort($committed, SORT_STRING);
        self::assertSame(array_keys($files), $committed, 'Run "composer generate".');

        foreach ($files as $path => $contents) {
            self::assertTrue(file_get_contents($root . '/src/' . $path) === $contents, $path . ' is stale.');
        }
    }

    /**
     * @param list<array<string, mixed>> $graph
     */
    private static function vocabulary(array $graph): Vocabulary
    {
        return Vocabulary::fromGraph($graph, '30.1');
    }

    /**
     * @param list<string> $parents
     *
     * @return array<string, mixed>
     */
    private static function type(string $name, array $parents = []): array
    {
        return [
            '@id' => 'schema:' . $name,
            '@type' => 'rdfs:Class',
            'rdfs:comment' => $name . '.',
            'rdfs:subClassOf' => array_map(static fn(string $id): array => ['@id' => $id], $parents),
        ];
    }

    /**
     * @param list<string> $domains names of schema types, or full ids
     * @param list<string> $ranges
     *
     * @return array<string, mixed>
     */
    private static function property(string $name, array $domains, array $ranges): array
    {
        return [
            '@id' => 'schema:' . $name,
            '@type' => 'rdf:Property',
            'rdfs:comment' => $name . '.',
            'schema:domainIncludes' => self::ids($domains),
            'schema:rangeIncludes' => self::ids($ranges),
        ];
    }

    /**
     * @param list<string> $names
     *
     * @return list<array{'@id': string}>
     */
    private static function ids(array $names): array
    {
        return array_map(
            static fn(string $id): array => ['@id' => str_contains($id, ':') ? $id : 'schema:' . $id],
            $names,
        );
    }
}
