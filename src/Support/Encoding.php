<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Support;

use UnexpectedValueException;

/**
 * Turns a page that is not UTF-8 into UTF-8. A page that is valid UTF-8 is never touched, whatever it declares.
 *
 * @internal
 */
final class Encoding
{
    /** The bytes of Windows-1252 that are not the code point of the same number. */
    private const WINDOWS_1252 = [
        0x80 => 0x20AC, 0x82 => 0x201A, 0x83 => 0x0192, 0x84 => 0x201E, 0x85 => 0x2026, 0x86 => 0x2020,
        0x87 => 0x2021, 0x88 => 0x02C6, 0x89 => 0x2030, 0x8A => 0x0160, 0x8B => 0x2039, 0x8C => 0x0152,
        0x8E => 0x017D, 0x91 => 0x2018, 0x92 => 0x2019, 0x93 => 0x201C, 0x94 => 0x201D, 0x95 => 0x2022,
        0x96 => 0x2013, 0x97 => 0x2014, 0x98 => 0x02DC, 0x99 => 0x2122, 0x9A => 0x0161, 0x9B => 0x203A,
        0x9C => 0x0153, 0x9E => 0x017E, 0x9F => 0x0178,
    ];

    /** A well formed multibyte UTF-8 character. */
    private const CHARACTER = '[\xC2-\xDF][\x80-\xBF]|\xE0[\xA0-\xBF][\x80-\xBF]|[\xE1-\xEC\xEE\xEF][\x80-\xBF]{2}'
        . '|\xED[\x80-\x9F][\x80-\xBF]|\xF0[\x90-\xBF][\x80-\xBF]{2}|[\xF1-\xF3][\x80-\xBF]{3}|\xF4[\x80-\x8F][\x80-\xBF]{2}';

    /**
     * @return array{string, ?string} the page in UTF-8, and the charset it was converted from, if it was
     *
     * @throws UnexpectedValueException for a charset that cannot be converted here
     */
    public static function toUtf8(string $html): array
    {
        if (str_starts_with($html, "\xFF\xFE") || str_starts_with($html, "\xFE\xFF")) {
            return [self::convert($html, 'utf-16'), 'utf-16'];
        }

        if (preg_match('//u', $html) === 1) {
            return [$html, null];
        }

        $declared = HtmlScanner::scan($html)['charset'];

        // A page that says it is UTF-8 (or UTF-16, which its readable markup rules out) has some stray bytes: the
        // characters that are well formed stay.
        if ($declared === null || preg_match('~^utf-?(?:8|16)~', $declared) === 1) {
            $map = self::map();
            $converted = preg_replace_callback(
                '~(?:' . self::CHARACTER . ')(*SKIP)(*F)|[\x80-\xFF]~',
                static fn(array $byte): string => $map[$byte[0]],
                $html,
            );

            return [$converted ?? throw new UnexpectedValueException('The page could not be converted to UTF-8.'), 'windows-1252'];
        }

        // Browsers read the Latin 1 names as Windows-1252.
        if (in_array($declared, ['cp1252', 'iso-8859-1', 'iso8859-1', 'latin1', 'us-ascii', 'windows-1252'], true)) {
            return [strtr($html, self::map()), 'windows-1252'];
        }

        return [self::convert($html, $declared), $declared];
    }

    private static function convert(string $html, string $charset): string
    {
        // The name comes from the page: nothing but a plain charset name reaches iconv.
        $converted = function_exists('iconv') && preg_match('~^[a-z0-9_-]{1,40}$~D', $charset) === 1
            ? @iconv($charset, 'UTF-8', $html)
            : false;

        if ($converted === false) {
            throw new UnexpectedValueException(sprintf(
                'The page is not UTF-8 and cannot be converted from "%s".',
                substr((string) preg_replace('~[^ -\~]~', '?', $charset), 0, 40),
            ));
        }

        return $converted;
    }

    /**
     * @return array<string, string> each high byte of Windows-1252 and its UTF-8 form
     */
    private static function map(): array
    {
        $map = [];

        for ($byte = 0x80; $byte <= 0xFF; $byte++) {
            $point = self::WINDOWS_1252[$byte] ?? $byte;
            $map[chr($byte)] = $point < 0x800
                ? chr(0xC0 | $point >> 6) . chr(0x80 | $point & 0x3F)
                : chr(0xE0 | $point >> 12) . chr(0x80 | $point >> 6 & 0x3F) . chr(0x80 | $point & 0x3F);
        }

        return $map;
    }
}
