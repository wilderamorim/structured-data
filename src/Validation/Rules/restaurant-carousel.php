<?php

declare(strict_types=1);

// Limited to some providers, so it only applies when asked for.
return [
    'types' => ['Restaurant'],
    'source' => 'https://developers.google.com/search/docs/appearance/structured-data/local-business',
    'checked' => '2026-12-28',
    'auto' => false,
    'required' => ['image', 'name'],
    'recommended' => ['address', 'servesCuisine'],
];
