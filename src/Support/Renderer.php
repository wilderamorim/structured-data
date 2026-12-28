<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Support;

/**
 * Encodes normalized data as JSON-LD.
 *
 * @internal
 */
final class Renderer
{
    private const CONTEXT = 'https://schema.org';

    /** Safe inside a script element, so plain JSON output uses them too. */
    private const FLAGS = JSON_HEX_TAG
        | JSON_HEX_AMP
        | JSON_HEX_APOS
        | JSON_HEX_QUOT
        | JSON_UNESCAPED_UNICODE
        | JSON_UNESCAPED_SLASHES
        | JSON_INVALID_UTF8_SUBSTITUTE
        | JSON_THROW_ON_ERROR;

    /**
     * @param array<string, mixed> $data
     */
    public static function json(array $data): string
    {
        return json_encode(['@context' => self::CONTEXT] + $data, self::FLAGS);
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function script(array $data, ?string $nonce = null): string
    {
        $attribute = $nonce === null || $nonce === ''
            ? ''
            : sprintf(' nonce="%s"', htmlspecialchars($nonce, ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5));

        return sprintf('<script type="application/ld+json"%s>%s</script>', $attribute, self::json($data));
    }
}
