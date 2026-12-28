<?php

declare(strict_types=1);

/** @var array<string, mixed> $video */
$video = require __DIR__ . '/shared/video.php';
/** @var list<array<string, mixed>> $instructions */
$instructions = require __DIR__ . '/shared/recipe-instructions.php';
/** @var array<string, mixed> $rating */
$rating = require __DIR__ . '/shared/aggregate-rating.php';
/** @var array<string, mixed> $review */
$review = require __DIR__ . '/shared/review.php';
/** @var string $duration */
$duration = require __DIR__ . '/shared/duration.php';

return [
    'types' => ['Recipe'],
    'source' => 'https://developers.google.com/search/docs/appearance/structured-data/recipe',
    'checked' => '2026-12-28',
    'required' => ['image', 'name'],
    'recommended' => [
        'aggregateRating', 'author', 'datePublished', 'description', 'keywords', 'nutrition.calories',
        'recipeCategory', 'recipeCuisine', 'recipeIngredient', 'recipeInstructions', 'recipeYield', 'video',
    ],
    // "Use totalTime or a combination of both cookTime and prepTime."
    'recommendedOneOf' => [['totalTime', 'prepTime'], ['totalTime', 'cookTime']],
    'dates' => ['datePublished'],
    'patterns' => ['prepTime' => $duration, 'cookTime' => $duration, 'totalTime' => $duration],
    'conditional' => [
        ['if' => ['path' => 'prepTime', 'present' => true], 'then' => ['recommended' => ['cookTime']]],
        ['if' => ['path' => 'cookTime', 'present' => true], 'then' => ['recommended' => ['prepTime']]],
        // A value per serving means nothing without the servings.
        ['if' => ['path' => 'nutrition.calories', 'present' => true], 'then' => ['required' => ['recipeYield']]],
    ],
    'nested' => [
        'aggregateRating' => $rating,
        'review' => $review,
        'recipeInstructions' => $instructions,
        'video' => $video,
    ],
];
