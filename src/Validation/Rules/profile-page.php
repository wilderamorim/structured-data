<?php

declare(strict_types=1);

return [
    'types' => ['ProfilePage'],
    'source' => 'https://developers.google.com/search/docs/appearance/structured-data/profile-page',
    'checked' => '2026-12-28',
    'required' => ['mainEntity'],
    'recommended' => ['dateCreated', 'dateModified'],
    'dates' => ['dateCreated', 'dateModified'],
    'conditional' => [[
        'if' => ['path' => 'mainEntity', 'lacksType' => ['Person', 'Organization']],
        'then' => ['patterns' => ['mainEntity.@type' => '~^(Person|Organization)$~D']],
    ]],
    'nested' => [
        'mainEntity' => [
            // "alternateName" fulfils the requirement when there is no name.
            'oneOf' => [['name', 'alternateName']],
            'recommended' => [
                'agentInteractionStatistic', 'alternateName', 'description', 'identifier', 'image',
                'interactionStatistic', 'sameAs',
            ],
        ],
    ],
];
