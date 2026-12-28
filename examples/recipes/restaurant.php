<?php

use ElePHPant\StructuredData\StructuredData;

$restaurant = StructuredData::restaurant()
    ->url('https://example.com/cantina')
    ->name('Cantina da Praça')
    ->image('https://example.com/images/cantina.jpg')
    ->telephone('+55-11-5550-0140')
    ->address('Praça Central, 8', 'São Paulo', 'SP', '01002-000', 'BR')
    ->geo(-23.54901, -46.63402)
    ->servesCuisine('Italian')
    ->menu('https://example.com/cantina/menu')
    ->priceRange('R$ 40-90')
    ->acceptsReservations('https://example.com/cantina/book')
    // Closes after midnight: one set of hours is enough.
    ->openingHours(['Thursday', 'Friday', 'Saturday'], '18:00', '01:00')
    ->closedOn(validFrom: '2026-12-24', validThrough: '2026-12-26');

echo $restaurant;
