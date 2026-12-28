<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Tests\Validation;

use ElePHPant\StructuredData\Graph;
use ElePHPant\StructuredData\Schema;
use ElePHPant\StructuredData\Testing\StructuredDataAssertions;
use ElePHPant\StructuredData\Validation\Profile;
use ElePHPant\StructuredData\Validation\Profiles;
use ElePHPant\StructuredData\Validation\Validator;
use PHPUnit\Framework\AssertionFailedError;
use PHPUnit\Framework\TestCase;

final class AssertionsTest extends TestCase
{
    use StructuredDataAssertions;

    public function testAcceptsNodesGraphsJsonAndScripts(): void
    {
        $node = Schema::organization()->set('name', 'Acme </script>');

        self::assertValidStructuredData($node);
        self::assertValidStructuredData(Graph::make()->add($node));
        self::assertValidStructuredData($node->toJson());
        self::assertValidStructuredData('<head>' . $node->toScript('n') . $node->toScript() . '</head>');
    }

    public function testSeveralScriptBlocksAreOneDocument(): void
    {
        $organization = Schema::organization()->id('https://example.com/#org')->set('name', 'Acme');
        $article = Schema::article()->set('publisher', ['@id' => 'https://example.com/#org']);
        $html = $organization->toScript() . $article->toScript();

        self::assertValidStructuredData($html, 'article');

        $this->expectException(AssertionFailedError::class);
        $this->expectExceptionMessage('publisher.name');

        self::assertValidStructuredData(
            Schema::organization()->id('https://example.com/#org')->toScript() . $article->toScript(),
            'article',
        );
    }

    protected static function structuredDataValidator(): Validator
    {
        return new Validator(new Profiles(Profile::fromArray('article', [
            'types' => ['Article'],
            'required' => ['publisher.name'],
            'source' => 'https://example.com/article',
            'checked' => '2026-12-28',
        ])));
    }

    public function testFailsWithTheErrorsFound(): void
    {
        $this->expectException(AssertionFailedError::class);
        $this->expectExceptionMessage('url');

        self::assertValidStructuredData(Schema::organization()->set('url', '/x')->toScript());
    }

    public function testFailsOnAStringWithoutJsonLd(): void
    {
        foreach (['<p>nothing</p>', '{broken', '"text"'] as $subject) {
            try {
                self::assertValidStructuredData($subject);
            } catch (AssertionFailedError $error) {
                self::assertStringContainsString('JSON-LD', $error->getMessage());

                continue;
            }

            self::fail('Accepted: ' . $subject);
        }
    }

    public function testReadsHtmlThatDoesNotStartWithATag(): void
    {
        $script = '<script type=application/ld+json>{"@type":"Organization","url":"/x"}</script>';

        foreach (["\u{FEFF}" . $script, 'Text ' . $script] as $subject) {
            try {
                self::assertValidStructuredData($subject);
            } catch (AssertionFailedError $error) {
                self::assertStringContainsString('is not an absolute URL', $error->getMessage());

                continue;
            }

            self::fail('Accepted: ' . $subject);
        }

        self::assertValidStructuredData("\u{FEFF}" . '{"@type":"Organization","name":"Acme"}');
    }

    public function testFailsOnEmptyBlocksAndOtherScripts(): void
    {
        $subjects = [
            '{}',
            '[]',
            '<script type="application/ld+json">{}</script>',
            '<script type="application/ld+json">[]</script>',
            '<script data-type="application/ld+json">{"@type":"Organization"}</script>',
        ];

        foreach ($subjects as $subject) {
            try {
                self::assertValidStructuredData($subject);
            } catch (AssertionFailedError $error) {
                self::assertStringContainsString('JSON-LD', $error->getMessage());

                continue;
            }

            self::fail('Accepted: ' . $subject);
        }
    }
}
