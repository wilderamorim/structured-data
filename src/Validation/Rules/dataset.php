<?php

declare(strict_types=1);

// "The summary must be between 50 and 5000 characters long."
$description = '~^.{50,5000}$~Dsu';

$part = [
    'types' => ['Dataset'],
    // A part may be given as its address.
    'allowText' => true,
    'required' => ['name', 'description'],
    'patterns' => ['description' => $description],
];

$organization = ['allowText' => true, 'recommended' => ['name']];

return [
    'types' => ['Dataset'],
    'source' => 'https://developers.google.com/search/docs/appearance/structured-data/dataset',
    'checked' => '2026-12-28',
    // A DataFeed is a Dataset too, and follows other rules.
    'when' => [['path' => '@type', 'lacks' => ['DataFeed', 'CompleteDataFeed']]],
    'notice' => 'Google uses Dataset markup in Dataset Search only, not in web search (since November 2025).',
    'required' => ['description', 'name'],
    'recommended' => ['creator', 'identifier', 'isAccessibleForFree', 'keywords', 'license'],
    'patterns' => ['description' => $description],
    'urls' => ['license'],
    'nested' => [
        'creator' => $organization,
        'funder' => $organization,
        'hasPart' => $part,
        'isPartOf' => $part,
        'distribution' => [
            'types' => ['DataDownload'],
            'required' => ['contentUrl'],
            'recommended' => ['encodingFormat'],
            'urls' => ['contentUrl'],
        ],
    ],
];
