<?php

declare(strict_types=1);

// Review nested in the item it reviews: https://developers.google.com/search/docs/appearance/structured-data/review-snippet
return [
    'required' => ['author', 'reviewRating'],
    'recommended' => ['datePublished'],
    'dates' => ['datePublished'],
    // "This field must be shorter than 100 characters."
    'patterns' => ['author.name' => '~^.{1,99}$~Dsu'],
    'nested' => [
        'author' => ['required' => ['name']],
        'reviewRating' => ['required' => ['ratingValue'], 'recommended' => ['bestRating', 'worstRating']],
    ],
];
