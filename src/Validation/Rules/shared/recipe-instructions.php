<?php

declare(strict_types=1);

// HowToStep and HowToSection of a recipe: https://developers.google.com/search/docs/appearance/structured-data/recipe
/** @var array<string, mixed> $video */
$video = require __DIR__ . '/video.php';

$step = [
    'types' => ['HowToStep'],
    // Instructions may also be plain text.
    'allowText' => true,
    'oneOf' => [['text', 'itemListElement']],
    'recommended' => ['name', 'image', 'url'],
    'urls' => ['url'],
    'nested' => [
        // HowToDirection and HowToTip.
        'itemListElement' => ['required' => ['text']],
        'video' => [
            ['types' => ['VideoObject']] + $video,
            ['types' => ['Clip'], 'required' => ['name', 'startOffset', 'url'], 'numbers' => ['startOffset', 'endOffset']],
        ],
    ],
];

$section = [
    'types' => ['HowToSection'],
    'required' => ['name', 'itemListElement'],
    'nested' => ['itemListElement' => [$step]],
];

// Sections may hold sections; three levels are checked.
$inner = $section;
$inner['nested']['itemListElement'][] = $section;
$section['nested']['itemListElement'][] = $inner;

return [$step, $section];
