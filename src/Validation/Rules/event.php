<?php

declare(strict_types=1);

return [
    'types' => ['Event'],
    'source' => 'https://developers.google.com/search/docs/appearance/structured-data/event',
    'checked' => '2026-12-28',
    'required' => ['location', 'location.address', 'name', 'startDate'],
    'recommended' => ['description', 'endDate', 'eventStatus', 'image', 'location.name', 'offers', 'organizer', 'performer'],
    'dates' => ['startDate', 'endDate', 'previousStartDate'],
    // The statuses the page supports.
    'patterns' => ['eventStatus' => '~^(https?://schema\.org/)?Event(Cancelled|Postponed|Rescheduled|Scheduled)$~D'],
    'conditional' => [[
        'if' => ['path' => 'previousStartDate', 'present' => true],
        'then' => [
            'required' => ['eventStatus'],
            'patterns' => ['eventStatus' => '~^(https?://schema\.org/)?EventRescheduled$~D'],
        ],
    ]],
    'nested' => [
        'offers' => [
            'recommended' => ['price', 'priceCurrency', 'url'],
            // Tickets not yet on sale have no availability, only the day the sale starts.
            'recommendedOneOf' => [['availability', 'validFrom']],
            'numbers' => ['price'],
            'dates' => ['validFrom'],
            'urls' => ['url'],
            'patterns' => ['availability' => '~^(https?://schema\.org/)?(InStock|SoldOut|PreOrder)$~D'],
        ],
        'organizer' => ['recommended' => ['name', 'url']],
        'performer' => ['recommended' => ['name']],
    ],
];
