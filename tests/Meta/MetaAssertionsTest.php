<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Tests\Meta;

use ElePHPant\StructuredData\StructuredData;
use ElePHPant\StructuredData\Testing\StructuredDataAssertions;
use PHPUnit\Framework\AssertionFailedError;

final class MetaAssertionsTest extends MetaTestCase
{
    use StructuredDataAssertions;

    public function testAssertions(): void
    {
        $post = StructuredData::article()->headline('H "x" é')->url('https://example.com/a');
        $html = '<!DOCTYPE html><html><head><meta charset="utf-8">' . $post->meta() . '</head><body></body></html>';

        foreach ([$post, $post->meta(), $html] as $subject) {
            self::assertMetaTag($subject, 'title', 'H "x" é');
            self::assertMetaTag($subject, 'og:type', 'article');
            self::assertMetaTag($subject, 'canonical', 'https://example.com/a');
            self::assertMetaTag($subject, 'og:url');
            self::assertNoMetaTag($subject, 'robots');
        }

        self::assertValidMeta($post);
    }

    /** "rel" is a list of words separated by spaces. */
    public function testALinkIsFoundByEachWordOfItsRel(): void
    {
        $meta = StructuredData::meta()->link('shortcut icon', '/favicon.ico');

        foreach ([$meta, '<html><head>' . $meta . '</head></html>'] as $subject) {
            self::assertMetaTag($subject, 'icon', '/favicon.ico');
            self::assertMetaTag($subject, 'shortcut icon', '/favicon.ico');
            self::assertNoMetaTag($subject, 'short');
        }
    }

    public function testAFailingAssertion(): void
    {
        $this->expectException(AssertionFailedError::class);

        self::assertMetaTag(StructuredData::meta()->title('A'), 'title', 'B');
    }

    public function testAnInvalidMetaFailsTheAssertion(): void
    {
        $this->expectException(AssertionFailedError::class);

        self::assertValidMeta(StructuredData::meta()->url('/relative'));
    }
}
