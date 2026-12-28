<?php

declare(strict_types=1);

/** @var array<string, mixed> $course */
$course = require __DIR__ . '/shared/course.php';

return [
    'types' => ['ItemList'],
    'source' => 'https://developers.google.com/search/docs/appearance/structured-data/course',
    'checked' => '2026-12-28',
    // A list of courses cannot be told from another list by its own properties: it is asked for.
    'auto' => false,
    'notice' => 'The course list rich result is only shown in English.',
    'required' => ['itemListElement'],
    // "You must mark up at least three courses."
    'minItems' => ['itemListElement' => 3],
    'nested' => [
        'itemListElement' => [
            'required' => ['position'],
            'oneOf' => [['url', 'item']],
            'numbers' => ['position'],
            'urls' => ['url'],
            // Only courses. A second type next to Course is fine.
            'conditional' => [[
                'if' => ['path' => 'item', 'lacksType' => 'Course'],
                'then' => ['patterns' => ['item.@type' => '~^Course$~D']],
            ]],
            'nested' => [
                'item' => [
                    // What the carousel page asks of every item on an all-in-one page.
                    ['required' => ['name', 'url'], 'urls' => ['url']],
                    ['types' => ['Course']] + $course,
                ],
            ],
        ],
    ],
];
