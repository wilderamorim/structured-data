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
        $documents = is_string($subject) ? self::decodeJsonLd($subject) : [$subject];
        $validator = new Validator();
        $errors = [];

        foreach ($documents as $document) {
            array_push($errors, ...$validator->validate($document, $profile)->errors());
        }

        Assert::assertEmpty($errors, "The structured data has errors:\n" . implode("\n", $errors));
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
