<?php

declare(strict_types=1);

/** @var array<string, mixed> $movie */
$movie = require __DIR__ . '/shared/movie.php';
/** @var array<string, mixed> $course */
$course = require __DIR__ . '/shared/course.php';
/** @var array<string, mixed> $recipe */
$recipe = require __DIR__ . '/recipe.php';
/** @var array<string, mixed> $restaurant */
$restaurant = require __DIR__ . '/restaurant-carousel.php';

$metadata = ['source' => 0, 'checked' => 0, 'auto' => 0];

return [
    'types' => ['ItemList'],
    'source' => 'https://developers.google.com/search/docs/appearance/structured-data/carousel',
    'checked' => '2026-12-28',
    // Most lists are not carousels, and a carousel cannot be told from them by its properties: it is asked for.
    'auto' => false,
    'required' => ['itemListElement'],
    'minItems' => ['itemListElement' => 2],
    'nested' => [
        'itemListElement' => [
            'required' => ['position'],
            // "url" on a summary page, "item" on an all-in-one page.
            'oneOf' => [['url', 'item']],
            'numbers' => ['position'],
            'urls' => ['url'],
            'nested' => [
                'item' => [
                    // Every item, whatever its type.
                    ['required' => ['name', 'url'], 'urls' => ['url']],
                    ['types' => ['Course']] + $course,
                    ['types' => ['Movie']] + $movie,
                    array_diff_key($recipe, $metadata),
                    array_diff_key($restaurant, $metadata),
                ],
            ],
        ],
    ],
];
