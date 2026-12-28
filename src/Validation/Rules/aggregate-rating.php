<?php

declare(strict_types=1);

/** @var array{required: list<string>} $rating */
$rating = require __DIR__ . '/shared/aggregate-rating.php';

return [
    'types' => ['AggregateRating'],
    'source' => 'https://developers.google.com/search/docs/appearance/structured-data/review-snippet',
    'checked' => '2026-12-28',
    'required' => ['itemReviewed', 'itemReviewed.name', 'itemReviewed.@type', ...$rating['required']],
    'conditional' => [require __DIR__ . '/shared/reviewed-item.php'],
] + $rating;
