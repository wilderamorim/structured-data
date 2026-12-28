<?php

declare(strict_types=1);

/** @var array<string, mixed> $rules */
$rules = require __DIR__ . '/shared/return-policy.php';

return [
    'types' => ['MerchantReturnPolicy'],
    'source' => 'https://developers.google.com/search/docs/appearance/structured-data/return-policy',
    'checked' => '2026-12-28',
] + $rules;
