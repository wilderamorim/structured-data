<?php

declare(strict_types=1);

// shippingDetails of one offer: https://developers.google.com/search/docs/appearance/structured-data/merchant-listing
$days = [
    'required' => ['minValue', 'maxValue', 'unitCode'],
    'patterns' => ['unitCode' => '~^(DAY|d)$~D'],
    'wholeNumbers' => ['minValue', 'maxValue'],
];

return [
    'conditional' => [[
        // A pointer to the shipping policy of the business replaces the details.
        'if' => ['path' => 'hasShippingService', 'present' => false],
        'then' => [
            'required' => ['deliveryTime', 'shippingDestination', 'shippingRate'],
        ],
    ]],
    'nested' => [
        'deliveryTime' => [
            'recommended' => ['handlingTime', 'transitTime'],
            'nested' => ['handlingTime' => $days, 'transitTime' => $days],
        ],
        'shippingDestination' => [
            'required' => ['addressCountry'],
            'patterns' => ['addressCountry' => '~^[A-Z]{2}$~D'],
            'conditional' => [['if' => ['path' => 'addressRegion', 'present' => true], 'then' => ['forbidden' => ['postalCode']]]],
        ],
        'shippingRate' => [
            'required' => ['currency'],
            'oneOf' => [['value', 'maxValue']],
        ],
    ],
];
