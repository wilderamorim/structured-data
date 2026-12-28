<?php

declare(strict_types=1);

/** @var array<string, mixed> $group */
$group = require __DIR__ . '/shared/product-group.php';

return $group + [
    'nested' => [
        'brand' => ['recommended' => ['name']],
        'aggregateRating' => require __DIR__ . '/shared/aggregate-rating.php',
        'review' => require __DIR__ . '/shared/product-review.php',
        'hasVariant' => require __DIR__ . '/shared/variant.php',
    ],
];
