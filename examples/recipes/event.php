<?php

use ElePHPant\StructuredData\StructuredData;

$event = StructuredData::event()
    ->type('SportsEvent')
    ->url('https://example.com/events/night-run')
    ->name('Night Run 2027')
    ->description('Five kilometers through the old town.')
    ->image('https://example.com/images/night-run.jpg')
    ->startDate('2027-03-13T19:00:00-03:00')
    ->endDate('2027-03-13T22:00:00-03:00')
    ->eventStatus('EventScheduled')
    ->location('Parque Central', 'Rua do Parque, 100', 'São Paulo', 'SP', '01003-000', 'BR')
    ->organizer('Example Store', 'https://example.com/')
    ->performer('Banda Compasso', 'PerformingGroup')
    ->offer(
        price: 80,
        priceCurrency: 'BRL',
        availability: 'InStock',
        url: 'https://example.com/events/night-run/tickets',
        validFrom: '2026-12-01T10:00:00-03:00',
    );

echo $event;
