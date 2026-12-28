<?php

declare(strict_types=1);

/** @var array<string, mixed> $video */
$video = require __DIR__ . '/shared/video.php';

return [
    'types' => ['VideoObject'],
    'source' => 'https://developers.google.com/search/docs/appearance/structured-data/video',
    'checked' => '2026-12-28',
] + $video;
