<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Tests\Recipes;

use ElePHPant\StructuredData\Contracts\HasReview;
use ElePHPant\StructuredData\GenericNode;
use ElePHPant\StructuredData\Schema;
use ElePHPant\StructuredData\StructuredData;

final class ReviewTest extends RecipeTestCase
{
    /** The "simple review" example of the review snippet page. */
    public function testRendersGoogleReviewExample(): void
    {
        $restaurant = GenericNode::of('Restaurant')
            ->set('image', 'https://www.example.com/seafood-restaurant.jpg')
            ->set('name', 'Legal Seafood')
            ->set('servesCuisine', 'Seafood')
            ->set('priceRange', '$$$')
            ->set('telephone', '1234567')
            ->set('address', Schema::postalAddress()
                ->set('streetAddress', '123 William St')
                ->set('addressLocality', 'New York')
                ->set('addressRegion', 'NY')
                ->set('postalCode', '10038')
                ->set('addressCountry', 'US'));

        $review = StructuredData::review()
            ->itemReviewed($restaurant)
            ->rating(4)
            ->author('Bob Smith')
            ->publisher('Washington Times');

        self::assertRenders(<<<'JSON'
            {"@context": "https://schema.org", "@type": "Review",
             "itemReviewed": {"@type": "Restaurant", "image": "https://www.example.com/seafood-restaurant.jpg",
              "name": "Legal Seafood", "servesCuisine": "Seafood", "priceRange": "$$$", "telephone": "1234567",
              "address": {"@type": "PostalAddress", "streetAddress": "123 William St", "addressLocality": "New York",
               "addressRegion": "NY", "postalCode": "10038", "addressCountry": "US"}},
             "reviewRating": {"@type": "Rating", "ratingValue": 4},
             "author": {"@type": "Person", "name": "Bob Smith"},
             "publisher": {"@type": "Organization", "name": "Washington Times"}}
            JSON, $review);
        self::assertSame([], self::errors($review->validate()));
    }

    /** The "nested aggregate rating" example, for an item of its own. */
    public function testRendersGoogleAggregateRatingExample(): void
    {
        $rating = StructuredData::aggregateRating()
            ->itemReviewed('Legal Seafood', type: 'Restaurant')
            ->ratingValue(88)
            ->bestRating(100)
            ->ratingCount(20);

        self::assertRenders(<<<'JSON'
            {"@context": "https://schema.org", "@type": "AggregateRating",
             "itemReviewed": {"@type": "Restaurant", "name": "Legal Seafood"},
             "ratingValue": 88, "bestRating": 100, "ratingCount": 20}
            JSON, $rating);
        self::assertSame([], self::errors($rating->validate()));
    }

    public function testReportsMissingReviewValues(): void
    {
        self::assertSame(
            [
                'missing_required author', 'missing_required reviewRating', 'missing_required itemReviewed',
                'missing_required itemReviewed.name', 'missing_required itemReviewed.@type',
            ],
            self::errors(StructuredData::review()->rating('')->author('')->validate()),
        );
    }

    public function testReportsMissingAggregateRatingValues(): void
    {
        self::assertSame(
            ['missing_required itemReviewed.@type', 'missing_required ratingValue', 'missing_one_of ratingCount|reviewCount'],
            self::errors(StructuredData::aggregateRating()->itemReviewed('Legal Seafood')->ratingCount('')->validate()),
        );
    }

    public function testAuthorNameHasToBeShorterThan100Characters(): void
    {
        $review = StructuredData::review()->itemReviewed('A', 'Movie')->rating(0)->author(str_repeat('a', 100));

        self::assertSame(['invalid_format author.name'], self::errors($review->validate()));
    }

    public function testBuildsFromAModel(): void
    {
        $model = new class implements HasReview {
            public function toReview(): array
            {
                return ['rating' => ['ratingValue' => '4', 'bestRating' => null], 'author' => 'Ann', 'pros' => ['A', '', 'B'], 'reviewBody' => ''];
            }
        };

        self::assertSame(
            [
                '@type' => 'Review',
                'reviewRating' => ['@type' => 'Rating', 'ratingValue' => '4'],
                'author' => ['@type' => 'Person', 'name' => 'Ann'],
                'positiveNotes' => ['@type' => 'ItemList', 'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'A'],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'B'],
                ]],
            ],
            StructuredData::review($model)->toArray(),
        );
    }
}
