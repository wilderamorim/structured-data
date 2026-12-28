<?php

declare(strict_types=1);

// offers of a product snippet: https://developers.google.com/search/docs/appearance/structured-data/product-snippet
/** @var array<string, string> $values */
$values = require __DIR__ . '/offer-values.php';

return [
    [
        'types' => ['Offer'],
        'oneOf' => [['price', 'priceSpecification.price']],
        'recommended' => ['availability', 'priceValidUntil'],
        'recommendedOneOf' => [['priceCurrency', 'priceSpecification.priceCurrency']],
        'dates' => ['priceValidUntil'],
        'patterns' => ['availability' => $values['availability']],
    ],
    [
        'types' => ['AggregateOffer'],
        'required' => ['lowPrice', 'priceCurrency'],
        'recommended' => ['highPrice', 'offerCount'],
    ],
];
