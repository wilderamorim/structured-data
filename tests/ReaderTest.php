<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Tests;

use ElePHPant\StructuredData\Graph;
use ElePHPant\StructuredData\Reader;
use ElePHPant\StructuredData\Schema;
use ElePHPant\StructuredData\StructuredData;
use ElePHPant\StructuredData\Validation\Issue;
use ElePHPant\StructuredData\Validation\Profile;
use ElePHPant\StructuredData\Validation\Profiles;
use ElePHPant\StructuredData\Validation\Report;
use ElePHPant\StructuredData\Validation\Validator;
use LengthException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\RunInSeparateProcess;
use PHPUnit\Framework\TestCase;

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

    /**
     * @return iterable<string, array{string}>
     */
    public static function encodings(): iterable
    {
        $block = static fn(string $name): string => self::script('{"@type":"Thing","name":"' . $name . '"}');

        yield 'UTF-8 declared as latin 1' => ['<meta charset="iso-8859-1">' . $block('João €')];
        yield 'UTF-8 declared as windows-1252' => ['<meta http-equiv=Content-Type content="text/html; charset=windows-1252">' . $block('João €')];
        yield 'latin 1' => ['<meta charset="iso-8859-1">' . $block("Jo\xE3o \x80")];
        yield 'undeclared' => [$block("Jo\xE3o \x80")];
        yield 'declared UTF-8 with a stray byte' => ["<meta charset=utf-8><p>\xE9 é</p>" . $block("João \x80")];
        yield 'another charset' => ['<meta charset="iso-8859-15">' . $block("Jo\xE3o \xA4")];
    }

    #[DataProvider('encodings')]
    public function testKeepsAccentsInAnyEncoding(string $html): void
    {
        self::assertSame('João €', Reader::fromHtml($html)[0]['name'] ?? null);

        $report = (new Validator())->validateHtml($html);

        self::assertSame(
            preg_match('//u', $html) === 1 ? [] : ['converted_encoding '],
            array_values(array_filter(self::summary($report), static fn(string $line): bool => str_contains($line, 'encoding'))),
        );
        self::assertStringNotContainsString("\u{FFFD}", (string) $report);
    }

    public function testRefusesACharsetItCannotConvert(): void
    {
        $html = "<meta charset=klingon>\xE9" . self::script(self::ORGANIZATION);

        self::assertSame(['unsupported_encoding '], self::summary((new Validator())->validateHtml($html)));
    }

    /**
     * @return iterable<string, array{string, int}>
     */
    public static function tokens(): iterable
    {
        $block = self::script(self::ORGANIZATION);

        yield 'comment' => ['<!--' . $block . '-->', 0];
        yield 'comment closed with a bang' => ['<!-- --!>' . $block, 1];
        yield 'empty comment' => ['<!-->' . $block . '<!--->' . $block, 2];
        yield 'comment left open' => ['<!-- ' . $block, 0];
        yield 'bogus comment' => ['<!DOCTYPE x><?php x ?>< !x></ x>' . $block, 1];
        yield 'textarea' => ['<textarea>' . $block . '</textarea>' . $block, 1];
        yield 'title' => ['<title>' . $block . '</TITLE >' . $block, 1];
        yield 'style' => ['<style>a::after{content:"<!--"}</style>' . $block, 1];
        yield 'script' => ['<script>var a = "<!--", b = "-->";</script>' . $block, 1];
        yield 'script writing a script' => ['<script><!--document.write("<script></script>")--></script>' . $block, 1];
        yield 'quoted greater than' => ['<a title="<script type=application/ld+json>">x</a>' . $block, 1];
        yield 'quote in an end tag' => ['<p></p title=">' . $block . '">' . $block, 1];
        yield 'less than in text' => ['1 < 2 <3' . $block, 1];
        yield 'entity in the type' => ['<script type="application/ld&#43;json">{"a":1}</script>', 1];
        yield 'the first type wins' => ['<script type=text/plain type=application/ld+json>{"a":1}</script>', 0];
        yield 'slash between attributes' => ['<script/type="application/ld+json">{"a":1}</script>', 1];
        yield 'tag left open' => ['<script type="application/ld+json"', 0];
        yield 'block left open' => ['<script type="application/ld+json">{"a":1}', 1];
        yield 'similar end tag' => ['<script type="application/ld+json">{"a":"</scripts>"}</script>', 1];
    }

    #[DataProvider('tokens')]
    public function testReadsTheMarkupAsABrowserDoes(string $html, int $blocks): void
    {
        self::assertCount($blocks, Reader::fromHtml($html));
    }

    /**
     * Built in the test, so that the other tests do not carry them in memory.
     *
     * @return iterable<string, array{string, int, string}> a piece of markup, how often it is repeated, what goes first
     */
    public static function slow(): iterable
    {
        yield 'attributes' => [' a', 2_000_000, '<p'];
        yield 'distinct attributes' => [' data-x=1', 600_000, '<p'];
        yield 'open comments' => ['<!--', 1_000_000, ''];
        yield 'open metas' => ['<meta ', 1_000_000, "\xE9"];
        yield 'open quotes' => ['<a b="', 1_000_000, ''];
        yield 'open scripts' => ['<script><!--<script>', 200_000, ''];
        yield 'deep' => ['<div>', 1_000_000, ''];
    }

    #[DataProvider('slow')]
    public function testTakesLinearTime(string $piece, int $times, string $before): void
    {
        $html = $before . str_repeat($piece, $times);
        $start = hrtime(true);

        Reader::fromHtml($html);

        self::assertLessThan(3.0, (hrtime(true) - $start) / 1e9);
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
        $text = '<p>Vaga <b>ótima</b></p> <!-- x --> 😀';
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

    #[RunInSeparateProcess]
    public function testLeavingWarningsOutNeverFailsTheReport(): void
    {
        $items = array_fill(0, 25_000, ['@type' => 'ListItem', 'position' => 1]);
        $report = self::listValidator()->validate(['@type' => 'ItemList', 'itemListElement' => $items]);

        self::assertTrue($report->passes());
        self::assertCount(20_000, $report->warnings());
        self::assertSame(['warnings_omitted '], self::summary(new Report($report->notices())));
    }

    #[RunInSeparateProcess]
    public function testErrorsAreStillFoundAfterTheWarningsRanOut(): void
    {
        $items = array_fill(0, 25_000, ['@type' => 'ListItem', 'position' => 1]);
        $items[] = ['@type' => 'ListItem'];
        $report = self::listValidator()->validate(['@type' => 'ItemList', 'itemListElement' => $items]);

        self::assertSame(['missing_required itemListElement[25000].position'], self::summary(new Report($report->errors())));
    }

    #[RunInSeparateProcess]
    public function testStopsAfterTooManyErrors(): void
    {
        $items = array_fill(0, 25_000, ['@type' => 'ListItem']);
        $errors = self::listValidator()->validate(['@type' => 'ItemList', 'itemListElement' => $items])->errors();

        self::assertCount(20_001, $errors);
        self::assertSame('too_many_issues', $errors[20_000]->code);
    }

    #[RunInSeparateProcess]
    public function testTheChecksOfEveryNodeHaveTheSameLimits(): void
    {
        $node = ['@type' => 'Thing'];

        for ($i = 0; $i < 25_000; $i++) {
            $node['unknown' . $i] = 1;
        }

        $report = (new Validator())->validate($node);

        self::assertTrue($report->passes());
        self::assertCount(20_000, $report->warnings());
        self::assertContains('warnings_omitted ', self::summary($report));

        $errors = (new Validator())->validate(['@type' => 'Thing', 'url' => array_fill(0, 25_000, '/x')])->errors();

        self::assertCount(20_001, $errors);
    }

    public function testAThousandOrdinaryProductsPass(): void
    {
        $graph = Graph::make();

        for ($i = 0; $i < 1000; $i++) {
            $graph->add(StructuredData::product()
                ->name('Product ' . $i)
                ->image('https://example.com/' . $i . '.jpg')
                ->offer(10, 'BRL')
                ->node()->id('https://example.com/' . $i));
        }

        $report = $graph->validate();

        self::assertSame([], $report->errors());
    }

    public function testMessagesAndPathsDoNotCarryWholeValues(): void
    {
        $long = str_repeat('é', 50_000);
        $references = array_fill(0, 2000, ['@id' => '#x']);
        $report = (new Validator())->validate(['@graph' => [
            ['@type' => 'Product', 'name' => 'a', 'offers' => $references],
            ['@type' => 'Offer', '@id' => '#x', 'price' => $long, 'priceCurrency' => $long, 'url' => $long,
                'priceValidUntil' => $long, 'availability' => $long],
            ['@type' => $long, $long => ['url' => '/' . $long]],
        ]], 'merchant-listing');

        self::assertFalse($report->passes());

        foreach ($report->issues() as $issue) {
            self::assertLessThan(700, strlen($issue->message), $issue->code);
            self::assertLessThan(700, strlen($issue->path), $issue->code);
            self::assertSame(1, preg_match('//u', $issue->message . $issue->path), $issue->code);
        }
    }

    public function testPrefixedPropertiesAreToldApart(): void
    {
        $report = (new Validator())->validateJson('{"@type":"Thing","schema:name":"a","https://schema.org/url":"b"}');

        self::assertSame(['prefixed_property '], self::summary(new Report($report->notices())));
    }

    public function testManyUnreadableBlocksAreNotAllReported(): void
    {
        $report = (new Validator())->validateHtml(str_repeat(self::script('x'), 100_000));

        self::assertCount(101, $report->issues());
        self::assertSame('too_many_issues', $report->issues()[100]->code);
    }

    public function testManyTypesOnOneNodeAreNotAllRead(): void
    {
        $node = ['@type' => array_map(static fn(int $i): string => 'T' . $i, range(1, 20_000))];

        for ($i = 0; $i < 5000; $i++) {
            $node['property' . $i] = 1;
        }

        $start = hrtime(true);

        self::assertTrue((new Validator())->validate($node)->passes());
        self::assertLessThan(3.0, (hrtime(true) - $start) / 1e9);
    }

    public function testRefusesMoreValuesThanCanBeHeldAcrossBlocks(): void
    {
        $block = self::script('{"a":[' . str_repeat('1,', 1000) . '1]}');

        $this->expectException(LengthException::class);

        Reader::fromHtml(str_repeat($block, 300));
    }

    private static function listValidator(): Validator
    {
        return new Validator(new Profiles(Profile::fromArray('list', [
            'types' => ['ItemList'],
            'nested' => ['itemListElement' => ['required' => ['position'], 'recommended' => ['name']]],
            'source' => 'https://example.com/list',
            'checked' => '2026-12-28',
        ])));
    }

    public function testDoesNotReadScriptsInsideNoscript(): void
    {
        self::assertSame([], Reader::fromHtml('<noscript>' . self::script('{"a":1}') . '</noscript>'));
    }

    public function testDecodesCharacterReferencesInTheDeclaredCharset(): void
    {
        $html = '<meta charset="windows&#45;1252">' . self::script("{\"a\":\"\xE9\"}");

        self::assertSame([['a' => 'é']], Reader::fromHtml($html));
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
