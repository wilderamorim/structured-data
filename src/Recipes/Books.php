<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Recipes;

use DateTimeInterface;
use ElePHPant\StructuredData\Node;
use ElePHPant\StructuredData\Schema;
use InvalidArgumentException;
use ReflectionMethod;
use ReflectionParameter;
use Stringable;

/**
 * The nested entries of the book feed: editions, buy and borrow actions and library branches.
 *
 * Every builder leaves out null and '', never fills in a value, and returns null when nothing is given. Arrays are
 * indexed by the parameter names of the builder.
 *
 * @internal
 */
final class Books
{
    /**
     * One edition of a work.
     *
     * @param string|null $format "Paperback", "Hardcover", "EBook" or "AudiobookFormat"
     * @param string|null $language ISO 639-1 code, such as "en"
     * @param array<array-key, string|int|null>|null $identifiers values indexed by "OCLC_NUMBER", "LCCN" or "JP_E-CODE"
     * @param array<array-key, mixed>|Node|null $read the arguments of readAction(), or a node
     * @param array<array-key, mixed>|Node|null $borrow the arguments of borrowAction(), or a node
     * @param string|object|null $author only when it differs from the author of the work
     */
    public static function edition(
        ?string $id = null,
        ?string $isbn = null,
        ?string $edition = null,
        ?string $format = null,
        ?string $language = null,
        ?string $url = null,
        DateTimeInterface|Stringable|string|null $datePublished = null,
        ?array $identifiers = null,
        array|Node|null $read = null,
        array|Node|null $borrow = null,
        ?string $name = null,
        ?string $sameAs = null,
        string|object|null $author = null,
    ): ?Schema\Book {
        $values = [];

        foreach ($identifiers ?? [] as $property => $value) {
            $node = ($value === null || $value === '') ? null : Schema::propertyValue()
                ->set('propertyID', (string) $property)
                ->set('value', (string) $value);

            if ($node !== null) {
                $values[] = $node;
            }
        }

        $actions = array_values(array_filter([
            is_array($read) ? self::invoke('readAction', $read) : $read,
            is_array($borrow) ? self::invoke('borrowAction', $borrow) : $borrow,
        ]));

        $book = self::filled(Schema::book(), [
            'isbn' => $isbn,
            'bookEdition' => $edition,
            'bookFormat' => Commerce::term($format),
            'inLanguage' => $language,
            'url' => $url,
            'datePublished' => $datePublished,
            'identifier' => self::oneOrList($values),
            'potentialAction' => self::oneOrList($actions),
            'name' => $name,
            'sameAs' => $sameAs,
            'author' => Posts::author($author),
        ]);

        if ($book === null && ($id ?? '') === '') {
            return null;
        }

        return ($book ?? Schema::book())->id($id ?? '');
    }

    /**
     * Where the book is bought or read.
     *
     * @param list<string>|string|null $platforms "DesktopWebPlatform", "AndroidPlatform" or "IOSPlatform"
     * @param list<array<array-key, mixed>>|null $offers each with the arguments of offer()
     * @param list<array<array-key, mixed>>|null $targets instead of url and platforms, when addresses differ by
     *                                                    platform: each with "url" and "platforms"
     */
    public static function readAction(
        ?string $url = null,
        array|string|null $platforms = null,
        ?array $offers = null,
        ?array $targets = null,
    ): ?Schema\ReadAction {
        $nodes = array_values(array_filter(array_map(static fn(array $offer): ?Node => self::invoke('offer', $offer), $offers ?? [])));

        return self::filled(Schema::readAction(), [
            'target' => self::targets($url, $platforms, $targets),
            'expectsAcceptanceOf' => self::oneOrList($nodes),
        ]);
    }

    /**
     * Where the book is borrowed.
     *
     * @param string|null $library the id of the library system, described in the library feed
     * @param list<string>|string|null $platforms
     * @param list<array<array-key, mixed>>|null $targets see readAction()
     */
    public static function borrowAction(
        ?string $url = null,
        array|string|null $platforms = null,
        ?string $library = null,
        ?array $targets = null,
    ): ?Schema\BorrowAction {
        return self::filled(Schema::borrowAction(), [
            'lender' => ($library ?? '') === '' ? null : Schema::librarySystem()->id((string) $library),
            'target' => self::targets($url, $platforms, $targets),
        ]);
    }

    /**
     * How a user gets the book.
     *
     * @param string|null $category "nologinrequired", "free", "subscription", "rental" or "purchase"
     * @param int|float|string|null $price needed for a purchase or rental
     * @param list<string>|string|null $regions ISO 3166-1 alpha-2 codes of the countries
     */
    public static function offer(
        ?string $category = null,
        int|float|string|null $price = null,
        ?string $priceCurrency = null,
        array|string|null $regions = null,
        DateTimeInterface|Stringable|string|null $availabilityStarts = null,
        DateTimeInterface|Stringable|string|null $availabilityEnds = null,
    ): ?Schema\Offer {
        $countries = array_values(array_filter(array_map(
            static fn(string $code): ?Node => self::filled(Schema::country(), ['name' => $code]),
            (array) $regions,
        )));

        return self::filled(Schema::offer(), [
            'category' => $category,
            'price' => $price,
            'priceCurrency' => $priceCurrency,
            'availabilityStarts' => $availabilityStarts,
            'availabilityEnds' => $availabilityEnds,
            'eligibleRegion' => self::oneOrList($countries),
        ]);
    }

    /**
     * A branch of a library system.
     *
     * @param string|null $addressCountry ISO 3166-1 code
     */
    public static function branch(
        ?string $id = null,
        ?string $name = null,
        ?string $streetAddress = null,
        ?string $addressLocality = null,
        ?string $addressRegion = null,
        ?string $postalCode = null,
        ?string $addressCountry = null,
    ): ?Schema\Library {
        $library = self::filled(Schema::library(), [
            'name' => $name,
            'location' => self::filled(Schema::postalAddress(), [
                'streetAddress' => $streetAddress,
                'addressLocality' => $addressLocality,
                'addressRegion' => $addressRegion,
                'postalCode' => $postalCode,
                'addressCountry' => $addressCountry,
            ]),
        ]);

        if ($library === null && ($id ?? '') === '') {
            return null;
        }

        return ($library ?? Schema::library())->id($id ?? '');
    }

    /**
     * Calls a builder with the values of an array indexed by its parameter names.
     *
     * @param array<array-key, mixed> $arguments
     *
     * @throws InvalidArgumentException for an unknown key
     *
     * @internal
     */
    public static function invoke(string $builder, array $arguments): ?Node
    {
        $method = new ReflectionMethod(self::class, $builder);
        $names = array_map(static fn(ReflectionParameter $parameter): string => $parameter->getName(), $method->getParameters());
        $unknown = array_diff(array_keys($arguments), $names);

        if ($unknown !== []) {
            throw new InvalidArgumentException(sprintf('Unknown key "%s" for %s.', implode('", "', $unknown), $builder));
        }

        /** @var Node|null $node */
        $node = $method->invokeArgs(null, $arguments);

        return $node;
    }

    /**
     * @param list<Node> $nodes
     *
     * @return Node|list<Node>|null
     */
    public static function oneOrList(array $nodes): Node|array|null
    {
        return count($nodes) > 1 ? $nodes : $nodes[0] ?? null;
    }

    /**
     * @param list<string>|string|null $platforms
     * @param list<array<array-key, mixed>>|null $targets
     *
     * @return Node|list<Node>|null
     */
    private static function targets(?string $url, array|string|null $platforms, ?array $targets): Node|array|null
    {
        if ($targets !== null && (($url ?? '') !== '' || ($platforms !== null && $platforms !== '' && $platforms !== []))) {
            throw new InvalidArgumentException('Give "url" and "platforms", or "targets", not both.');
        }

        $nodes = [];

        foreach ($targets ?? [['url' => $url, 'platforms' => $platforms]] as $target) {
            $unknown = array_diff(array_keys($target), ['url', 'platforms']);

            if ($unknown !== []) {
                throw new InvalidArgumentException(sprintf('Unknown key "%s" in a target.', implode('", "', $unknown)));
            }

            /** @var list<string>|string|null $platform */
            $platform = $target['platforms'] ?? null;
            $node = self::filled(Schema::entryPoint(), [
                'urlTemplate' => $target['url'] ?? null,
                'actionPlatform' => Commerce::terms($platform),
            ]);

            if ($node !== null) {
                $nodes[] = $node;
            }
        }

        return self::oneOrList($nodes);
    }

    /**
     * @template N of Node
     *
     * @param N $node
     * @param array<string, mixed> $properties
     *
     * @return N|null
     */
    private static function filled(Node $node, array $properties): ?Node
    {
        $filled = false;

        foreach ($properties as $name => $value) {
            $node->set($name, $value);
            $filled = $filled || $node->has($name);
        }

        return $filled ? $node : null;
    }
}
