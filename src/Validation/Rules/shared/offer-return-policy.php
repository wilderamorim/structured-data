<?php

declare(strict_types=1);

// The return policy of one offer: https://developers.google.com/search/docs/appearance/structured-data/merchant-listing
/** @var array{finite: list<string>, unlimited: list<string>} $window */
$window = require __DIR__ . '/return-window.php';

/** @var list<array{if: array<string, mixed>, then: array<string, mixed>}> $fees */
$fees = require __DIR__ . '/return-fees.php';

/** @var array<string, string> $values */
$values = require __DIR__ . '/return-values.php';

return [
    'required' => ['applicableCountry', 'returnPolicyCategory'],
    'patterns' => ['applicableCountry' => '~^[A-Z]{2}$~D'] + $values,
    'conditional' => [
        [
            'if' => ['path' => 'returnPolicyCategory', 'equals' => $window['finite']],
            'then' => ['required' => ['merchantReturnDays']],
        ],
        [
            'if' => ['path' => 'returnPolicyCategory', 'equals' => [...$window['finite'], ...$window['unlimited']]],
            'then' => ['recommended' => ['returnFees', 'returnMethod']],
        ],
        ...$fees,
    ],
];
