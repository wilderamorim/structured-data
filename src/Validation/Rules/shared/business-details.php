<?php

declare(strict_types=1);

// What a business and its departments share: https://developers.google.com/search/docs/appearance/structured-data/local-business
return [
    // "This field must be shorter than 100 characters."
    'recommendedPatterns' => ['priceRange' => '~^.{1,99}$~Dsu'],
    'urls' => ['menu'],
    'nested' => [
        'openingHoursSpecification' => require __DIR__ . '/opening-hours.php',
        'geo' => ['recommended' => ['latitude', 'longitude'], 'numbers' => ['latitude', 'longitude']],
    ],
];
