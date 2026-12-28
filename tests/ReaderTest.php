<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Tests;

use ElePHPant\StructuredData\Reader;
use ElePHPant\StructuredData\Schema;
use ElePHPant\StructuredData\Validation\Issue;
use ElePHPant\StructuredData\Validation\Profile;
use ElePHPant\StructuredData\Validation\Profiles;
use ElePHPant\StructuredData\Validation\Report;
use ElePHPant\StructuredData\Validation\Validator;
use LengthException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\RunInSeparateProcess;
use PHPUnit\Framework\TestCase;
use RuntimeException;

final class ReaderTest extends TestCase
{
    private const ORGANIZATION = '{"@context":"https://schema.org","@type":"Organization","name":"Acme"}';

    public function testReadsSeveralBlocksGraphsAndLists(): void
    {
        $html = '<!doctype html><html><head>'
            . self::script('{"@type":"Person","name":"Ana"}')
            . self::script('[{"@type":"Person","name":"Bia"},{"@type":"Person","name":"Caio"}]')
            . '</head><body>' . self::script('{"@graph":[{"@type":"Person","name":"Davi"}]}') . '</body></html>';

        self::assertSame([
            ['@type' => 'Person', 'name' => 'Ana'],
            ['@type' => 'Person', 'name' => 'Bia'],
            ['@type' => 'Person', 'name' => 'Caio'],
            ['@graph' => [['@type' => 'Person', 'name' => 'Davi']]],
        ], Reader::fromHtml($html));
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function markup(): iterable
    {
        $json = self::ORGANIZATION;

        yield 'byte order mark' => ["\u{FEFF}<script type=\"application/ld+json\">$json</script>"];
        yield 'text first' => ["Hello <script type=\"application/ld+json\">$json</script>"];
        yield 'unquoted type' => ["<script type=application/ld+json>$json</script>"];
        yield 'upper case' => ["<SCRIPT TYPE='Application/LD+JSON'>$json</SCRIPT>"];
        yield 'type with parameters' => ["<script type=\" application/ld+json; charset=utf-8 \">$json</script>"];
        yield 'other attributes' => ["<script nonce=\"a>b\" type=\"application/ld+json\" id=x>$json</script>"];
        yield 'byte order mark in the block' => ["<script type=\"application/ld+json\">\u{FEFF}$json</script>"];
        yield 'NUL byte elsewhere' => ["<p>\0</p><script type=\"application/ld+json\">$json</script>"];
        yield 'not UTF-8 elsewhere' => ["<meta charset=\"iso-8859-1\"><p>\xE9</p><script type=\"application/ld+json\">$json</script>"];
    }

    #[DataProvider('markup')]
    public function testFindsTheBlockInAnyMarkup(string $html): void
    {
        self::assertSame('Acme', Reader::fromHtml($html)[0]['name'] ?? null);
    }

    public function testReadsAccentsFromPagesThatAreNotUtf8(): void
    {
        $latin1 = '<meta charset="iso-8859-1">' . self::script("{\"name\":\"Jo\xE3o\"}");
        $stray = "<p>\xE9</p>" . self::script('{"name":"João"}');

        self::assertSame('João', Reader::fromHtml($latin1)[0]['name'] ?? null);
        self::assertSame('João', Reader::fromHtml($stray)[0]['name'] ?? null);
    }

    public function testIgnoresWhatIsNotAJsonLdScript(): void
    {
        $json = self::ORGANIZATION;
        $html = "<script data-type=\"application/ld+json\">$json</script>"
            . "<script type=\"text/javascript\">var type = 'application/ld+json';</script>"
            . '<!-- ' . self::script($json) . ' -->'
            . "<div type=\"application/ld+json\">$json</div>";

        self::assertSame([], Reader::fromHtml($html));
        self::assertSame([], Reader::fromHtml(''));
        self::assertSame([], Reader::fromHtml('   '));
    }

    public function testKeepsMarkupAndAccentsInsideStrings(): void
    {
        $text = '<p>Vaga <b>ótima</b></p> <!--<script> 😀';
        $html = self::script('{"@type":"Thing","description":"' . $text . '"}');

        self::assertSame($text, Reader::fromHtml($html)[0]['description'] ?? null);

        // And what the package renders comes back as it was.
        $node = Schema::thing()->set('description', $text . '</script>');

        self::assertSame($text . '</script>', Reader::fromHtml($node->toScript())[0]['description'] ?? null);
    }

    public function testKeepsHugeIntegersAsText(): void
    {
        $html = self::script('{"@type":"Thing","identifier":123456789012345678901234567890}');

        self::assertSame('123456789012345678901234567890', Reader::fromHtml($html)[0]['identifier'] ?? null);
    }

    public function testSkipsBlocksThatCannotBeRead(): void
    {
        $html = self::script('{broken') . self::script('"text"') . self::script('{}') . self::script('[]')
            . self::script(self::ORGANIZATION);

        self::assertCount(1, Reader::fromHtml($html));
    }

    public function testReportsBrokenBlocksAndValidatesTheOthers(): void
    {
        $report = (new Validator())->validateHtml(
            self::script('{broken') . self::script('{"@type":"Organization","url":"/x"}'),
        );

        self::assertFalse($report->passes());
        self::assertContains('invalid_json script[0]', self::summary($report));
        self::assertContains('invalid_url url', self::summary($report));
        self::assertStringContainsString('Invalid JSON-LD', (string) $report);
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function emptyBlocks(): iterable
    {
        foreach (['{}', '[]', '[{}]', '[1,2]', '{"@graph":[]}', '{"@graph":"x"}', '{"@context":"https://schema.org"}'] as $json) {
            yield $json => [$json];
        }
    }

    #[DataProvider('emptyBlocks')]
    public function testABlockWithoutNodesIsAnError(string $json): void
    {
        $report = (new Validator())->validateHtml(self::script($json));

        self::assertSame(['empty_json_ld script[0]'], self::summary($report));
        self::assertFalse($report->passes());
        self::assertSame(['empty_json_ld '], self::summary((new Validator())->validateJson($json)));
    }

    public function testNoJsonLdIsANotice(): void
    {
        $report = (new Validator())->validateHtml('<p>Nothing here</p>');

        self::assertSame(['no_json_ld '], self::summary($report));
        self::assertTrue($report->passes());
    }

    public function testAProfileIsStillCheckedWithoutData(): void
    {
        self::assertSame(
            ['no_json_ld ', 'unknown_profile '],
            self::summary((new Validator())->validateHtml('<p></p>', 'nope')),
        );
        self::assertContains('profile_mismatch ', self::summary((new Validator())->validateHtml('<p></p>', 'article')));
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function prefixes(): iterable
    {
        yield 'compact' => ['schema:'];
        yield 'http' => ['http://schema.org/'];
        yield 'https' => ['https://schema.org/'];
    }

    #[DataProvider('prefixes')]
    public function testPrefixedTypesFollowTheSameRules(string $prefix): void
    {
        foreach (['Dataset', 'SocialMediaPosting', 'VideoGame', 'Organization'] as $type) {
            self::assertEquals(
                (new Validator())->validate(['@type' => $type, 'name' => 'A']),
                (new Validator())->validate(['@type' => $prefix . $type, 'name' => 'A']),
                $type,
            );
        }
    }

    public function testAnEnumerationAsTypeIsAccepted(): void
    {
        self::assertTrue((new Validator())->validateJson('{"@type":"schema:ActionStatusType","name":"x"}')->passes());
    }

    public function testDeeplyNestedJsonIsReported(): void
    {
        $json = str_repeat('{"a":', 5000) . '1' . str_repeat('}', 5000);
        $report = (new Validator())->validateHtml(str_repeat('<div>', 5000) . self::script($json));

        self::assertSame(['invalid_json script[0]'], self::summary($report));
    }

    public function testReadsALargeBlockWhole(): void
    {
        $text = str_repeat('a', 9_000_000);

        self::assertSame(
            $text,
            Reader::fromHtml(self::script('{"@type":"Thing","description":"' . $text . '"}'))[0]['description'] ?? null,
        );
    }

    public function testRefusesInputOverTheLimit(): void
    {
        $html = str_repeat(' ', Reader::MAX_BYTES + 1);

        self::assertSame(['input_too_large '], self::summary((new Validator())->validateHtml($html)));
        self::assertSame(['input_too_large '], self::summary((new Validator())->validateJson($html)));

        $this->expectException(LengthException::class);

        Reader::fromHtml($html);
    }

    public function testRefusesMoreValuesThanCanBeValidated(): void
    {
        $blocks = str_repeat(self::script('{"@type":"Organization","name":"A"}'), 30_000);
        $report = (new Validator())->validateHtml($blocks);

        self::assertSame(['input_too_large '], self::summary($report));
        self::assertFalse($report->passes());

        // One block that would not even fit in memory is refused before it is decoded.
        $json = '[' . str_repeat('{},', 3_000_000) . '{}]';

        self::assertSame(['input_too_large '], self::summary((new Validator())->validateJson($json)));
    }

    public function testStopsOnReferencesThatMultiplyTheProblems(): void
    {
        $references = implode(',', array_fill(0, 5000, '{"@id":"#many"}'));
        $offers = implode(',', array_fill(0, 5000, '{"@type":"Offer","name":"x"}'));
        $report = (new Validator())->validateJson(
            '{"@graph":[{"@type":"Product","name":"A","offers":[' . $references . ']},'
            . '{"@type":"AggregateOffer","@id":"#many","offers":[' . $offers . ']}]}',
            'merchant-listing',
        );

        self::assertFalse($report->passes());
        self::assertLessThan(20_000, count($report->issues()));
    }

    public function testAReportCutShortNeverPasses(): void
    {
        $validator = new Validator(new Profiles(Profile::fromArray('list', [
            'types' => ['ItemList'],
            'nested' => ['itemListElement' => ['recommended' => ['name']]],
            'source' => 'https://example.com/list',
            'checked' => '2026-12-28',
        ])));
        $items = array_fill(0, 25_000, ['@type' => 'ListItem', 'position' => 1]);
        $report = $validator->validate(['@type' => 'ItemList', 'itemListElement' => $items]);

        self::assertSame(['too_many_issues '], self::summary(new Report($report->errors())));
        self::assertCount(20_000, $report->warnings());
    }

    public function testNeverLoadsWhatThePagePointsTo(): void
    {
        $previous = libxml_use_internal_errors(false);
        $html = '<!DOCTYPE html SYSTEM "http://192.0.2.1/x.dtd"><img src="http://192.0.2.1/x">'
            . self::script(self::ORGANIZATION);

        self::assertCount(1, Reader::fromHtml($html));
        self::assertFalse(libxml_use_internal_errors($previous));
    }

    #[RunInSeparateProcess]
    public function testExplainsThatExtDomIsMissing(): void
    {
        // Shadows the built-in function for the namespace of the reader, in this process only.
        eval('namespace ElePHPant\StructuredData; function extension_loaded(string $name): bool { return false; }');

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('ext-dom');

        Reader::fromHtml('<p></p>');
    }

    private static function script(string $json): string
    {
        return '<script type="application/ld+json">' . $json . '</script>';
    }

    /**
     * @return list<string>
     */
    private static function summary(Report $report): array
    {
        return array_map(static fn(Issue $issue): string => $issue->code . ' ' . $issue->path, $report->issues());
    }
}
