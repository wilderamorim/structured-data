<?php

declare(strict_types=1);

/** @var array{recommendedPatterns: array<string, string>, urls: list<string>, nested: array<string, mixed>} $details */
$details = require __DIR__ . '/shared/business-details.php';

return [
    'types' => ['LocalBusiness'],
    'source' => 'https://developers.google.com/search/docs/appearance/structured-data/local-business',
    'checked' => '2026-12-28',
    'required' => ['address', 'name'],
    // "aggregateRating" and "review" are only for sites that review other businesses and "department" only for
    // businesses that have departments, so their absence is not reported.
    'recommended' => ['geo', 'openingHoursSpecification', 'priceRange', 'telephone', 'url'],
    'recommendedPatterns' => $details['recommendedPatterns'],
    'urls' => $details['urls'],
    'nested' => $details['nested'] + [
        'department' => ['required' => ['name']] + $details,
        'aggregateRating' => require __DIR__ . '/shared/aggregate-rating.php',
        'review' => require __DIR__ . '/shared/review.php',
        // A local business is an organization, and the page asks to follow the organization fields too.
        'hasMerchantReturnPolicy' => require __DIR__ . '/shared/return-policy.php',
        'hasShippingService' => require __DIR__ . '/shared/shipping-service.php',
        'hasMemberProgram' => require __DIR__ . '/shared/member-program.php',
    ],
];
