<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Tests\Validation;

use ElePHPant\StructuredData\Validation\Format;
use ElePHPant\StructuredData\Validation\Issue;
use ElePHPant\StructuredData\Validation\Profile;
use ElePHPant\StructuredData\Validation\Validator;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Requirements of the Google pages, checked against the bundled profiles: each case has the errors it must give.
 */
final class GoogleRulesTest extends TestCase
{
    private const URL = 'https://example.com/';

    /**
     * @param array<array-key, mixed> $data
     * @param list<string> $errors "code path" of each
     */
    #[DataProvider('cases')]
    public function testErrors(array $data, array $errors, ?string $profile = null): void
    {
        $found = array_map(
            static fn(Issue $issue): string => $issue->code . ' ' . $issue->path,
            (new Validator())->validate($data, $profile)->errors(),
        );
        sort($found);
        sort($errors);

        self::assertSame($errors, $found);
    }

    /**
     * @return iterable<string, array{0: array<array-key, mixed>, 1: list<string>, 2?: string}>
     */
    public static function cases(): iterable
    {
        // An AggregateOffer referenced before it is described.
        $reference = ['@type' => 'Product', 'name' => 'x', 'offers' => ['@type' => 'Offer', '@id' => '#o']];
        $offer = ['@type' => 'AggregateOffer', '@id' => '#o', 'lowPrice' => 1, 'priceCurrency' => 'USD'];
        yield 'a typed reference does not replace the type of the node' => [[$reference, $offer], [], 'product-snippet'];

        $item = static fn(int $position, array $item): array => ['@type' => 'ListItem', 'position' => $position, 'item' => $item];
        $list = static fn(array ...$items): array => ['@type' => 'ItemList', 'itemListElement' => $items];
        $person = static fn(string $page): array => ['@type' => 'Person', 'name' => 'a', 'image' => self::URL . 'a.png', 'url' => self::URL . $page];
        yield 'beta carousel of an unsupported type' => [
            $list($item(1, $person('a')), $item(2, $person('b')), $item(3, $person('c'))),
            ['invalid_format itemListElement[0].item.@type', 'invalid_format itemListElement[1].item.@type', 'invalid_format itemListElement[2].item.@type'],
            'carousel-beta',
        ];
        yield 'carousel of an unsupported type' => [
            $list($item(1, $person('a')), $item(2, $person('b'))),
            ['invalid_format itemListElement[0].item.@type', 'invalid_format itemListElement[1].item.@type'],
            'carousel',
        ];
        $movie = ['@type' => 'Movie', 'name' => 'm', 'url' => self::URL . '#m', 'image' => self::URL . 'm.png'];
        $recipe = ['@type' => 'Recipe', 'name' => 'r', 'url' => self::URL . '#r', 'image' => self::URL . 'r.png'];
        yield 'carousel mixing types' => [
            $list($item(1, $movie), $item(2, $recipe)),
            ['mixed_types itemListElement[0].item.@type', 'mixed_types itemListElement[1].item.@type'],
            'carousel',
        ];
        $course = static fn(int $n): array => ['@type' => 'Course', 'name' => 'c', 'description' => 'd', 'url' => self::URL . "#c$n"];
        yield 'carousel of two courses' => [$list($item(1, $course(1)), $item(2, $course(2))), ['min_items itemListElement'], 'carousel'];
        yield 'carousel of three courses' => [$list($item(1, $course(1)), $item(2, $course(2)), $item(3, $course(3))), [], 'carousel'];

        $entry = static fn(int|float $position, string $page): array => ['position' => $position, 'url' => self::URL . $page];

        foreach ([0, -1, 1.5] as $position) {
            yield "position $position" => [$list($entry($position, 'a'), $entry(2, 'b')), ['invalid_value itemListElement[0].position'], 'carousel'];
        }

        yield 'repeated address in a carousel' => [$list($entry(1, 'a'), $entry(2, 'a')), ['duplicate_value itemListElement[1].url'], 'carousel'];
        yield 'repeated address in a course list' => [
            $list($entry(1, 'a'), $entry(2, 'b'), $entry(3, 'a')),
            ['duplicate_value itemListElement[2].url'],
            'course-list',
        ];

        $employer = ['@type' => 'EmployerAggregateRating', 'ratingValue' => 4, 'ratingCount' => 10];
        yield 'employer rating of a product' => [
            $employer + ['itemReviewed' => ['@type' => 'Product', 'name' => 'p']],
            ['invalid_format itemReviewed.@type'],
        ];
        yield 'employer rating of a corporation' => [$employer + ['itemReviewed' => ['@type' => 'Corporation', 'name' => 'p']], []];

        yield 'dataset with a second type' => [['@type' => ['Dataset', 'CreativeWork'], 'name' => 'Example'], ['missing_required description']];
        yield 'description of 5001 characters' => [
            ['@type' => 'Dataset', 'name' => 'n', 'description' => str_repeat('a', 5000) . "\n"],
            ['invalid_format description'],
        ];

        $quiz = static fn(array $answer): array => ['@type' => 'Quiz', 'hasPart' => [
            ['@type' => 'Question', 'text' => 't', 'eduQuestionType' => 'Flashcard', 'acceptedAnswer' => $answer],
        ]];
        yield 'flashcard answered by a comment' => [$quiz(['@type' => 'Comment', 'text' => 'x']), ['invalid_format hasPart[0].acceptedAnswer.@type']];
        yield 'flashcard with two answers' => [
            $quiz([['@type' => 'Answer', 'text' => 'x'], ['@type' => 'Answer', 'text' => 'y']]),
            ['max_items hasPart[0].acceptedAnswer'],
        ];

        $rating = ['author' => ['name' => 'a'], 'reviewRating' => ['ratingValue' => 4]];
        yield 'review of a person' => [
            ['@type' => 'Review', 'itemReviewed' => ['@type' => 'Person', 'name' => 'p']] + $rating,
            ['invalid_format itemReviewed.@type'],
        ];
        yield 'review of a video game' => [['@type' => 'Review', 'itemReviewed' => ['@type' => 'VideoGame', 'name' => 'g']] + $rating, []];
        yield 'aggregate rating of a person' => [
            ['@type' => 'AggregateRating', 'itemReviewed' => ['@type' => 'Person', 'name' => 'p'], 'ratingValue' => 4, 'ratingCount' => 2],
            ['invalid_format itemReviewed.@type'],
        ];

        yield 'profile page about a book' => [
            ['@type' => 'ProfilePage', 'mainEntity' => ['@type' => 'Book', 'name' => 'x']],
            ['invalid_format mainEntity.@type'],
        ];

        $question = ['@type' => 'Question', 'name' => 'q'];
        yield 'negative answer count' => [['@type' => 'QAPage', 'mainEntity' => $question + ['answerCount' => -1]], ['invalid_value mainEntity.answerCount']];
        yield 'fractional answer count' => [
            ['@type' => 'QAPage', 'mainEntity' => $question + ['answerCount' => 0.5, 'suggestedAnswer' => ['text' => 'a']]],
            ['invalid_value mainEntity.answerCount'],
        ];
        yield 'third level comment without text' => [
            ['@type' => 'QAPage', 'mainEntity' => $question + ['answerCount' => 0, 'comment' => [
                'text' => 'a', 'comment' => ['text' => 'b', 'comment' => ['@type' => 'Comment']],
            ]]],
            ['missing_required mainEntity.comment.comment.comment.text'],
        ];

        $product = ['@type' => 'Product', 'name' => 'n', 'image' => self::URL . 'i.png'];
        $price = ['@type' => 'Offer', 'price' => 1, 'priceCurrency' => 'USD'];
        yield 'aggregate offer in a merchant listing' => [
            $product + ['offers' => ['@type' => 'AggregateOffer', 'price' => 1, 'priceCurrency' => 'USD']],
            ['invalid_format offers.@type'],
            'merchant-listing',
        ];

        $certification = ['@type' => 'Certification', 'name' => 'EPREL', 'issuedBy' => ['name' => 'European_Commission'], 'certificationRating' => ['ratingValue' => 'A+']];
        yield 'energy rating without its scale' => [
            $product + ['offers' => $price, 'hasCertification' => $certification],
            ['missing_required hasCertification.certificationRating.bestRating', 'missing_required hasCertification.certificationRating.worstRating'],
            'merchant-listing',
        ];
        yield 'energy rating ignored next to a code' => [
            $product + ['offers' => $price, 'hasCertification' => ['certificationIdentification' => '123'] + $certification],
            [],
            'merchant-listing',
        ];

        $shipping = static fn(array $duration, array $rate): array => ['@type' => 'ShippingService', 'shippingConditions' => [
            '@type' => 'ShippingConditions',
            'shippingRate' => $rate,
            'transitTime' => ['@type' => 'ServicePeriod', 'duration' => ['@type' => 'QuantitativeValue', 'unitCode' => 'DAY'] + $duration],
        ]];
        $flat = ['@type' => 'MonetaryAmount', 'currency' => 'USD', 'value' => 1];
        yield 'negative transit days' => [$shipping(['value' => -1], $flat), ['invalid_value shippingConditions.transitTime.duration.value'], 'shipping-policy'];

        foreach (['orderPercentage', 'weightPercentage'] as $property) {
            yield "$property above 1" => [
                $shipping(['value' => 1], ['@type' => 'ShippingRateSettings', $property => 10]),
                ["invalid_value shippingConditions.shippingRate.$property"],
                'shipping-policy',
            ];
        }

        yield 'fraction of the order' => [$shipping(['value' => 1], ['@type' => 'ShippingRateSettings', 'orderPercentage' => 0.1]), [], 'shipping-policy'];
        yield 'fractional handling days of an offer' => [
            $product + ['offers' => $price + ['shippingDetails' => [
                'deliveryTime' => ['handlingTime' => ['minValue' => 0, 'maxValue' => 1.5, 'unitCode' => 'DAY']],
                'shippingDestination' => ['addressCountry' => 'US'],
                'shippingRate' => ['currency' => 'USD', 'value' => 0],
            ]]],
            ['invalid_value offers.shippingDetails.deliveryTime.handlingTime.maxValue'],
            'merchant-listing',
        ];

        $step = static fn(array $child): array => ['@type' => 'HowToSection', 'name' => 's', 'itemListElement' => [$child]];
        $third = 'recipeInstructions[0].itemListElement[0].itemListElement[0].itemListElement[0].';
        yield 'step without text in a third level section' => [
            ['@type' => 'Recipe', 'name' => 'r', 'image' => self::URL . 'i.png', 'recipeInstructions' => [$step($step($step(['@type' => 'HowToStep'])))]],
            ["missing_one_of {$third}text|{$third}itemListElement"],
        ];

        yield 'return amount without the kind of fee' => [
            $product + ['offers' => $price + ['hasMerchantReturnPolicy' => [
                'applicableCountry' => 'US',
                'returnPolicyCategory' => 'https://schema.org/MerchantReturnUnlimitedWindow',
                'returnShippingFeesAmount' => ['value' => 5, 'currency' => 'USD'],
            ]]],
            ['not_allowed offers.hasMerchantReturnPolicy.returnShippingFeesAmount'],
            'merchant-listing',
        ];

        $video = ['@type' => 'VideoObject', 'name' => 'n', 'thumbnailUrl' => self::URL . 'i.png', 'uploadDate' => '2026-01-01'];
        yield 'entry point without the placeholder' => [
            $video + ['potentialAction' => ['@type' => 'SeekToAction', 'target' => ['@type' => 'EntryPoint', 'urlTemplate' => self::URL . 'v'], 'startOffset-input' => 'required name=seek_to_second_number']],
            ['invalid_format potentialAction.target.urlTemplate'],
        ];
        yield 'live stream with no end yet' => [
            $video + ['publication' => ['@type' => 'BroadcastEvent', 'isLiveBroadcast' => true, 'startDate' => '2026-01-01T10:00:00Z']],
            [],
        ];

        $offerOf = static fn(string $category): array => ['@type' => 'DataFeed', 'dateModified' => '2026-01-01', 'dataFeedElement' => [[
            '@type' => 'Book', '@id' => '#w', 'name' => 'n', 'url' => self::URL, 'author' => ['@type' => 'Person', 'name' => 'a'],
            'workExample' => [
                '@type' => 'Book', '@id' => '#e', 'bookFormat' => 'https://schema.org/EBook', 'inLanguage' => 'en', 'isbn' => '9780000000000',
                'potentialAction' => [
                    '@type' => 'ReadAction',
                    'target' => ['urlTemplate' => self::URL, 'actionPlatform' => 'https://schema.org/IOSPlatform'],
                    'expectsAcceptanceOf' => ['category' => $category, 'eligibleRegion' => ['name' => 'US']],
                ],
            ],
        ]]];
        yield 'capitalised purchase needs a price' => [
            $offerOf('Purchase'),
            ['missing_required dataFeedElement[0].workExample.potentialAction.expectsAcceptanceOf.price'],
        ];

        $article = static fn(string $selector): array => ['@type' => 'Article', 'headline' => 'h', 'isAccessibleForFree' => false,
            'hasPart' => ['@type' => 'WebPageElement', 'isAccessibleForFree' => false, 'cssSelector' => $selector]];
        yield 'class starting with two hyphens' => [$article('.--paywall'), []];
        yield 'id selector' => [$article('#paywall'), ['invalid_format hasPart.cssSelector']];

        $post = ['@type' => 'DiscussionForumPosting', 'author' => ['name' => 'a'], 'datePublished' => '2026-01-01', 'text' => 't'];
        $comment = ['@type' => 'Comment', 'author' => ['name' => 'b'], 'datePublished' => '2026-01-01'];
        yield 'published comment without content' => [
            $post + ['comment' => $comment + ['creativeWorkStatus' => 'Published']],
            ['missing_one_of comment.text|comment.image|comment.video'],
        ];
        yield 'deleted comment' => [$post + ['comment' => $comment + ['creativeWorkStatus' => 'Deleted']], []];

        yield 'image with a credit and no address' => [['@type' => 'ImageObject', 'creditText' => 'me'], ['missing_one_of contentUrl|url']];
        yield 'image with only an address' => [['@type' => 'ImageObject', 'contentUrl' => self::URL . 'i.png'], []];

        yield 'fraction of an hour' => [$video + ['duration' => 'PT1.5H'], []];
        yield 'fraction of a second with a comma' => [$video + ['duration' => 'PT1M1,5S'], []];
        yield 'fraction followed by a smaller part' => [$video + ['duration' => 'PT1.5H1M'], ['invalid_format duration']];
    }

    public function testAPriceRangeOf100CharactersIsTooLong(): void
    {
        $report = (new Validator())->validate(['@type' => 'LocalBusiness', 'name' => 'n', 'address' => 'a', 'priceRange' => str_repeat('$', 99) . "\n"]);

        self::assertContains('priceRange', array_map(static fn(Issue $issue): string => $issue->path, $report->warnings()));
    }

    public function testTooManyTypesAreNotDroppedInSilence(): void
    {
        $types = array_map(static fn(int $n): string => "T$n", range(1, 51));
        $report = (new Validator())->validate(['@type' => $types]);

        self::assertContains('types_omitted', array_map(static fn(Issue $issue): string => $issue->code, $report->notices()));
    }

    public function testAnotherSpellingOfTheSeekPlaceholderIsAWarning(): void
    {
        $report = (new Validator())->validate(['@type' => 'VideoObject', 'potentialAction' => [
            '@type' => 'SeekToAction', 'target' => self::URL . '?t={seek_to_second_number}', 'startOffset-input' => 'invalid',
        ]]);

        self::assertContains('potentialAction.startOffset-input', array_map(static fn(Issue $issue): string => $issue->path, $report->warnings()));
    }

    public function testTheListsOfAConditionHoldPropertyNames(): void
    {
        $this->expectException(InvalidArgumentException::class);

        Profile::fromArray('x', [
            'types' => ['Thing'],
            'source' => self::URL,
            'checked' => '2026-12-28',
            'when' => [['path' => 'name', 'lacksItem' => ['with' => [[]], 'without' => []]]],
        ]);
    }

    #[DataProvider('urls')]
    public function testAbsoluteUrls(string $url, bool $valid): void
    {
        self::assertSame($valid, Format::isAbsoluteUrl($url));
    }

    /**
     * @return iterable<string, array{string, bool}>
     */
    public static function urls(): iterable
    {
        foreach (['mailto:a@example.com', 'https://user@example.com:8/a', 'https://[::1]:80/', 'https://é.com/a', 'https://a.com?x=1', 'tel:+1-800-555'] as $url) {
            yield $url => [$url, true];
        }

        foreach (['mailto:a@example.com trailing', 'https://user@', 'https://:443', 'https://', 'https:///a'] as $url) {
            yield $url => [$url, false];
        }
    }
}
