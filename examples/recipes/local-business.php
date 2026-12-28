<?php

use ElePHPant\StructuredData\StructuredData;

$clinic = StructuredData::localBusiness()
    ->type('Dentist')
    ->url('https://example.com/clinic')
    ->name('Sorriso Dental Clinic')
    ->image('https://example.com/images/clinic.jpg')
    ->telephone('+55-11-5550-0130')
    ->address('Rua das Flores, 25', 'São Paulo', 'SP', '01001-000', 'BR')
    ->geo(-23.55052, -46.63331)
    ->priceRange('$$')
    ->openingHours(['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'], '08:00', '18:00')
    ->openingHours('Saturday', '08:00', '12:00');

echo $clinic;
