<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData;

use ElePHPant\StructuredData\Support\Encoding;
use ElePHPant\StructuredData\Support\HtmlScanner;
use JsonException;
use LengthException;
use UnexpectedValueException;

/**
 * Reads the JSON-LD of a page, from this package or from anywhere else. The HTML is treated as untrusted: nothing it
 * points to is fetched or run, and it is read in one pass.
 *
 * A page that is not UTF-8 is converted from the charset it declares, or else from Windows-1252. Charsets other than
 * those two need ext-iconv.
 *
 * Use Validator::validateHtml() to also be told about the blocks that cannot be read.
 */
final class Reader
{
    /** The longest input that is read, in bytes. */
    public const MAX_BYTES = 10_000_000;

    /** Past this many separators and brackets, decoding alone could use up the memory. */
    private const MAX_SEPARATORS = 200_000;

    /**
     * The documents of the JSON-LD script elements, in page order: nodes and "@graph" documents. A block holding a
     * list adds each of its items. Blocks that are not JSON, or hold nothing, are left out.
     *
     * @return list<array<array-key, mixed>>
     *
     * @throws LengthException for input over MAX_BYTES, or blocks that together have too many values
     * @throws UnexpectedValueException for a page whose charset cannot be converted
     */
    public static function fromHtml(string $html): array
    {
        $documents = [];
        $separators = 0;

        foreach (self::read($html)[0] as $json) {
            $separators += self::separators($json);

            if ($separators > self::MAX_SEPARATORS) {
                throw new LengthException('The JSON-LD of the page has too many values.');
            }

            try {
                array_push($documents, ...self::decode($json));
            } catch (JsonException) {
                continue;
            }
        }

        return $documents;
    }

    /**
     * The contents of the JSON-LD script elements, in UTF-8, and the charset the page was converted from, if it was.
     *
     * @internal
     *
     * @return array{list<string>, ?string}
     *
     * @throws LengthException for input over MAX_BYTES
     * @throws UnexpectedValueException for a page whose charset cannot be converted
     */
    public static function read(string $html): array
    {
        self::assertLength($html);

        [$html, $charset] = Encoding::toUtf8($html);

        return [HtmlScanner::scan($html)['scripts'], $charset];
    }

    /**
     * The documents of one JSON-LD text.
     *
     * @internal
     *
     * @return list<array<array-key, mixed>>
     *
     * @throws JsonException for text that is not a JSON object or array, or is nested too deeply
     * @throws LengthException for input over MAX_BYTES or with too many values to decode
     */
    public static function decode(string $json): array
    {
        self::assertLength($json);

        if (self::separators($json) > self::MAX_SEPARATORS) {
            throw new LengthException('The JSON-LD has too many values.');
        }

        $data = json_decode(self::withoutBom($json), true, flags: JSON_THROW_ON_ERROR | JSON_BIGINT_AS_STRING);

        if (! is_array($data)) {
            throw new JsonException('Expected an object or an array');
        }

        $documents = [];

        foreach (array_is_list($data) ? $data : [$data] as $document) {
            if (is_array($document) && $document !== []) {
                $documents[] = $document;
            }
        }

        return $documents;
    }

    private static function assertLength(string $input): void
    {
        if (strlen($input) > self::MAX_BYTES) {
            throw new LengthException(sprintf('The input is longer than %d bytes.', self::MAX_BYTES));
        }
    }

    /**
     * How many values a JSON text may hold, without decoding it.
     */
    private static function separators(string $json): int
    {
        return substr_count($json, ',') + substr_count($json, '{') + substr_count($json, '[');
    }

    private static function withoutBom(string $text): string
    {
        return str_starts_with($text, "\u{FEFF}") ? substr($text, 3) : $text;
    }
}
