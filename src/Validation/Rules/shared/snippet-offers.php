<?php

declare(strict_types=1);

// offers of a product snippet: https://developers.google.com/search/docs/appearance/structured-data/product-snippet
/** @var array<string, string> $values */
$values = require __DIR__ . '/offer-values.php';

/** @var array<string, mixed> $activePrice */
$activePrice = require __DIR__ . '/active-price.php';

return [
    [
        'types' => ['Offer'],
        'recommended' => ['availability', 'priceValidUntil'],
        'recommendedOneOf' => [['priceCurrency', 'priceSpecification.priceCurrency']],
        'dates' => ['priceValidUntil'],
        'numbers' => ['price', 'priceSpecification.price'],
        'conditional' => [$activePrice],
        'patterns' => ['availability' => $values['availability']],
    ],
    [
        'types' => ['AggregateOffer'],
        'required' => ['lowPrice', 'priceCurrency'],
        'recommended' => ['highPrice', 'offerCount'],
        'numbers' => ['lowPrice', 'highPrice'],
    ],
];
