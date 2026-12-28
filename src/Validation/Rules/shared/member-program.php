<?php

declare(strict_types=1);

// Loyalty programs: https://developers.google.com/search/docs/appearance/structured-data/loyalty-program
$values = static fn(string $name): array => ['https://schema.org/' . $name, 'http://schema.org/' . $name, $name];

return [
    'required' => ['name', 'description', 'hasTiers'],
    'recommended' => ['url'],
    'urls' => ['url'],
    'nested' => [
        'hasTiers' => [
            'required' => ['name', 'hasTierBenefit'],
            'recommended' => ['hasTierRequirement', 'url'],
            'patterns' => [
                'hasTierBenefit' => '~^(https?://schema\.org/)?TierBenefitLoyalty(Points|Price)$~D',
            ],
            'conditional' => [[
                'if' => ['path' => 'hasTierBenefit', 'equals' => $values('TierBenefitLoyaltyPoints')],
                'then' => ['recommended' => ['membershipPointsEarned']],
            ]],
        ],
    ],
];
