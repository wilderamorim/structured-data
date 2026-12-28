<?php

declare(strict_types=1);

// Movie: https://developers.google.com/search/docs/appearance/structured-data/movie
/** @var array<string, mixed> $rating */
$rating = require __DIR__ . '/aggregate-rating.php';
/** @var array<string, mixed> $review */
$review = require __DIR__ . '/review.php';

return [
    'required' => ['image', 'name'],
    'recommended' => ['aggregateRating', 'dateCreated', 'director', 'review'],
    'dates' => ['dateCreated'],
    'nested' => [
        'director' => ['allowText' => true, 'recommended' => ['name']],
        'aggregateRating' => $rating,
        'review' => $review,
    ],
];
