<?php

declare(strict_types=1);

return [
    'types' => ['Product'],
    'source' => 'https://developers.google.com/search/docs/appearance/structured-data/product-snippet',
    'checked' => '2026-12-28',
    // A variant of another page, listed as its group and URL only (product-variants page).
    'stub' => ['isVariantOf', 'url'],
    'required' => ['name'],
    'oneOf' => [['review', 'aggregateRating', 'offers']],
    'recommended' => ['aggregateRating', 'offers', 'review'],
    'nested' => [
        'offers' => require __DIR__ . '/shared/snippet-offers.php',
        'review' => require __DIR__ . '/shared/product-review.php',
        'aggregateRating' => require __DIR__ . '/shared/aggregate-rating.php',
    ],
];
