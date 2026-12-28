<?php

declare(strict_types=1);

/** @var array<string, mixed> $movie */
$movie = require __DIR__ . '/shared/movie.php';

return [
    'types' => ['Movie'],
    'source' => 'https://developers.google.com/search/docs/appearance/structured-data/movie',
    'checked' => '2026-12-28',
] + $movie;
