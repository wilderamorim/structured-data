<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData;

use DOMDocument;
use JsonException;
use LengthException;
use RuntimeException;

/**
 * Reads the JSON-LD of a page, from this package or from anywhere else. The HTML is treated as untrusted: nothing it
 * points to is fetched or run. Reading HTML needs ext-dom and ext-libxml.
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
     * @throws LengthException for input over MAX_BYTES, or a block with too many values to decode
     * @throws RuntimeException when ext-dom or ext-libxml is missing
     */
    public static function fromHtml(string $html): array
    {
        $documents = [];

        foreach (self::scripts($html) as $json) {
            try {
                array_push($documents, ...self::decode($json));
            } catch (JsonException) {
                continue;
            }
        }

        return $documents;
    }

    /**
     * The contents of the JSON-LD script elements, as they are in the page.
     *
     * @internal
     *
     * @return list<string>
     *
     * @throws LengthException for input over MAX_BYTES
     * @throws RuntimeException when ext-dom or ext-libxml is missing
     */
    public static function scripts(string $html): array
    {
        if (! extension_loaded('dom') || ! extension_loaded('libxml')) {
            throw new RuntimeException('Reading JSON-LD from HTML needs the PHP extensions ext-dom and ext-libxml.');
        }

        self::assertLength($html);

        // NUL would end the input for libxml.
        $html = str_replace("\0", "\u{FFFD}", self::withoutBom($html));

        if (trim($html) === '') {
            return [];
        }

        $previous = libxml_use_internal_errors(true);

        try {
            $page = new DOMDocument();
            // 1 is HTML_PARSE_RECOVER: without it, any closing tag inside a string ends the script element. Without
            // PARSEHUGE, what is nested too deeply is silently lost; MAX_BYTES is what bounds the input.
            $page->loadHTML(self::asUtf8($html), 1 | LIBXML_NONET | LIBXML_PARSEHUGE);
            $scripts = [];

            foreach ($page->getElementsByTagName('script') as $script) {
                $type = explode(';', $script->getAttribute('type'))[0];

                if (strtolower(trim($type)) === 'application/ld+json') {
                    $scripts[] = $script->textContent;
                }
            }

            return $scripts;
        } finally {
            if (! $previous) {
                libxml_clear_errors();
            }

            libxml_use_internal_errors($previous);
        }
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

        if (substr_count($json, ',') + substr_count($json, '{') + substr_count($json, '[') > self::MAX_SEPARATORS) {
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

    private static function withoutBom(string $text): string
    {
        return str_starts_with($text, "\u{FEFF}") ? substr($text, 3) : $text;
    }

    /**
     * libxml takes HTML for ISO-8859-1 unless told otherwise. A page that is not UTF-8 and names its charset is left
     * to libxml; in any other, the bytes that are not UTF-8 are replaced, as browsers do.
     */
    private static function asUtf8(string $html): string
    {
        if (preg_match('//u', $html) !== 1) {
            if (preg_match('~<meta\b[^>]*charset\s*=\s*["\']?\s*(?!utf-?8)[a-z]~i', $html) === 1) {
                return $html;
            }

            $html = htmlspecialchars_decode(
                htmlspecialchars($html, ENT_NOQUOTES | ENT_SUBSTITUTE, 'UTF-8'),
                ENT_NOQUOTES,
            );
        }

        return '<?xml encoding="UTF-8">' . $html;
    }
}
