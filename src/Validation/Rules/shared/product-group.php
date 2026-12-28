<?php

declare(strict_types=1);

// https://developers.google.com/search/docs/appearance/structured-data/product-variants
return [
    'types' => ['ProductGroup'],
    'source' => 'https://developers.google.com/search/docs/appearance/structured-data/product-variants',
    'checked' => '2026-12-28',
    'required' => ['name'],
    // "url" is only for single-page sites, so it is not asked for.
    'recommended' => ['aggregateRating', 'brand', 'description', 'hasAdultConsideration', 'hasVariant', 'review', 'variesBy'],
    'recommendedOneOf' => [['productGroupID', 'hasVariant.inProductGroupWithID']],
    'patterns' => [
        'variesBy' => '~^https://schema\.org/(color|size|suggestedAge|suggestedGender|material|pattern)$~D',
    ],
];
