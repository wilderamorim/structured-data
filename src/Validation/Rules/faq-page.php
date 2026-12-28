<?php

declare(strict_types=1);

return [
    'types' => ['FAQPage'],
    'source' => 'https://developers.google.com/search/docs/appearance/structured-data/faqpage',
    'checked' => '2026-12-28',
    'notice' => 'Google no longer shows FAQ rich results: limited to government and health sites in August 2023, removed on May 7, 2026.',
    'required' => ['mainEntity'],
    'nested' => [
        'mainEntity' => [
            'types' => ['Question'],
            'required' => ['name', 'acceptedAnswer'],
            'nested' => ['acceptedAnswer' => ['required' => ['text']]],
        ],
    ],
];
