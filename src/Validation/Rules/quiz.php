<?php

declare(strict_types=1);

return [
    'types' => ['Quiz'],
    'source' => 'https://developers.google.com/search/docs/appearance/structured-data/education-qa',
    'checked' => '2026-12-28',
    'notice' => 'The education Q&A carousel is only shown for education searches, in English, Portuguese and Vietnamese, and in Spanish in Mexico.',
    'required' => ['hasPart'],
    'recommended' => ['about.name', 'educationalAlignment'],
    'nested' => [
        'hasPart' => [
            'types' => ['Question'],
            'required' => ['acceptedAnswer', 'eduQuestionType', 'text'],
            'patterns' => ['eduQuestionType' => '~^Flashcard$~D'],
            // "There must only be one acceptedAnswer property per Question type."
            // Practice problems are quizzes too, and may have several.
            'conditional' => [[
                'if' => ['path' => 'eduQuestionType', 'equals' => 'Flashcard'],
                'then' => ['maxItems' => ['acceptedAnswer' => 1]],
            ], [
                'if' => ['path' => 'acceptedAnswer', 'lacksType' => 'Answer'],
                'then' => ['patterns' => ['acceptedAnswer.@type' => '~^Answer$~D']],
            ]],
            'nested' => ['acceptedAnswer' => ['required' => ['text']]],
        ],
        'educationalAlignment' => ['recommended' => ['alignmentType', 'targetName']],
    ],
];
