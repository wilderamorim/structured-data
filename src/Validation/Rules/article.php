<?php

declare(strict_types=1);

return [
    'types' => ['Article'],
    'source' => 'https://developers.google.com/search/docs/appearance/structured-data/article',
    'checked' => '2026-12-28',
    'recommended' => ['author', 'dateModified', 'datePublished', 'headline', 'image'],
    'dates' => ['datePublished', 'dateModified'],
    'urls' => ['author.sameAs'],
    'nested' => [
        'author' => ['recommended' => ['name'], 'recommendedOneOf' => [['url', 'sameAs']]],
    ],
];
