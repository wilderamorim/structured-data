<?php

declare(strict_types=1);

// Course: https://developers.google.com/search/docs/appearance/structured-data/course
return [
    'required' => ['description', 'name'],
    'recommended' => ['provider'],
    'nested' => [
        'provider' => ['allowText' => true, 'recommended' => ['name']],
    ],
];
