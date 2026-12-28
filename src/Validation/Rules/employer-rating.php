<?php

declare(strict_types=1);

return [
    'types' => ['EmployerAggregateRating'],
    'source' => 'https://developers.google.com/search/docs/appearance/structured-data/employer-rating',
    'checked' => '2026-12-28',
    'required' => ['itemReviewed', 'ratingValue'],
    'oneOf' => [['ratingCount', 'reviewCount']],
    'recommended' => ['bestRating', 'worstRating'],
    'numbers' => ['ratingCount', 'reviewCount', 'bestRating', 'worstRating'],
    'conditional' => [[
        'if' => ['path' => 'itemReviewed', 'lacksType' => 'Organization'],
        'then' => ['patterns' => ['itemReviewed.@type' => '~^Organization$~D']],
    ]],
    'nested' => ['itemReviewed' => ['required' => ['name']]],
];
