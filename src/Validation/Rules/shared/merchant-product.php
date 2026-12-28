<?php

declare(strict_types=1);

// Parts of a merchant listing below the product: https://developers.google.com/search/docs/appearance/structured-data/merchant-listing
return [
    'patterns' => ['sku' => '~^\S+$~uD'],
    'nested' => [
        'offers' => require __DIR__ . '/merchant-offers.php',
        'review' => require __DIR__ . '/product-review.php',
        'aggregateRating' => require __DIR__ . '/aggregate-rating.php',
        'brand' => ['required' => ['name']],
        'audience' => ['recommended' => ['suggestedGender']],
        'size' => ['recommended' => ['name', 'sizeGroup', 'sizeSystem'], 'allowText' => true],
        'hasCertification' => [
            'required' => ['issuedBy', 'name'],
            'recommended' => ['certificationIdentification', 'certificationRating'],
            'nested' => [
                'issuedBy' => ['required' => ['name']],
                'certificationRating' => ['required' => ['ratingValue']],
            ],
            // The EU energy rating needs its scale; with an identification code the rating is ignored.
            'conditional' => [[
                'if' => ['path' => 'name', 'equals' => 'EPREL'],
                'then' => ['conditional' => [[
                    'if' => ['path' => 'certificationIdentification', 'present' => false],
                    'then' => ['nested' => ['certificationRating' => ['required' => ['bestRating', 'worstRating']]]],
                ]]],
            ]],
        ],
        'subjectOf' => ['types' => ['3DModel'], 'required' => ['encoding', 'encoding.contentUrl']],
    ],
];
