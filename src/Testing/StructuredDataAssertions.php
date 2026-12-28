<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Testing;

use ElePHPant\StructuredData\Graph;
use ElePHPant\StructuredData\Node;
use ElePHPant\StructuredData\Validation\Validator;
use PHPUnit\Framework\Assert;

/**
 * Assertions for PHPUnit and Pest test suites. PHPUnit is a development dependency: do not load this elsewhere.
 */
trait StructuredDataAssertions
{
    /**
     * Passes when the data has no validation errors.
     *
     * @param Node|Graph|string $subject a node, a graph, a JSON-LD string or HTML with JSON-LD script elements
     */
    public static function assertValidStructuredData(Node|Graph|string $subject, ?string $profile = null): void
    {
        // All the blocks of a page are one document: references and the forced profile span them.
        $data = is_string($subject) ? self::nodes(self::decodeJsonLd($subject)) : $subject;
        $errors = static::structuredDataValidator()->validate($data, $profile)->errors();

        Assert::assertEmpty($errors, "The structured data has errors:\n" . implode("\n", $errors));
    }

    /**
     * Override to validate against your own profiles.
     */
    protected static function structuredDataValidator(): Validator
    {
        return new Validator();
    }

    /**
     * A block holds a node, a "@graph" document or a list of them.
     *
     * @param list<array<mixed>> $blocks
     *
     * @return list<mixed>
     */
    private static function nodes(array $blocks): array
    {
        $nodes = [];

        foreach ($blocks as $block) {
            array_push($nodes, ...array_is_list($block) ? $block : [$block]);
        }

        return $nodes;
    }

    /**
     * @return non-empty-list<array<mixed>>
     */
    private static function decodeJsonLd(string $subject): array
    {
        $blocks = [$subject];

        if (str_starts_with(ltrim($subject), '<')) {
            preg_match_all(
                '~<script\b[^>]*\btype\s*=\s*["\']application/ld\+json["\'][^>]*>(.*?)</script>~is',
                $subject,
                $matches,
            );
            $blocks = $matches[1];
        }

        $documents = [];

        foreach ($blocks as $block) {
            $document = json_decode($block, true);

            if (! is_array($document)) {
                Assert::fail('Invalid JSON-LD: ' . $block);
            }

            $documents[] = $document;
        }

        if ($documents === []) {
            Assert::fail('No JSON-LD found.');
        }

        return $documents;
    }
}
