<?php

declare(strict_types=1);

/** @var array{author: array<string, mixed>, comment: array<string, mixed>, answer: array<string, mixed>, source: string} $qa */
$qa = require __DIR__ . '/shared/qa.php';

return [
    'types' => ['QAPage'],
    'source' => 'https://developers.google.com/search/docs/appearance/structured-data/qapage',
    'checked' => '2026-12-28',
    'required' => ['mainEntity'],
    'nested' => [
        'mainEntity' => [
            'types' => ['Question'],
            'required' => ['name', 'answerCount'],
            'recommended' => ['author', 'datePublished', 'text', 'upvoteCount'],
            'numbers' => ['upvoteCount', 'commentCount'],
            'wholeNumbers' => ['answerCount'],
            'dates' => ['datePublished', 'dateModified'],
            'recommendedPatterns' => ['digitalSourceType' => $qa['source']],
            // A question nobody answered yet says so with a count of 0.
            'conditional' => [[
                'if' => ['path' => 'answerCount', 'greaterThan' => 0],
                'then' => ['oneOf' => [['acceptedAnswer', 'suggestedAnswer']]],
            ]],
            'nested' => [
                'author' => $qa['author'],
                'comment' => $qa['comment'],
                'acceptedAnswer' => $qa['answer'],
                'suggestedAnswer' => $qa['answer'],
            ],
        ],
    ],
];
