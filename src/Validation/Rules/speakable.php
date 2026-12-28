<?php

declare(strict_types=1);

return [
    'types' => ['WebPage', 'Article'],
    'source' => 'https://developers.google.com/search/docs/appearance/structured-data/speakable',
    'checked' => '2026-12-28',
    'additive' => true,
    'when' => [['path' => 'speakable', 'present' => true]],
    'notice' => 'Speakable is in beta: it works for users in the United States with Google Home devices set to English.',
    'required' => ['speakable'],
    'nested' => [
        'speakable' => [
            'types' => ['SpeakableSpecification'],
            'oneOf' => [['cssSelector', 'xPath']],
            // "Use either cssSelector or xPath; don't use both."
            'conditional' => [[
                'if' => ['path' => 'cssSelector', 'present' => true],
                'then' => ['forbidden' => ['xPath']],
            ]],
        ],
    ],
];
