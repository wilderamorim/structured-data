<?php

use ElePHPant\StructuredData\StructuredData;

$app = StructuredData::softwareApp()
    ->url('https://example.com/app')
    ->type('MobileApplication')
    ->name('Pace')
    ->applicationCategory('SportsApplication')
    ->operatingSystem('Android 14', 'iOS 18')
    ->offer(0, 'BRL')
    ->aggregateRating(4.7, ratingCount: 2150, best: 5, worst: 1);

echo $app;
