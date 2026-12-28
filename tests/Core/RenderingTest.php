<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Tests\Core;

use ElePHPant\StructuredData\Tests\Core\Fixtures\Person;
use PHPUnit\Framework\TestCase;

final class RenderingTest extends TestCase
{
    public function testJsonStartsWithContextEmittedOnce(): void
    {
        $person = Person::make()->set('knows', Person::make()->set('name', 'João'))->set('url', 'https://example.com/a');

        self::assertSame(
            '{"@context":"https://schema.org","@type":"Person","knows":{"@type":"Person","name":"João"},"url":"https://example.com/a"}',
            $person->toJson(),
        );
    }

    public function testScriptTagAndStringCast(): void
    {
        $person = Person::make()->set('name', 'Ana');
        $expected = '<script type="application/ld+json">' . $person->toJson() . '</script>';

        self::assertSame($expected, $person->toScript());
        self::assertSame($expected, (string) $person);
    }

    public function testNonceIsEscaped(): void
    {
        $script = Person::make()->toScript('a"><script>\'&');

        self::assertStringStartsWith(
            '<script type="application/ld+json" nonce="a&quot;&gt;&lt;script&gt;&apos;&amp;">{',
            $script,
        );
    }

    public function testEmptyNonceIsOmitted(): void
    {
        self::assertStringStartsWith('<script type="application/ld+json">', Person::make()->toScript(''));
    }

    public function testMarkupInValuesNeverAppearsRaw(): void
    {
        $value = '</script><!--<script>\'"&';
        $person = Person::make()->id($value)->addType($value)->set($value, $value);
        $script = $person->toScript();

        self::assertSame(1, substr_count($script, '</script>'));
        self::assertSame(1, substr_count($script, '<script'));
        self::assertStringNotContainsString('<!--', $script);
        self::assertStringNotContainsString('<', $person->toJson());

        $decoded = json_decode($person->toJson(), true, flags: JSON_THROW_ON_ERROR);
        self::assertIsArray($decoded);
        self::assertSame($value, $decoded[$value]);
    }

    public function testInvalidUtf8IsSubstituted(): void
    {
        $person = Person::make()->set('name', "a\xB1b");

        self::assertStringContainsString("a\u{FFFD}b", $person->toJson());
        self::assertStringContainsString("a\u{FFFD}b", $person->toScript("n\xB1"));
        self::assertStringContainsString("nonce=\"n\u{FFFD}\"", $person->toScript("n\xB1"));
    }
}
