<?php

use ElePHPant\StructuredData\StructuredData;

$review = StructuredData::review()
    ->itemReviewed('Cantina da Praça', 'Restaurant', 'https://example.com/images/cantina.jpg')
    ->rating(4, bestRating: 5, worstRating: 1)
    ->author('Ann Lee', 'https://example.com/authors/ann-lee')
    ->datePublished('2026-12-05')
    ->reviewBody('Good pasta, slow service on Saturdays.');

echo $review;
