<?php

declare(strict_types=1);

/** @var array{required: list<string>} $review */
$review = require __DIR__ . '/shared/review.php';

return [
    'types' => ['Review'],
    'source' => 'https://developers.google.com/search/docs/appearance/structured-data/review-snippet',
    'checked' => '2026-12-28',
    // "itemReviewed.@type": the page only reads a review of an item of one of its listed types.
    'required' => [...$review['required'], 'itemReviewed', 'itemReviewed.name', 'itemReviewed.@type'],
    'conditional' => [require __DIR__ . '/shared/reviewed-item.php'],
] + $review;
