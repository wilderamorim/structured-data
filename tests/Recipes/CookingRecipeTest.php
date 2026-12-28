<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Tests\Recipes;

use ElePHPant\StructuredData\Schema;
use ElePHPant\StructuredData\StructuredData;
use InvalidArgumentException;

final class CookingRecipeTest extends RecipeTestCase
{
    public function testGooglePinaColada(): void
    {
        $recipe = StructuredData::recipe()
            ->name('Non-Alcoholic Piña Colada')
            ->image('https://example.com/photos/1x1/photo.jpg')
            ->author('Mary Stone')
            ->datePublished('2024-03-10')
            ->description("This non-alcoholic pina colada is everyone's favorite!")
            ->cuisine('American')
            ->prepTime(1)
            ->cookTime('PT2M')
            ->totalTime('3')
            ->keywords('non-alcoholic')
            ->yield('4 servings')
            ->category('Drink')
            ->calories(120)
            ->aggregateRating(5, 18)
            ->ingredient('400ml of pineapple juice', '100ml cream of coconut', 'ice')
            ->step('Blend until smooth.', 'Blend', 'https://example.com/pina#step1', 'https://example.com/step1.jpg')
            ->step('Fill a glass with ice.', 'Fill')
            ->video([
                'name' => 'How to Make a Non-Alcoholic Piña Colada',
                'thumbnailUrl' => ['https://example.com/photos/1x1/photo.jpg'],
                'uploadDate' => '2024-02-05T08:00:00+08:00',
                'contentUrl' => 'https://www.example.com/video123.mp4',
                'duration' => 'PT1M33S',
            ]);

        self::assertRenders(<<<'JSON'
            {
              "@context": "https://schema.org",
              "@type": "Recipe",
              "name": "Non-Alcoholic Piña Colada",
              "image": "https://example.com/photos/1x1/photo.jpg",
              "author": {"@type": "Person", "name": "Mary Stone"},
              "datePublished": "2024-03-10",
              "description": "This non-alcoholic pina colada is everyone's favorite!",
              "recipeCuisine": "American",
              "prepTime": "PT1M",
              "cookTime": "PT2M",
              "totalTime": "PT3M",
              "keywords": "non-alcoholic",
              "recipeYield": "4 servings",
              "recipeCategory": "Drink",
              "nutrition": {"@type": "NutritionInformation", "calories": "120 calories"},
              "aggregateRating": {"@type": "AggregateRating", "ratingValue": 5, "ratingCount": 18},
              "recipeIngredient": ["400ml of pineapple juice", "100ml cream of coconut", "ice"],
              "recipeInstructions": [
                {"@type": "HowToStep", "text": "Blend until smooth.", "name": "Blend", "url": "https://example.com/pina#step1", "image": "https://example.com/step1.jpg"},
                {"@type": "HowToStep", "text": "Fill a glass with ice.", "name": "Fill"}
              ],
              "video": {
                "@type": "VideoObject",
                "name": "How to Make a Non-Alcoholic Piña Colada",
                "thumbnailUrl": "https://example.com/photos/1x1/photo.jpg",
                "uploadDate": "2024-02-05T08:00:00+08:00",
                "contentUrl": "https://www.example.com/video123.mp4",
                "duration": "PT1M33S"
              }
            }
            JSON, $recipe);

        self::assertSame([], self::errors($recipe->validate()));
    }

    public function testRequiredAndCalories(): void
    {
        self::assertSame(
            ['missing_required image', 'missing_required name'],
            self::errors(StructuredData::recipe()->validate()),
        );

        $recipe = StructuredData::recipe()->name('A')->image('https://e.com/a.jpg')->calories('270 calories')
            ->cookTime('an hour');

        self::assertEqualsCanonicalizing(
            ['missing_required recipeYield', 'invalid_format cookTime'],
            self::errors($recipe->validate()),
        );
        self::assertContains('missing_recommended prepTime', self::warnings($recipe->validate()));
    }

    public function testSections(): void
    {
        $recipe = StructuredData::recipe()->name('Pizza')->image('https://e.com/a.jpg')
            ->section('Dough', ['Mix the flour.', ['text' => 'Knead.', 'name' => 'Knead']])
            ->section('Topping', ['Spread the sauce.']);

        self::assertSame('HowToSection', self::at($recipe, 'recipeInstructions.0.@type'));
        self::assertSame('Knead', self::at($recipe, 'recipeInstructions.0.itemListElement.1.name'));
        self::assertSame('Spread the sauce.', self::at($recipe, 'recipeInstructions.1.itemListElement.text'));
        self::assertSame([], self::errors($recipe->validate()));
    }

    public function testBadStepsAndVideo(): void
    {
        $recipe = StructuredData::recipe()->name('A')->image('https://e.com/a.jpg')
            ->step(name: 'Empty')
            ->section(null, [])
            ->video(Schema::videoObject()->set('name', 'V'));

        self::assertEqualsCanonicalizing([
            'missing_one_of recipeInstructions.text|recipeInstructions.itemListElement',
            'missing_required video.thumbnailUrl',
            'missing_required video.uploadDate',
        ], self::errors($recipe->validate()));
    }

    public function testVideoStaysNested(): void
    {
        $recipe = StructuredData::recipe()->url('https://e.com/r')->name('A')->image('https://e.com/a.jpg')
            ->video(StructuredData::video()->url('https://e.com/v')->name('V'));

        self::assertSame('V', self::at($recipe, 'video.name'));
        self::assertNull(self::at($recipe, '@graph'));
    }

    public function testRejectsUnknownStepKey(): void
    {
        $this->expectException(InvalidArgumentException::class);
        StructuredData::recipe()->section('Dough', [['txt' => 'Knead.']]);
    }

    public function testAStepVideoGivenAsTextIsRefused(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('video');
        StructuredData::recipe()->step(video: 'https://e.com/v.mp4');
    }

    public function testASectionStepVideoGivenAsTextIsRefused(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('video');
        StructuredData::recipe()->section('Dough', [['text' => 'Knead.', 'video' => 'https://e.com/v.mp4']]);
    }

    public function testAnEmptyStepVideoIsLeftOut(): void
    {
        $recipe = StructuredData::recipe()->step('Mix.', video: '')->section('Dough', [['text' => 'Knead.', 'video' => '']]);

        self::assertNull(self::at($recipe, 'recipeInstructions.0.video'));
        self::assertNull(self::at($recipe, 'recipeInstructions.1.itemListElement.video'));
    }

    public function testStepUrlIsRecommended(): void
    {
        $recipe = StructuredData::recipe()->step('Mix.', 'Mix', image: 'https://e.com/a.jpg');

        self::assertContains('missing_recommended recipeInstructions.url', self::warnings($recipe->validate()));
    }

    public function testAHugeDurationIsReported(): void
    {
        $recipe = StructuredData::recipe()->name('A')->image('https://e.com/a.jpg')->cookTime(1e30)->prepTime('1e30');

        self::assertEqualsCanonicalizing(
            ['invalid_format cookTime', 'invalid_format prepTime'],
            self::errors($recipe->validate()),
        );
        self::assertContains('invalid_format duration', self::errors(StructuredData::video()->duration(INF)->validate()));
    }
}
