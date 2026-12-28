<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Meta;

use ElePHPant\StructuredData\Validation\Issue;
use ElePHPant\StructuredData\Validation\Level;
use ElePHPant\StructuredData\Validation\Report;

/**
 * The checks of Meta::validate().
 *
 * @internal
 *
 * @phpstan-import-type Tag from Meta
 */
final class Inspector
{
    private const OPEN_GRAPH = 'https://ogp.me/';

    private const HREFLANG = 'https://developers.google.com/search/docs/specialty/international/localized-versions';

    /** The tags whose value is an address, which other sites follow. */
    private const ADDRESSES = [
        'canonical', 'alternate', 'og:url', 'og:image', 'og:image:url', 'og:image:secure_url', 'og:video',
        'og:video:url', 'og:video:secure_url', 'og:audio', 'og:audio:secure_url', 'article:author', 'twitter:image',
    ];

    /**
     * @param list<Tag> $tags
     */
    public static function inspect(array $tags): Report
    {
        $issues = [];
        $present = [];
        $alternates = [];
        $addresses = [];
        $withoutAlt = false;
        $pending = false;

        foreach ($tags as $tag) {
            $attributes = $tag['attributes'];
            $name = (string) ($attributes['name'] ?? $attributes['property'] ?? $attributes['rel'] ?? $tag['tag']);
            $value = (string) ($attributes['content'] ?? $attributes['href'] ?? $tag['content'] ?? '');
            $hreflang = $attributes['hreflang'] ?? null;
            $present[$name] ??= $value;

            // Feeds and other alternates without a language may be relative.
            if (in_array($name, self::ADDRESSES, true) && ($name !== 'alternate' || $hreflang !== null)) {
                $secure = str_ends_with($name, ':secure_url');

                // A host, with or without user and port, and nothing but it before the path.
                $address = '://(?:[^\s/?#]*@)?(?:\[[^\s/?#\]]+\]|[^\s/?#@:\[\]]+)(?::\d*)?(?:[/?#]\S*)?$~iD';

                if (preg_match(($secure ? '~^https' : '~^https?') . $address, $value) !== 1) {
                    $issues[] = new Issue(Level::Error, 'invalid_url', $name, sprintf(
                        '"%s" is not an absolute %s address.',
                        $value,
                        $secure ? 'https' : 'http or https',
                    ), 'meta', self::OPEN_GRAPH);
                }
            }

            if ($name === 'alternate' && is_string($hreflang)) {
                $alternates[] = [$hreflang, $value];
                $addresses[] = $value;
            }

            if ($name === 'og:image') {
                $withoutAlt = $withoutAlt || $pending;
                $pending = true;
            } elseif ($name === 'og:image:alt') {
                $pending = false;
            }
        }

        $issues = [...$issues, ...self::hreflang($alternates)];

        foreach (['title', 'description', 'og:url', 'og:type', 'og:image'] as $name) {
            if (! isset($present[$name]) && ($name !== 'title' || ! isset($present['og:title']))) {
                $issues[] = new Issue(Level::Warning, 'missing_recommended', $name, sprintf('The page has no %s.', $name), 'meta', self::OPEN_GRAPH);
            }
        }

        if ($withoutAlt || $pending) {
            $issues[] = new Issue(Level::Warning, 'missing_image_alt', 'og:image', 'An image has no alternative text.', 'meta', self::OPEN_GRAPH);
        }

        $canonical = $present['canonical'] ?? null;

        if ($alternates !== [] && $canonical !== null && ! in_array($canonical, $addresses, true)) {
            $issues[] = new Issue(
                Level::Warning,
                'missing_self_hreflang',
                'alternate',
                'No alternate has the address of this page: each version lists itself too.',
                'meta',
                self::HREFLANG,
            );
        }

        $locale = $present['og:locale'] ?? null;

        if ($locale !== null && preg_match('~^[a-z]{2,3}_[A-Z]{2}$~D', $locale) !== 1) {
            $issues[] = new Issue(Level::Warning, 'invalid_locale', 'og:locale', sprintf('"%s" is not a locale such as "pt_BR".', $locale), 'meta', self::OPEN_GRAPH);
        }

        foreach (['article', 'profile'] as $type) {
            foreach (array_keys($present) as $name) {
                // PHP turns a numeric name into an integer key.
                $name = (string) $name;

                if (str_starts_with($name, $type . ':') && ($present['og:type'] ?? null) !== $type) {
                    $issues[] = new Issue(Level::Warning, 'type_mismatch', $name, sprintf(
                        '%s:* properties belong to a page of type "%s".',
                        $type,
                        $type,
                    ), 'meta', self::OPEN_GRAPH);

                    break;
                }
            }
        }

        return new Report($issues);
    }

    /**
     * @param list<array{string, string}> $alternates
     *
     * @return list<Issue>
     */
    private static function hreflang(array $alternates): array
    {
        $issues = [];
        $seen = [];

        foreach ($alternates as [$code]) {
            // ISO 639-1, then ISO 15924 and ISO 3166-1; EU, UN and UK are not countries.
            if ($code !== 'x-default' && preg_match('~^[a-z]{2}(-[A-Z][a-z]{3})?(-(?!EU|UN|UK)[A-Z]{2})?$~D', $code) !== 1) {
                $issues[] = new Issue(Level::Error, 'invalid_hreflang', 'alternate', sprintf('"%s" is not a hreflang code.', $code), 'meta', self::HREFLANG);
            }

            // Exact repetitions were dropped, so a second one has another address.
            if (isset($seen[$code])) {
                $issues[] = new Issue(Level::Error, 'duplicate_hreflang', 'alternate', sprintf('"%s" has two addresses.', $code), 'meta', self::HREFLANG);
            }

            $seen[$code] = true;
        }

        return $issues;
    }
}
