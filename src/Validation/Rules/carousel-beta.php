<?php

declare(strict_types=1);

$offers = [
    ['types' => ['Offer'], 'recommended' => ['price', 'priceCurrency'], 'numbers' => ['price']],
    [
        'types' => ['AggregateOffer'],
        'recommended' => ['lowPrice', 'highPrice', 'priceCurrency'],
        'numbers' => ['lowPrice', 'highPrice'],
    ],
];

$business = ['types' => ['LocalBusiness'], 'recommended' => ['priceRange']];

return [
    'types' => ['ItemList'],
    'unique' => ['itemListElement.item.url'],
    'source' => 'https://developers.google.com/search/docs/appearance/structured-data/carousels-beta',
    'checked' => '2026-12-28',
    'auto' => false,
    'notice' => 'The beta carousel is only shown in the European Economic Area, Türkiye and South Africa, for some queries.',
    'required' => ['itemListElement'],
    'minItems' => ['itemListElement' => 3],
    'nested' => [
        'itemListElement' => [
            'required' => ['item', 'position'],
            'wholeNumbers' => ['position'],
            'greaterThan' => ['position' => 0],
            // The page supports these types and their subtypes; they may be mixed.
            'conditional' => [[
                'if' => ['path' => 'item', 'lacksType' => ['LocalBusiness', 'Product', 'Event']],
                'then' => ['patterns' => ['item.@type' => '~^(LocalBusiness|Product|Event)$~D']],
            ]],
            'nested' => [
                'item' => [
                    [
                        'required' => ['image', 'name', 'url'],
                        'recommended' => ['aggregateRating.ratingValue'],
                        'recommendedOneOf' => [['aggregateRating.ratingCount', 'aggregateRating.reviewCount']],
                        'urls' => ['url'],
                    ],
                    $business,
                    ['types' => ['Restaurant'], 'recommended' => ['priceRange', 'servesCuisine']],
                    ['types' => ['Product'], 'recommended' => ['offers'], 'nested' => ['offers' => $offers]],
                    ['types' => ['Event'], 'recommended' => ['offers'], 'nested' => ['offers' => $offers]],
                ],
            ],
        ],
    ],
];
