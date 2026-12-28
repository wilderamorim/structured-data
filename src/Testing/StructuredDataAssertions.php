<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Testing;

use ElePHPant\StructuredData\Graph;
use ElePHPant\StructuredData\Node;
use ElePHPant\StructuredData\Recipes\Recipe;
use ElePHPant\StructuredData\Validation\Issue;
use ElePHPant\StructuredData\Validation\Level;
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
     * @param Node|Graph|Recipe<covariant Node>|string $subject a node, a graph, a recipe (validated with its own profile
     *                                                        unless one is given), a JSON-LD string or HTML with
     *                                                        JSON-LD script elements
     */
    public static function assertValidStructuredData(Node|Graph|Recipe|string $subject, ?string $profile = null): void
    {
        $validator = static::structuredDataValidator();
        $report = match (true) {
            $subject instanceof Recipe => $validator->validate($subject->graph(), $profile ?? $subject->validationProfile()),
            ! is_string($subject) => $validator->validate($subject, $profile),
            self::isHtml($subject) => $validator->validateHtml($subject, $profile),
            default => $validator->validateJson($subject, $profile),
        };

        // For a page, having no JSON-LD is only a notice; for an assertion it is a failure.
        $failures = array_filter(
            $report->issues(),
            static fn(Issue $issue): bool => $issue->level === Level::Error || $issue->code === 'no_json_ld',
        );

        Assert::assertEmpty($failures, "The structured data has errors:\n" . implode("\n", $failures));
    }

    /**
     * Override to validate against your own profiles.
     */
    protected static function structuredDataValidator(): Validator
    {
        return new Validator();
    }

    /**
     * Anything with markup that does not start like JSON.
     */
    private static function isHtml(string $subject): bool
    {
        $start = ltrim(str_starts_with($subject, "\u{FEFF}") ? substr($subject, 3) : $subject);

        return str_contains($start, '<') && ! str_starts_with($start, '{') && ! str_starts_with($start, '[');
    }
}
