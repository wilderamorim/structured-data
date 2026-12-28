<?php

declare(strict_types=1);

/** @var array<string, mixed> $rules */
$rules = require __DIR__ . '/shared/member-program.php';

return [
    'types' => ['MemberProgram'],
    'source' => 'https://developers.google.com/search/docs/appearance/structured-data/loyalty-program',
    'checked' => '2026-12-28',
] + $rules;
