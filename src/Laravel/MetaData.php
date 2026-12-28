<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Laravel;

use ElePHPant\StructuredData\Meta\Meta;
use Error;
use InvalidArgumentException;

/**
 * Head tags given as an array indexed by method name of Meta, as in ['title' => 'Contact', 'noindex' => true].
 *
 * @internal
 */
final class MetaData
{
    /** Methods of one value. */
    private const VALUES = [
        'title', 'titleFormat', 'description', 'defaultDescription', 'url', 'defaultUrl', 'type', 'siteName', 'locale',
        'publishedTime', 'modifiedTime', 'expirationTime', 'section', 'twitterCard', 'twitterSite', 'twitterCreator',
        'maxImagePreview', 'maxSnippet', 'maxVideoPreview',
    ];

    /** Methods without arguments, called when the value is true. */
    private const FLAGS = ['noindex', 'nofollow', 'withoutTitle', 'withoutTitleFormat'];

    /** Methods that take one value or a list of them. */
    private const LISTS = ['articleTag', 'localeAlternate', 'robots'];

    /** Methods of a name and a value, given as a map. */
    private const MAPS = ['alternate', 'og', 'twitter', 'name', 'property'];

    /** Methods of several arguments: the first one, all of them by name, or a list of either. */
    private const ARGUMENTS = ['image', 'defaultImage', 'video', 'audio', 'author', 'profile', 'link'];

    /**
     * @param array<array-key, mixed> $data
     *
     * @throws InvalidArgumentException for an unknown key or a value its method cannot take
     */
    public static function fill(Meta $meta, array $data): void
    {
        foreach ($data as $key => $value) {
            $key = (string) $key;

            try {
                foreach (self::calls($key, $value) as $arguments) {
                    $method = [$meta, $key];

                    if (is_callable($method)) {
                        $method(...$arguments);
                    }
                }
            } catch (Error|InvalidArgumentException $exception) {
                throw new InvalidArgumentException(
                    sprintf('Invalid value for "%s" of the meta tags: %s', $key, $exception->getMessage()),
                    previous: $exception,
                );
            }
        }
    }

    /**
     * @return list<array<array-key, mixed>> the arguments of each call
     */
    private static function calls(string $key, mixed $value): array
    {
        if (in_array($key, self::VALUES, true)) {
            return [[$value]];
        }

        if (in_array($key, self::FLAGS, true)) {
            return match ($value) {
                true => [[]],
                false, null => [],
                default => throw new InvalidArgumentException(sprintf('"%s" is true or false.', $key)),
            };
        }

        if (in_array($key, self::LISTS, true)) {
            return [array_values(is_array($value) ? $value : [$value])];
        }

        if (in_array($key, self::MAPS, true)) {
            if (! is_array($value)) {
                throw new InvalidArgumentException(sprintf('"%s" takes an array indexed by name.', $key));
            }

            return array_map(
                static fn(int|string $name, mixed $content): array => [(string) $name, $content],
                array_keys($value),
                array_values($value),
            );
        }

        if (in_array($key, self::ARGUMENTS, true)) {
            $items = is_array($value) && array_is_list($value) ? $value : [$value];

            return array_map(static fn(mixed $item): array => is_array($item) ? $item : [$item], $items);
        }

        throw new InvalidArgumentException(sprintf('Unknown key "%s" for the meta tags.', $key));
    }
}
