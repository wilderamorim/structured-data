<?php

use ElePHPant\StructuredData\StructuredData;

$product = StructuredData::product()
    ->url('https://example.com/shoes/runner-one')
    ->name('Runner One')
    ->description('A light shoe for daily training.')
    ->image('https://example.com/images/runner-one.jpg')
    ->brand('Example')
    ->sku('RUN-ONE-42')
    ->gtin13('7891234567895')
    ->offer(
        price: 399.90,
        priceCurrency: 'BRL',
        availability: 'InStock',
        url: 'https://example.com/shoes/runner-one',
        priceValidUntil: '2027-01-31',
        itemCondition: 'NewCondition',
        shipping: [
            'rate' => 19.90, 'currency' => 'BRL', 'addressCountry' => 'BR',
            'minHandlingDays' => 0, 'maxHandlingDays' => 1, 'minTransitDays' => 2, 'maxTransitDays' => 6,
        ],
        returns: [
            'applicableCountry' => 'BR', 'returnWindow' => 30,
            'returnMethod' => 'ReturnByMail', 'returnFees' => 'FreeReturn',
        ],
    )
    ->aggregateRating(4.6, reviewCount: 89, bestRating: 5, worstRating: 1)
    ->review(5, 'Carlos Prado', reviewBody: 'Comfortable from the first run.', datePublished: '2026-11-20')
    // The product is bought on this page, so ask for the stricter rules.
    ->merchantListing();

echo $product;
