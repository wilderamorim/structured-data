<?php

declare(strict_types=1);

/** @var array<string, mixed> $rules */
$rules = require __DIR__ . '/shared/shipping-service.php';

return [
    'types' => ['ShippingService'],
    'source' => 'https://developers.google.com/search/docs/appearance/structured-data/shipping-policy',
    'checked' => '2026-12-28',
] + $rules;
