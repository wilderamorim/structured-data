<?php

declare(strict_types=1);

// A variant listed by a ProductGroup: https://developers.google.com/search/docs/appearance/structured-data/product-variants
return [
    // A variant of another page is only listed by its URL.
    'oneOf' => [['name', 'url']],
    'conditional' => [[
        'if' => ['path' => 'name', 'present' => true],
        'then' => [
            'recommended' => ['offers'],
            'recommendedOneOf' => [['sku', 'gtin', 'gtin8', 'gtin12', 'gtin13', 'gtin14']],
        ],
    ]],
    'nested' => [
        'offers' => require __DIR__ . '/snippet-offers.php',
        'review' => require __DIR__ . '/product-review.php',
        'aggregateRating' => require __DIR__ . '/aggregate-rating.php',
    ],
];
