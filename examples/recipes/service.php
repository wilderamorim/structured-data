<?php

use ElePHPant\StructuredData\StructuredData;

$service = StructuredData::service()
    ->url('https://example.com/services/shoe-repair')
    ->name('Running shoe repair')
    ->serviceType('Shoe repair')
    ->description('New soles and stitching in three business days.')
    ->provider('Example Store', 'https://example.com/')
    ->areaServed('São Paulo', 'Campinas')
    ->offer(price: 89.90, priceCurrency: 'BRL');

echo $service;
