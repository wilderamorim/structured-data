<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Testing;

use DOMDocument;
use ElePHPant\StructuredData\Graph;
use ElePHPant\StructuredData\Meta\Meta;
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
     * Passes when the head tags have no validation errors.
     *
     * @param Meta|Recipe<covariant Node> $subject
     */
    public static function assertValidMeta(Meta|Recipe $subject): void
    {
        $errors = ($subject instanceof Recipe ? $subject->meta() : $subject)->validate()->errors();

        Assert::assertEmpty($errors, "The meta tags have errors:\n" . implode("\n", $errors));
    }

    /**
     * Passes when there is a tag with this name, property or rel, or "title", and this content if one is given.
     *
     * @param Meta|Recipe<covariant Node>|string $subject head tags, a recipe or the HTML of a page
     */
    public static function assertMetaTag(Meta|Recipe|string $subject, string $key, ?string $content = null): void
    {
        $values = self::metaValues($subject, $key);

        if ($content === null) {
            Assert::assertNotEmpty($values, sprintf('There is no "%s" tag.', $key));
        } else {
            Assert::assertContains($content, $values, sprintf('No "%s" tag has this content.', $key));
        }
    }

    /**
     * @param Meta|Recipe<covariant Node>|string $subject see assertMetaTag()
     */
    public static function assertNoMetaTag(Meta|Recipe|string $subject, string $key): void
    {
        Assert::assertSame([], self::metaValues($subject, $key), sprintf('There is a "%s" tag.', $key));
    }

    /**
     * Override to validate against your own profiles.
     */
    protected static function structuredDataValidator(): Validator
    {
        return new Validator();
    }

    /**
     * @param Meta|Recipe<covariant Node>|string $subject
     *
     * @return list<string> the content, href or text of each tag
     */
    private static function metaValues(Meta|Recipe|string $subject, string $key): array
    {
        // Names and rels are not case sensitive.
        $key = strtolower($key);

        if (is_string($subject)) {
            return self::htmlMetaValues($subject, $key);
        }

        $values = [];

        foreach (($subject instanceof Recipe ? $subject->meta() : $subject)->toArray() as $tag) {
            $attributes = $tag['attributes'];

            $name = $attributes['name'] ?? $attributes['property'] ?? null;
            $found = $name === null && isset($attributes['rel'])
                ? self::hasRel((string) $attributes['rel'], $key)
                : strtolower((string) ($name ?? $tag['tag'])) === $key;

            if ($found) {
                $values[] = (string) ($attributes['content'] ?? $attributes['href'] ?? $tag['content'] ?? '');
            }
        }

        return $values;
    }

    /**
     * @return list<string>
     */
    private static function htmlMetaValues(string $html, string $key): array
    {
        if (trim($html) === '') {
            return [];
        }

        $document = new DOMDocument();
        $previous = libxml_use_internal_errors(true);
        // Without the declaration the parser reads the page as Latin 1.
        $document->loadHTML('<?xml encoding="UTF-8">' . $html);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $values = [];

        foreach ($document->getElementsByTagName('*') as $element) {
            $value = match ($element->tagName) {
                'meta' => in_array($key, [strtolower($element->getAttribute('name')), strtolower($element->getAttribute('property'))], true)
                    ? $element->getAttribute('content')
                    : null,
                'link' => self::hasRel($element->getAttribute('rel'), $key) ? $element->getAttribute('href') : null,
                // An SVG in the body has titles too.
                'title' => $key === 'title' && $element->parentNode?->nodeName === 'head' ? $element->textContent : null,
                default => null,
            };

            if ($value !== null) {
                $values[] = $value;
            }
        }

        return $values;
    }

    /**
     * "rel" is a list of words, as "shortcut icon"; the whole text is found too.
     */
    private static function hasRel(string $rel, string $key): bool
    {
        $rel = strtolower($rel);

        return $rel === $key || in_array($key, preg_split('~\s+~', $rel, -1, PREG_SPLIT_NO_EMPTY) ?: [], true);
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
