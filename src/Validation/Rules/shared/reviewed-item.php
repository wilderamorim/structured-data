<?php

declare(strict_types=1);

// What a review or a rating on its own may be about: https://developers.google.com/search/docs/appearance/structured-data/review-snippet
$types = [
    'Book', 'Course', 'CreativeWorkSeason', 'CreativeWorkSeries', 'Episode', 'Event', 'Game', 'HowTo', 'LocalBusiness',
    'MediaObject', 'Movie', 'MusicPlaylist', 'MusicRecording', 'Organization', 'Product', 'Recipe', 'SoftwareApplication',
];

return [
    'if' => ['path' => 'itemReviewed', 'lacksType' => $types],
    'then' => ['patterns' => ['itemReviewed.@type' => '~^(' . implode('|', $types) . ')$~D']],
];
