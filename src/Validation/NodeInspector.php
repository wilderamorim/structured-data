<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Validation;

use ElePHPant\StructuredData\Schema\TypeMap;

/**
 * The checks that apply to every node, with or without a profile: vocabulary, dates and URLs.
 *
 * @internal
 */
final class NodeInspector
{
    /** Properties that Google asks for and schema.org does not define. */
    private const EXTRA_PROPERTIES = ['mathExpression-input', 'startOffset-input'];

    private const DATE_PROPERTIES = [
        'availabilityEnds', 'availabilityStarts', 'birthDate', 'dateCreated', 'dateModified', 'datePosted',
        'datePublished', 'deathDate', 'dissolutionDate', 'endDate', 'expires', 'foundingDate', 'priceValidUntil',
        'startDate', 'uploadDate', 'validFrom', 'validThrough',
    ];

    private const URL_PROPERTIES = ['contentUrl', 'embedUrl', 'image', 'logo', 'sameAs', 'thumbnailUrl', 'url'];

    /**
     * @param array<array-key, mixed> $node
     *
     * @return list<Issue>
     */
    public static function inspect(array $node, string $prefix, Document $document): array
    {
        $issues = [];
        $types = Types::of($node);
        $unknown = array_filter($types, static fn(string $type): bool => ! Types::isKnown($type));

        $keep = static function (Issue $issue) use (&$issues, $document): void {
            if ($document->takeIssue($issue->level)) {
                $issues[] = $issue;
            }
        };

        foreach ($unknown as $type) {
            $keep(new Issue(Level::Warning, 'unknown_type', $prefix . '@type', sprintf(
                'Type "%s" is not in the schema.org vocabulary.',
                Format::excerpt($type),
            )));
        }

        foreach ($node as $property => $value) {
            $property = (string) $property;

            if (str_starts_with($property, '@')) {
                continue;
            }

            if (preg_match('~^(?:https?://schema\.org/|schema:)~', $property) === 1) {
                $document->prefixedProperties = true;
            }

            $name = Format::excerpt($property);

            if ($types !== [] && $unknown === [] && ! self::isKnownProperty($types, $property)) {
                $keep(new Issue(Level::Warning, 'unknown_property', Format::path($prefix . $name), sprintf(
                    'Property "%s" is not defined for %s.',
                    $name,
                    Format::excerpt(implode(', ', $types)),
                )));
            }

            foreach (Document::items($value, $prefix . $name) as [$path, $item]) {
                $path = Format::path($path);

                if (is_array($item)) {
                    array_push($issues, ...self::inspect($item, $path . '.', $document));
                } elseif (is_float($item) && ! is_finite($item)) {
                    $keep(new Issue(Level::Error, 'unsupported_value', $path, sprintf(
                        '"%s" is not a finite number, which JSON cannot hold.',
                        $path,
                    )));
                } elseif (in_array($property, self::DATE_PROPERTIES, true) && ! Format::isDate($item, partial: true)) {
                    $keep(self::invalidDate($path, $item));
                } elseif (
                    in_array($property, self::URL_PROPERTIES, true)
                    && is_string($item) && ! Format::isAbsoluteUrl($item)
                ) {
                    $keep(self::invalidUrl($path, $item));
                }
            }
        }

        return $issues;
    }

    public static function invalidDate(string $path, mixed $value, ?Profile $profile = null): Issue
    {
        return new Issue(Level::Error, 'invalid_date', $path, sprintf(
            '"%s" is not an ISO 8601 date: "%s".',
            $path,
            Format::excerpt(is_scalar($value) ? (string) $value : get_debug_type($value)),
        ), $profile?->name, $profile?->source);
    }

    public static function invalidUrl(string $path, string $value, ?Profile $profile = null): Issue
    {
        return new Issue(Level::Error, 'invalid_url', $path, sprintf(
            '"%s" is not an absolute URL: "%s".',
            $path,
            Format::excerpt($value),
        ), $profile?->name, $profile?->source);
    }

    /**
     * @param list<string> $types
     */
    private static function isKnownProperty(array $types, string $property): bool
    {
        if (in_array($property, self::EXTRA_PROPERTIES, true)) {
            return true;
        }

        foreach ($types as $type) {
            if (TypeMap::hasProperty($type, $property)) {
                return true;
            }
        }

        return false;
    }
}
