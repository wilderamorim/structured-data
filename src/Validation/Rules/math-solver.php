<?php

declare(strict_types=1);

return [
    'types' => ['MathSolver'],
    'source' => 'https://developers.google.com/search/docs/appearance/structured-data/math-solvers',
    'checked' => '2026-12-28',
    'required' => ['learningResourceType', 'potentialAction', 'url', 'usageInfo'],
    'recommended' => ['inLanguage'],
    // The page writes the fixed value with both "Math solver" and "Math Solver".
    'patterns' => ['learningResourceType' => '~^math solver$~iD'],
    'urls' => ['usageInfo'],
    'nested' => [
        'potentialAction' => [
            'types' => ['SolveMathAction'],
            'required' => ['target', 'mathExpression-input'],
            'recommended' => ['eduQuestionType'],
            'conditional' => [[
                'if' => ['path' => 'target', 'lacksType' => 'EntryPoint'],
                'then' => ['recommendedPatterns' => ['target' => '~\{math_expression_string\}~']],
            ]],
        ],
    ],
];
