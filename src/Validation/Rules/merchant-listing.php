<?php

declare(strict_types=1);

/** @var array<string, mixed> $parts */
$parts = require __DIR__ . '/shared/merchant-product.php';

return [
    'types' => ['Product'],
    'source' => 'https://developers.google.com/search/docs/appearance/structured-data/merchant-listing',
    'checked' => '2026-12-28',
    // A variant of another page, listed as its group and URL only (product-variants page).
    'stub' => ['isVariantOf', 'url'],
    'required' => ['name', 'image', 'offers'],
    'recommended' => [
        'aggregateRating', 'audience', 'brand.name', 'category', 'color', 'description', 'hasAdultConsideration',
        'hasCertification', 'inProductGroupWithID', 'isVariantOf', 'material', 'mpn', 'pattern', 'review', 'size',
        'sku', 'subjectOf',
    ],
    'recommendedOneOf' => [['gtin', 'gtin8', 'gtin12', 'gtin13', 'gtin14', 'isbn']],
] + $parts;
