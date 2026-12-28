<?php

declare(strict_types=1);

// Posts and comments: https://developers.google.com/search/docs/appearance/structured-data/discussion-forum
$source = '~^(https?://schema\.org/)?(TrainedAlgorithmicMedia|AlgorithmicMedia)DigitalSource$~D';

$author = ['allowText' => false, 'required' => ['name'], 'recommended' => ['url']];

$counter = ['required' => ['interactionType', 'userInteractionCount'], 'numbers' => ['userInteractionCount']];

$comment = [
    'required' => ['author', 'datePublished'],
    // A deleted comment stays in the thread without its content.
    'conditional' => [[
        'if' => ['path' => 'creativeWorkStatus', 'lacks' => 'Deleted'],
        'then' => ['oneOf' => [['text', 'image', 'video']]],
    ]],
    'dates' => ['datePublished', 'dateModified'],
    'urls' => ['url'],
    'numbers' => ['commentCount'],
    'recommendedPatterns' => ['digitalSourceType' => $source, 'creativeWorkStatus' => '~^Deleted$~D'],
    'nested' => ['author' => $author, 'interactionStatistic' => $counter],
];

// Replies may have replies; three levels are checked.
$thread = $comment;

for ($level = 0; $level < 2; $level++) {
    $thread = array_replace_recursive($comment, ['nested' => ['comment' => $thread]]);
}

return [
    'required' => ['author', 'datePublished'],
    // Not needed on pages that only point to a post on another page, which then has its "url".
    'oneOf' => [['text', 'image', 'video', 'url']],
    'recommendedOneOf' => [['text', 'image', 'video']],
    'recommended' => ['url'],
    'dates' => ['datePublished', 'dateModified'],
    'urls' => ['url'],
    'numbers' => ['commentCount'],
    'recommendedPatterns' => ['digitalSourceType' => $source, 'creativeWorkStatus' => '~^Deleted$~D'],
    'nested' => ['author' => $author, 'interactionStatistic' => $counter, 'comment' => $thread],
];
