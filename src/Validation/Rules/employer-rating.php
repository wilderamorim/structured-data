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
    'nested' => ['itemReviewed' => ['required' => ['name']]],
];
