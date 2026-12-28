<?php

declare(strict_types=1);

// A VideoObject: https://developers.google.com/search/docs/appearance/structured-data/video
/** @var string $duration */
$duration = require __DIR__ . '/duration.php';

$seek = '~^https?://\S*\{seek_to_second_number\}\S*$~D';

return [
    'required' => ['name', 'thumbnailUrl', 'uploadDate'],
    'recommended' => ['description', 'duration', 'interactionStatistic'],
    // "If contentUrl isn't available, provide embedUrl as an alternative."
    'recommendedOneOf' => [['contentUrl', 'embedUrl'], ['creator', 'author']],
    'dates' => ['uploadDate', 'expires'],
    'urls' => ['thumbnailUrl', 'contentUrl', 'embedUrl'],
    'patterns' => ['duration' => $duration],
    'nested' => [
        'creator' => ['oneOf' => [['name', 'alternateName']], 'recommended' => ['url']],
        'author' => ['oneOf' => [['name', 'alternateName']], 'recommended' => ['url']],
        'interactionStatistic' => [
            'recommended' => ['interactionType', 'userInteractionCount'],
            'numbers' => ['userInteractionCount'],
        ],
        // The LIVE badge.
        'publication' => [
            'types' => ['BroadcastEvent'],
            'required' => ['isLiveBroadcast', 'startDate'],
            // "endDate" is only required once the stream is over, which the data does not say.
            'recommended' => ['endDate'],
            'dates' => ['startDate', 'endDate'],
        ],
        // Key moments.
        'hasPart' => [
            'types' => ['Clip'],
            'required' => ['name', 'startOffset', 'url'],
            'recommended' => ['endOffset'],
            'numbers' => ['startOffset', 'endOffset'],
            'urls' => ['url'],
        ],
        'potentialAction' => [
            'types' => ['SeekToAction'],
            'required' => ['target', 'startOffset-input'],
            // A warning: the same may be written as a PropertyValueSpecification.
            'recommendedPatterns' => ['startOffset-input' => '~^required name=seek_to_second_number$~D'],
            'conditional' => [
                ['if' => ['path' => 'target', 'lacksType' => 'EntryPoint'], 'then' => ['patterns' => ['target' => $seek]]],
                ['if' => ['path' => 'target', 'type' => 'EntryPoint'], 'then' => ['patterns' => ['target.urlTemplate' => $seek]]],
            ],
        ],
    ],
];
