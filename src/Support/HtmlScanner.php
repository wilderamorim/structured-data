<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Support;

/**
 * Finds the JSON-LD script elements of a page the way the HTML tokenizer of a browser would, in one pass: comments,
 * attribute quoting and the elements whose content is text are followed, and no tree is built.
 *
 * @internal
 */
final class HtmlScanner
{
    private const SPACE = " \t\n\f\r";

    /** The elements whose content is not markup, with scripting enabled. */
    private const TEXT_ELEMENTS = ['iframe', 'noembed', 'noframes', 'noscript', 'script', 'style', 'textarea', 'title', 'xmp'];

    /**
     * @return array{scripts: list<string>, charset: ?string} the contents of the JSON-LD scripts, and the charset
     *                                                        the page declares
     */
    public static function scan(string $html): array
    {
        $scripts = [];
        $charset = null;
        $length = strlen($html);
        $position = 0;

        while ($position < $length && ($start = strpos($html, '<', $position)) !== false) {
            if (preg_match('~\G<(/?)([a-z][^\t\n\f\r />]*+)~i', $html, $tag, 0, $start) !== 1) {
                $position = self::afterOther($html, $start);

                continue;
            }

            [$end, $attributes] = self::attributes($html, $start + strlen($tag[0]));

            // A tag that never ends is not one.
            if ($end === null) {
                break;
            }

            $position = $end;
            $name = strtolower($tag[2]);

            if ($tag[1] !== '') {
                continue;
            }

            if ($name === 'meta') {
                $charset ??= self::charset($attributes);
            } elseif ($name === 'plaintext') {
                break;
            } elseif (in_array($name, self::TEXT_ELEMENTS, true)) {
                $position = self::endOfText($html, $name, $end);

                if ($name === 'script' && self::isJsonLd($attributes['type'] ?? '')) {
                    $scripts[] = substr($html, $end, $position - $end);
                }
            }
        }

        return ['scripts' => $scripts, 'charset' => $charset];
    }

    /**
     * Where to go on after a "<" that does not open a tag: a comment, a declaration or plain text.
     */
    private static function afterOther(string $html, int $start): int
    {
        $length = strlen($html);

        if (substr($html, $start, 4) === '<!--') {
            $inside = $start + 4;

            // "<!-->" and "<!--->" are whole comments.
            if (preg_match('~\G-?>~', $html, $match, 0, $inside) === 1) {
                return $inside + strlen($match[0]);
            }

            return preg_match('~--!?>~', $html, $match, PREG_OFFSET_CAPTURE, $inside) === 1
                ? $match[0][1] + strlen($match[0][0])
                : $length;
        }

        if (! in_array(substr($html, $start + 1, 1), ['!', '?', '/'], true)) {
            return $start + 1;
        }

        $end = strpos($html, '>', $start + 2);

        return $end === false ? $length : $end + 1;
    }

    /**
     * @return array{?int, array<string, string>} the position after the tag, null when it does not end, and the
     *                                            attributes that matter here, the first of each name
     */
    private static function attributes(string $html, int $position): array
    {
        $length = strlen($html);
        $attributes = [];

        while (true) {
            $position += strspn($html, self::SPACE . '/', $position);

            if ($position >= $length) {
                return [null, $attributes];
            }

            if ($html[$position] === '>') {
                return [$position + 1, $attributes];
            }

            // The first character belongs to the name even when it is "=".
            $size = 1 + strcspn($html, self::SPACE . '/>=', $position + 1);
            $name = $size <= 10 ? strtolower(substr($html, $position, $size)) : '';
            $position += $size;
            $position += strspn($html, self::SPACE, $position);
            $from = $position;
            $size = 0;

            if ($position < $length && $html[$position] === '=') {
                $position++;
                $position += strspn($html, self::SPACE, $position);
                $quote = substr($html, $position, 1);

                if ($quote === '"' || $quote === "'") {
                    $from = $position + 1;
                    $close = strpos($html, $quote, $from);

                    if ($close === false) {
                        return [null, $attributes];
                    }

                    $size = $close - $from;
                    $position = $close + 1;
                } else {
                    $from = $position;
                    $size = strcspn($html, self::SPACE . '>', $position);
                    $position += $size;
                }
            }

            if (in_array($name, ['charset', 'content', 'http-equiv', 'type'], true)) {
                $attributes[$name] ??= substr($html, $from, $size);
            }
        }
    }

    /**
     * Where the end tag of a text element starts, or the end of the page when there is none.
     */
    private static function endOfText(string $html, string $name, int $position): int
    {
        if ($name !== 'script') {
            $found = preg_match('~</' . $name . '(?=[\t\n\f\r />])~i', $html, $match, PREG_OFFSET_CAPTURE, $position);

            return $found === 1 ? $match[0][1] : strlen($html);
        }

        // In a script, "<!--" followed by "<script" makes the next "</script>" part of the text.
        $state = 0;

        while (preg_match('~<!--|-->|</?script(?=[\t\n\f\r />])~i', $html, $match, PREG_OFFSET_CAPTURE, $position) === 1) {
            [$token, $offset] = $match[0];
            $position = $offset + strlen($token);

            if ($token === '<!--') {
                $state = max($state, 1);
                // Its dashes may also be those of "-->".
                $position = $offset + 2;
            } elseif ($token === '-->') {
                $state = 0;
            } elseif ($token[1] !== '/') {
                $state = $state === 1 ? 2 : $state;
            } elseif ($state === 2) {
                $state = 1;
            } else {
                return $offset;
            }
        }

        return strlen($html);
    }

    /**
     * @param array<string, string> $attributes of a "meta" element
     */
    private static function charset(array $attributes): ?string
    {
        $attributes = array_map(self::decoded(...), $attributes);
        $charset = $attributes['charset'] ?? null;

        if (
            $charset === null
            && strtolower($attributes['http-equiv'] ?? '') === 'content-type'
            && preg_match('~charset\s*=\s*["\']?([^\s"\';]+)~i', $attributes['content'] ?? '', $match) === 1
        ) {
            $charset = $match[1];
        }

        return $charset === null || trim($charset) === '' ? null : strtolower(trim($charset));
    }

    private static function isJsonLd(string $type): bool
    {
        $type = explode(';', self::decoded($type))[0];

        return strtolower(trim($type)) === 'application/ld+json';
    }

    private static function decoded(string $value): string
    {
        return html_entity_decode($value, ENT_QUOTES | ENT_HTML5);
    }
}
