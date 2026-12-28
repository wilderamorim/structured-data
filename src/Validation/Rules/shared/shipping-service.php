<?php

declare(strict_types=1);

// The standard shipping of a business: https://developers.google.com/search/docs/appearance/structured-data/shipping-policy
$days = [
    'oneOf' => [['value', 'maxValue']],
    'required' => ['unitCode'],
    'patterns' => ['unitCode' => '~^(DAY|d)$~D'],
    'wholeNumbers' => ['value', 'minValue', 'maxValue'],
    'conditional' => [['if' => ['path' => 'value', 'present' => true], 'then' => ['forbidden' => ['minValue', 'maxValue']]]],
];

$region = [
    'required' => ['addressCountry'],
    'patterns' => ['addressCountry' => '~^[A-Z]{2}$~D'],
    'conditional' => [['if' => ['path' => 'addressRegion', 'present' => true], 'then' => ['forbidden' => ['postalCode']]]],
];

$range = ['oneOf' => [['minValue', 'maxValue']]];

return [
    'required' => ['shippingConditions'],
    'recommended' => ['name', 'description', 'fulfillmentType', 'handlingTime', 'validForMemberTier'],
    'nested' => [
        'handlingTime' => [
            'recommended' => ['businessDays', 'cutoffTime', 'duration'],
            'nested' => ['duration' => $days],
        ],
        'shippingConditions' => [
            'conditional' => [[
                'if' => ['path' => 'doesNotShip', 'equals' => [true]],
                'then' => ['forbidden' => ['shippingRate', 'transitTime']],
            ]],
            'nested' => [
                'shippingDestination' => $region,
                'shippingOrigin' => $region,
                'weight' => $range + ['patterns' => ['unitCode' => '~^(LBR|KGM)$~D']],
                'numItems' => $range,
                'orderValue' => ['required' => ['currency']] + $range,
                'shippingRate' => [
                    [
                        'types' => ['MonetaryAmount'],
                        'required' => ['currency'],
                        'oneOf' => [['value', 'maxValue']],
                        'conditional' => [['if' => ['path' => 'value', 'present' => true], 'then' => ['forbidden' => ['maxValue']]]],
                    ],
                    [
                        'types' => ['ShippingRateSettings'],
                        'oneOf' => [['orderPercentage', 'weightPercentage']],
                        // Fractions: 0.1 is 10%.
                        'between' => ['orderPercentage' => [0, 1], 'weightPercentage' => [0, 1]],
                    ],
                ],
                'transitTime' => [
                    'recommended' => ['businessDays', 'duration'],
                    'nested' => ['duration' => $days],
                ],
                'seasonalOverride' => [
                    'oneOf' => [['validFrom', 'validThrough']],
                    'dates' => ['validFrom', 'validThrough'],
                ],
            ],
        ],
    ],
];
