<?php

use ElePHPant\StructuredData\StructuredData;

$rating = StructuredData::aggregateRating()
    ->itemReviewed('Cantina da Praça', 'Restaurant', 'https://example.com/images/cantina.jpg')
    ->ratingValue(4.4)
    ->ratingCount(132)
    ->bestRating(5)
    ->worstRating(1);

echo $rating;
