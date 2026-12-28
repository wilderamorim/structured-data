<?php

declare(strict_types=1);

/** @var array<string, mixed> $course */
$course = require __DIR__ . '/shared/course.php';

return [
    'types' => ['Course'],
    'source' => 'https://developers.google.com/search/docs/appearance/structured-data/course',
    'checked' => '2026-12-28',
] + $course;
