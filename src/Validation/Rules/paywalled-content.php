<?php

declare(strict_types=1);

return [
    'types' => ['CreativeWork'],
    'source' => 'https://developers.google.com/search/docs/appearance/structured-data/paywalled-content',
    'checked' => '2026-12-28',
    'additive' => true,
    'when' => [['path' => 'isAccessibleForFree', 'equals' => [false, 'False', 'false', 'https://schema.org/False']]],
    'required' => ['isAccessibleForFree'],
    'recommended' => ['hasPart'],
    'nested' => [
        'hasPart' => [
            'types' => ['WebPageElement'],
            'recommended' => ['@type', 'isAccessibleForFree', 'cssSelector'],
            // Only class selectors are accepted.
            'patterns' => ['cssSelector' => '/^(\.(?:--|-?[_a-zA-Z\x{80}-\x{10FFFF}])[-_a-zA-Z0-9\x{80}-\x{10FFFF}]*)+$/Du'],
        ],
    ],
];
