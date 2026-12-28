<?php

declare(strict_types=1);

// The search gallery, the list of what Google shows, has no service.
return [
    'types' => ['Service'],
    'source' => 'https://developers.google.com/search/docs/appearance/structured-data/search-gallery',
    'checked' => '2026-12-28',
    'notice' => 'Google has no rich result for a service: the markup describes the page but changes nothing in search results by itself.',
];
