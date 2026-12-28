<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Validation;

/**
 * Value formats.
 *
 * @internal
 */
final class Format
{
    private const DATE = '/^(?<year>\d{4})(?:-(?<month>\d{2})(?:-(?<day>\d{2})'
        . '(?:T(?:[01]\d|2[0-3]):[0-5]\d(?::[0-5]\d(?:\.\d+)?)?(?:Z|[+-](?:[01]\d|2[0-3])(?::?[0-5]\d)?)?)?)?)?$/D';

    /**
     * An ISO 8601 date or date-time.
     *
     * @param bool $partial whether "2026" and "2026-12" are accepted
     */
    public static function isDate(mixed $value, bool $partial = false): bool
    {
        if (! is_string($value) || preg_match(self::DATE, $value, $parts) !== 1) {
            return false;
        }

        if (! isset($parts['day'])) {
            $month = (int) ($parts['month'] ?? 1);

            return $partial && $month >= 1 && $month <= 12;
        }

        return checkdate((int) ($parts['month'] ?? 0), (int) $parts['day'], (int) $parts['year']);
    }

    /**
     * The start of a text, short enough for a message: data from outside may be long and repeated by references.
     */
    public static function excerpt(string $text, int $limit = 200): string
    {
        if (strlen($text) <= $limit) {
            return $text;
        }

        // Never ends in the middle of a UTF-8 character.
        return preg_replace('~[\xC0-\xFF][\x80-\xBF]*+$~D', '', substr($text, 0, $limit)) . '...';
    }

    /**
     * The end of a path that is too long, which is the part that says where the problem is.
     */
    public static function path(string $path): string
    {
        return strlen($path) <= 500 ? $path : '...' . preg_replace('~^[\x80-\xBF]++~', '', substr($path, -500));
    }

    /**
     * A URL with a scheme; web URLs also need a host.
     */
    public static function isAbsoluteUrl(string $url): bool
    {
        if (preg_match('~^https?:~i', $url) === 1) {
            // The host comes after any user and before any port, and cannot be empty.
            return preg_match('~^https?://(?:[^/?#\s]*@)?(?:\[[0-9a-f:.]+\]|[^/?#\s@:\[\]]+)(?::\d*)?(?:[/?#]\S*)?$~iD', $url) === 1;
        }

        // At least two characters, so that a Windows drive letter is not taken for a scheme.
        return preg_match('~^[a-z][a-z0-9+.-]+:\S+$~iD', $url) === 1;
    }
}
