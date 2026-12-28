<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Tests\Meta;

use ElePHPant\StructuredData\StructuredData;
use ElePHPant\StructuredData\Validation\ValidationException;

final class ValidationTest extends MetaTestCase
{
    public function testACompletePageHasNoIssues(): void
    {
        $meta = StructuredData::article()->headline('H')->description('D')->url('https://example.com/a')->meta()
            ->image('https://example.com/a.jpg', alt: 'A')
            ->alternate('en', 'https://example.com/a');

        self::assertSame([], $meta->validate()->issues());
        self::assertSame($meta, $meta->assertValid());
    }

    public function testATagWithANumberAsItsNameCanBeChecked(): void
    {
        $meta = StructuredData::meta()->name('0', 'x')->property('12', 'y');

        self::assertTrue($meta->validate()->passes());
    }

    public function testMissingValuesAreWarnings(): void
    {
        $report = StructuredData::meta()->validate();

        self::assertTrue($report->passes());
        self::assertSame(
            ['missing title', 'missing description', 'missing og:url', 'missing og:type', 'missing og:image'],
            array_map(static fn($issue): string => str_replace('_recommended', '', $issue->code) . ' ' . $issue->path, $report->warnings()),
        );
    }

    public function testAnImageWithoutAlternativeTextIsAWarning(): void
    {
        $meta = StructuredData::meta()->image('https://example.com/a.jpg');

        self::assertContains('missing_image_alt og:image', self::summary($meta->validate()->warnings()));
    }

    public function testAddressesHaveToBeAbsoluteHttp(): void
    {
        $meta = StructuredData::meta()
            ->url('/contact')
            ->image('javascript:alert(1)')
            ->video('//example.com/v.mp4')
            ->alternate('en', 'ftp://example.com/')
            ->author('A', 'ana');

        self::assertSame([
            'invalid_url canonical',
            'invalid_url alternate',
            'invalid_url og:url',
            'invalid_url og:image',
            'invalid_url og:video',
            'invalid_url article:author',
            'invalid_url twitter:image',
        ], self::summary($meta->validate()->errors()));

        $this->expectException(ValidationException::class);
        $meta->assertValid();
    }

    public function testAnAddressNeedsAHost(): void
    {
        foreach (['https://:443', 'http://:80/a', 'https://user@/a', 'https://@'] as $url) {
            self::assertContains('invalid_url og:url', self::summary(StructuredData::meta()->url($url)->validate()->issues()), $url);
        }

        foreach (['https://example.com:443', 'http://[::1]:8080/a', 'https://user:pw@example.com', 'https://exemplo.com.br?a=@b'] as $url) {
            self::assertNotContains('invalid_url og:url', self::summary(StructuredData::meta()->url($url)->validate()->issues()), $url);
        }
    }

    public function testHreflangProblems(): void
    {
        $meta = StructuredData::meta()
            ->url('https://example.com/a')
            ->alternate('en-UK', 'https://example.com/uk')
            ->alternate('es-419', 'https://example.com/es')
            ->alternate('br_', 'https://example.com/br')
            ->alternate('de', 'https://example.com/de')
            ->alternate('de', 'https://example.com/de2');
        $report = $meta->validate();

        self::assertSame([
            'invalid_hreflang alternate',
            'invalid_hreflang alternate',
            'invalid_hreflang alternate',
            'duplicate_hreflang alternate',
        ], self::summary($report->errors()));
        self::assertContains('missing_self_hreflang alternate', self::summary($report->warnings()));
    }

    public function testArticleValuesWithoutTheArticleTypeAreAWarning(): void
    {
        $report = StructuredData::meta()->publishedTime('2026-12-01')->validate();

        self::assertContains('type_mismatch article:published_time', self::summary($report->warnings()));
    }
}
