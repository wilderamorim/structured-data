<?php

declare(strict_types=1);

// AggregateRating nested in the item it rates: https://developers.google.com/search/docs/appearance/structured-data/review-snippet
return [
    'required' => ['ratingValue'],
    'oneOf' => [['ratingCount', 'reviewCount']],
    'recommended' => ['bestRating', 'worstRating'],
];
