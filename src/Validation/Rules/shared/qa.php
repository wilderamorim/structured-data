<?php

declare(strict_types=1);

// Answers and comments of a question page: https://developers.google.com/search/docs/appearance/structured-data/qapage
$source = '~^(https?://schema\.org/)?(TrainedAlgorithmicMedia|AlgorithmicMedia)DigitalSource$~D';

$author = ['allowText' => true, 'recommended' => ['name', 'url']];

$comment = [
    'required' => ['text'],
    'recommended' => ['author', 'datePublished'],
    'dates' => ['datePublished', 'dateModified'],
    'recommendedPatterns' => ['digitalSourceType' => $source],
    'nested' => ['author' => $author],
];
// Comments may be answered by comments; three levels are checked.
$thread = $comment;

for ($level = 0; $level < 2; $level++) {
    $thread = array_replace_recursive($comment, ['nested' => ['comment' => $thread]]);
}

$comment = $thread;

$answer = [
    'required' => ['text'],
    'recommended' => ['author', 'datePublished', 'url'],
    'dates' => ['datePublished', 'dateModified'],
    'urls' => ['url'],
    'numbers' => ['upvoteCount', 'commentCount'],
    'recommendedPatterns' => ['digitalSourceType' => $source],
    'nested' => ['author' => $author, 'comment' => $comment],
];

return ['author' => $author, 'comment' => $comment, 'answer' => $answer, 'source' => $source];
