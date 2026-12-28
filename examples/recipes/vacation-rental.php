<?php

use ElePHPant\StructuredData\StructuredData;

$rental = StructuredData::vacationRental()
    ->url('https://example.com/stays/beach-house')
    ->identifier('house-204')
    ->name('Beach house for six')
    ->description('Three bedrooms, 200 meters from the sea.')
    ->additionalType('House')
    ->brand('example-stays')
    ->image(...array_map(static fn(int $n) => "https://example.com/images/house-{$n}.jpg", range(1, 8)))
    ->address('Rua da Praia, 40', 'Ubatuba', 'SP', '11680-000', 'BR')
    ->geo('-23.43389', '-45.07111')
    ->checkinTime('15:00:00-03:00')
    ->checkoutTime('11:00:00-03:00')
    ->knowsLanguage('pt-BR', 'en-US')
    ->roomType('EntirePlace')
    ->occupancy(6)
    ->bedrooms(3)
    ->bathrooms(2)
    ->rooms(6)
    ->floorSize(140, 'MTK')
    ->bed('Queen', 1)
    ->bed('Single', 4)
    ->amenity('wifi')
    ->amenity('petsAllowed', false)
    ->amenity('parkingType', 'Free')
    ->aggregateRating(4.8, reviewCount: 31, bestRating: 5, worstRating: 1)
    ->review(5, 'Carlos Prado', datePublished: '2026-10-02', reviewBody: 'Clean and close to everything.');

echo $rental;
