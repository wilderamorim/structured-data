<?php

declare(strict_types=1);

// The group when its variants are sold on the site: each one also follows the merchant listing rules.
/** @var array<string, mixed> $group */
$group = require __DIR__ . '/shared/product-group.php';
/** @var array{conditional: list<mixed>} $variant */
$variant = require __DIR__ . '/shared/variant.php';
/** @var array{patterns: array<string, string>, nested: array<string, mixed>} $merchant */
$merchant = require __DIR__ . '/shared/merchant-product.php';

return $group + [
    'nested' => [
        'brand' => ['recommended' => ['name']],
        'aggregateRating' => require __DIR__ . '/shared/aggregate-rating.php',
        'review' => require __DIR__ . '/shared/product-review.php',
        'hasVariant' => [
            'oneOf' => [['name', 'url']],
            'patterns' => $merchant['patterns'],
            'conditional' => [
                ...$variant['conditional'],
                ['if' => ['path' => 'name', 'present' => true], 'then' => ['required' => ['image', 'offers']]],
            ],
            'nested' => $merchant['nested'],
        ],
    ],
];
