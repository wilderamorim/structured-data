<?php

declare(strict_types=1);

// The standard return policy of a business: https://developers.google.com/search/docs/appearance/structured-data/return-policy
/** @var array{finite: list<string>, unlimited: list<string>} $window */
$window = require __DIR__ . '/return-window.php';

/** @var list<array{if: array<string, mixed>, then: array<string, mixed>}> $fees */
$fees = require __DIR__ . '/return-fees.php';

/** @var array<string, string> $values */
$values = require __DIR__ . '/return-values.php';

return [
    'patterns' => ['applicableCountry' => '~^[A-Z]{2}$~D', 'returnPolicyCountry' => '~^[A-Z]{2}$~D'] + $values,
    'urls' => ['merchantReturnLink'],
    'conditional' => [
        // Either a country and a category, or a link to the policy.
        [
            'if' => ['path' => 'merchantReturnLink', 'present' => false],
            'then' => ['required' => ['applicableCountry', 'returnPolicyCategory']],
        ],
        [
            'if' => ['path' => 'returnPolicyCategory', 'equals' => $window['finite']],
            'then' => ['required' => ['merchantReturnDays']],
        ],
        [
            'if' => ['path' => 'returnPolicyCategory', 'equals' => [...$window['finite'], ...$window['unlimited']]],
            'then' => ['recommended' => [
                'returnFees', 'returnMethod', 'customerRemorseReturnFees', 'customerRemorseReturnLabelSource',
                'itemCondition', 'itemDefectReturnFees', 'itemDefectReturnLabelSource', 'refundType', 'restockingFee',
                'returnLabelSource', 'returnPolicyCountry',
            ]],
        ],
        ...$fees,
    ],
    'nested' => [
        'returnPolicySeasonalOverride' => [
            'required' => ['returnPolicyCategory'],
            'recommended' => ['startDate', 'endDate'],
            'dates' => ['startDate', 'endDate'],
            'conditional' => [[
                'if' => ['path' => 'returnPolicyCategory', 'equals' => $window['finite']],
                'then' => ['required' => ['merchantReturnDays']],
            ]],
        ],
    ],
];
