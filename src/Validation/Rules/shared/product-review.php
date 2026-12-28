<?php

declare(strict_types=1);

// A review of a product: a rating, or the pros and cons of an editorial review.
/** @var array{nested: array<string, mixed>, patterns: array<string, string>} $review */
$review = require __DIR__ . '/review.php';

// "At least two statements about the product in any combination": two in one list when the other is not there.
$twoStatements = static fn(string $absent, string $other): array => [
    'if' => ['path' => $absent, 'present' => false],
    'then' => ['minItems' => [$other . '.itemListElement' => 2]],
];

return [
    'required' => ['author'],
    'oneOf' => [['reviewRating', 'positiveNotes', 'negativeNotes']],
    'recommended' => ['datePublished'],
    'dates' => ['datePublished'],
    'patterns' => $review['patterns'],
    'conditional' => [
        $twoStatements('positiveNotes', 'negativeNotes'),
        $twoStatements('negativeNotes', 'positiveNotes'),
    ],
    'nested' => $review['nested'] + [
        'positiveNotes' => require __DIR__ . '/pros-cons.php',
        'negativeNotes' => require __DIR__ . '/pros-cons.php',
    ],
];
