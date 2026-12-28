<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Tests\Recipes;

use ElePHPant\StructuredData\Contracts\HasMovie;
use ElePHPant\StructuredData\Schema;
use ElePHPant\StructuredData\StructuredData;
use ElePHPant\StructuredData\Validation\Validator;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;

final class CarouselTest extends RecipeTestCase
{
    public function testSummaryPage(): void
    {
        $list = StructuredData::carousel()->items(
            'https://example.com/peanut-butter-cookies.html',
            '',
            'https://example.com/triple-chocolate-chunk.html',
            null,
        );

        self::assertRenders(<<<'JSON'
            {
              "@context": "https://schema.org",
              "@type": "ItemList",
              "itemListElement": [
                {"@type": "ListItem", "position": 1, "url": "https://example.com/peanut-butter-cookies.html"},
                {"@type": "ListItem", "position": 2, "url": "https://example.com/triple-chocolate-chunk.html"}
              ]
            }
            JSON, $list);

        self::assertSame([], self::errors($list->validate()));
    }

    public function testAllInOneMovies(): void
    {
        $movie = static fn(string $name, string $anchor) => StructuredData::movie()
            ->url('https://example.com/noms#' . $anchor)
            ->name($name)
            ->image('https://example.com/photos/6x9/photo.jpg')
            ->dateCreated('2024-10-05')
            ->director('Bradley Cooper')
            ->review(5, 'John D.')
            ->aggregateRating(90, 19141, bestRating: 100);

        $list = StructuredData::carousel()->items($movie('A Star Is Born', 'a'), $movie('Black Panther', 'b'));

        self::assertSame('Movie', self::at($list, 'itemListElement.0.item.@type'));
        self::assertSame(2, self::at($list, 'itemListElement.1.position'));
        self::assertSame('Bradley Cooper', self::at($list, 'itemListElement.1.item.director.name'));
        // Nested items stay where they are.
        self::assertNull(self::at($list, '@graph'));
        self::assertSame([], self::errors($list->validate()));
    }

    public function testMovie(): void
    {
        self::assertSame(
            ['missing_required image', 'missing_required name'],
            self::errors(StructuredData::movie()->validate()),
        );
    }

    public function testRulesForItemsAndSize(): void
    {
        $list = StructuredData::carousel()->items(StructuredData::movie()->name('A'));

        self::assertEqualsCanonicalizing(
            [
                'min_items itemListElement',
                'missing_required itemListElement.item.url',
                'missing_required itemListElement.item.image',
            ],
            self::errors($list->validate()),
        );
    }

    public function testOtherListsAreNotCarousels(): void
    {
        $catalog = Schema::offerCatalog()->set('name', 'Plans');

        self::assertSame([], (new Validator())->validate($catalog)->errors());
    }

    public function testModelsAndUnknownObjects(): void
    {
        $model = new class implements HasMovie {
            public function toMovie(): array
            {
                return ['name' => 'A', 'url' => 'https://e.com/a', 'image' => 'https://e.com/a.jpg'];
            }
        };

        self::assertSame('A', self::at(StructuredData::carousel(['items' => [$model]]), 'itemListElement.item.name'));

        $this->expectException(InvalidArgumentException::class);
        StructuredData::carousel()->items(['name' => 'A']);
    }

    public function testBetaCarousel(): void
    {
        $restaurant = static fn(string $name, string $slug) => StructuredData::restaurant()
            ->url('https://www.example.com/' . $slug)
            ->name($name)
            ->image('https://example.com/photos/1x1/photo.jpg')
            ->priceRange('$$$')
            ->servesCuisine('Italian')
            ->aggregateRating(4.5, reviewCount: 250);

        $list = StructuredData::carousel()->beta()->items(
            $restaurant('Trattoria Luigi', 'luigi'),
            $restaurant('La Pergola', 'pergola'),
            $restaurant('Pasta e Basta', 'pasta'),
        );

        self::assertSame([], self::errors($list->validate()));
        self::assertContains(
            'min_items itemListElement',
            self::errors(StructuredData::carousel()->beta()->items($restaurant('A', 'a'), $restaurant('B', 'b'))->validate()),
        );
        self::assertContains(
            'missing_required itemListElement[0].item',
            self::errors(StructuredData::carousel()->beta()->items('https://e.com/a', 'https://e.com/b', 'https://e.com/c')->validate()),
        );
    }

    public function testCourseList(): void
    {
        $list = StructuredData::courseList();

        foreach (['intro', 'intermediate', 'advanced'] as $level) {
            $list->course(
                ucfirst($level) . ' Computer Science',
                'A CS course.',
                'https://www.example.com/courses#' . $level,
                'University of Technology - Eureka',
            );
        }

        self::assertSame('Course', self::at($list, 'itemListElement.2.item.@type'));
        self::assertSame('University of Technology - Eureka', self::at($list, 'itemListElement.2.item.provider.name'));
        self::assertSame([], self::errors($list->validate()));

        $short = StructuredData::courseList(['course' => [['name' => 'A', 'url' => 'https://e.com/a']]]);
        self::assertEqualsCanonicalizing(
            ['min_items itemListElement', 'missing_required itemListElement.item.description'],
            self::errors($short->validate()),
        );
    }

    public function testCourseDetailPage(): void
    {
        $course = StructuredData::course()
            ->name('Introduction to Computer Science and Programming')
            ->description('Introductory CS course laying out the basics.')
            ->provider('University of Technology - Eureka', sameAs: 'https://www.example.com');

        self::assertRenders(<<<'JSON'
            {
              "@context": "https://schema.org",
              "@type": "Course",
              "name": "Introduction to Computer Science and Programming",
              "description": "Introductory CS course laying out the basics.",
              "provider": {"@type": "Organization", "name": "University of Technology - Eureka", "sameAs": "https://www.example.com"}
            }
            JSON, $course);

        self::assertSame([], self::errors($course->validate()));
        self::assertSame(
            ['missing_required description', 'missing_required name'],
            self::errors(StructuredData::course()->validate()),
        );
    }

    public function testAllInOneCourseListNeedsNameAndUrlOfEveryCourse(): void
    {
        $course = static fn(string $name) => StructuredData::course()->name($name)->description('A course.');

        $list = StructuredData::courseList()->items($course('A'), $course('B'), $course('C'));

        self::assertEqualsCanonicalizing([
            'missing_required itemListElement[0].item.url',
            'missing_required itemListElement[1].item.url',
            'missing_required itemListElement[2].item.url',
        ], self::errors($list->validate()));
    }

    public function testACourseListOnlyHoldsCourses(): void
    {
        $movie = StructuredData::movie()->name('A')->url('https://e.com/#a');
        $list = StructuredData::courseList()->items('https://e.com/1', 'https://e.com/2', $movie);

        self::assertSame(['invalid_format itemListElement[2].item.@type'], self::errors($list->validate()));
    }

    public function testACourseWithASecondTypeIsStillACourse(): void
    {
        $course = StructuredData::course()->name('A')->description('B.')->url('https://e.com/#a')
            ->with(static fn($node) => $node->addType('LearningResource'));
        $list = StructuredData::courseList()->items('https://e.com/1', 'https://e.com/2', $course);

        self::assertSame([], self::errors($list->validate()));
    }

    #[DataProvider('plainLists')]
    public function testPlainListsAreNotJudgedAsCarousels(mixed $elements): void
    {
        $list = Schema::itemList()->set('name', 'Categories')->set('itemListElement', $elements);

        self::assertSame([], (new Validator())->validate($list)->errors());
    }

    /**
     * @return iterable<string, array{mixed}>
     */
    public static function plainLists(): iterable
    {
        yield 'texts' => [['Shoes', 'Bags']];
        yield 'named categories' => [[
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Shoes'],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Bags'],
        ]];
        yield 'one item' => [[['@type' => 'ListItem', 'position' => 1, 'url' => 'https://e.com/a']]];
    }

    public function testTheCarouselRecipeIsStillJudged(): void
    {
        self::assertContains('missing_required itemListElement', self::errors(StructuredData::carousel()->validate()));
        self::assertContains(
            'min_items itemListElement',
            self::errors(StructuredData::carousel()->items('https://e.com/a')->validate()),
        );
    }
}
