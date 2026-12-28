<?php

use ElePHPant\StructuredData\StructuredData;

$movie = StructuredData::movie()
    ->url('https://example.com/movies#the-long-run')
    ->name('The Long Run')
    ->image('https://example.com/images/the-long-run-6x9.jpg')
    ->dateCreated('2025-08-14')
    ->director('Marina Couto')
    ->aggregateRating(4.2, ratingCount: 340, bestRating: 5, worstRating: 1)
    ->review(4, 'Carlos Prado', bestRating: 5, worstRating: 1, datePublished: '2025-08-20');

echo $movie;
