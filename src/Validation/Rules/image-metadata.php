<?php

declare(strict_types=1);

return [
    'types' => ['ImageObject'],
    'source' => 'https://developers.google.com/search/docs/appearance/structured-data/image-license-metadata',
    'checked' => '2026-12-28',
    // A logo or thumbnail is an ImageObject too: only one with licensing metadata is judged by itself.
    'when' => [['path' => ['creator', 'creditText', 'copyrightNotice', 'license'], 'present' => true]],
    // "url" is accepted when there is no "contentUrl".
    'oneOf' => [['contentUrl', 'url'], ['creator', 'creditText', 'copyrightNotice', 'license']],
    'recommended' => ['acquireLicensePage', 'creator', 'creditText', 'copyrightNotice', 'license'],
    'urls' => ['contentUrl', 'license', 'acquireLicensePage'],
    'nested' => [
        'creator' => ['recommended' => ['name']],
    ],
];
