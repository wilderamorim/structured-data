<?php

declare(strict_types=1);

return [
    'types' => ['Quiz'],
    'source' => 'https://developers.google.com/search/docs/appearance/structured-data/education-qa',
    'checked' => '2026-12-28',
    'notice' => 'The education Q&A carousel is only shown for education searches on desktop, in English, Portuguese and Vietnamese, and in Spanish in Mexico.',
    'required' => ['hasPart'],
    'recommended' => ['about.name', 'educationalAlignment'],
    'nested' => [
        'hasPart' => [
            'types' => ['Question'],
            'required' => ['acceptedAnswer', 'eduQuestionType', 'text'],
            'patterns' => ['eduQuestionType' => '~^Flashcard$~D'],
            'nested' => ['acceptedAnswer' => ['required' => ['text']]],
        ],
        'educationalAlignment' => ['recommended' => ['alignmentType', 'targetName']],
    ],
];
