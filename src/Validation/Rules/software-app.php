<?php

declare(strict_types=1);

return [
    'types' => ['SoftwareApplication'],
    'source' => 'https://developers.google.com/search/docs/appearance/structured-data/software-app',
    'checked' => '2026-12-28',
    // "offers.price" also covers a missing offer.
    'required' => ['name', 'offers.price'],
    'oneOf' => [['aggregateRating', 'review']],
    'recommended' => ['applicationCategory', 'operatingSystem'],
    'patterns' => [
        'applicationCategory' => '~^(https?://schema\.org/)?(Game|SocialNetworking|Travel|Shopping|Sports|Lifestyle|'
            . 'Business|Design|Developer|Driver|Educational|Health|Finance|Security|Browser|Communication|'
            . 'DesktopEnhancement|Entertainment|Multimedia|Home|Utilities|Reference)Application$~D',
    ],
    'conditional' => [[
        // A VideoGame needs a second type, such as MobileApplication.
        'if' => ['path' => '@type', 'only' => ['VideoGame']],
        'then' => ['patterns' => ['@type' => '~^(?!VideoGame$)~']],
    ]],
    'nested' => [
        // The currency is only recommended, and only for a paid app.
        'offers' => ['numbers' => ['price'], 'conditional' => [[
            'if' => ['path' => 'price', 'greaterThan' => 0],
            'then' => ['recommended' => ['priceCurrency']],
        ]]],
        'aggregateRating' => require __DIR__ . '/shared/aggregate-rating.php',
        'review' => require __DIR__ . '/shared/review.php',
    ],
];
