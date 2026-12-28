<?php

use ElePHPant\StructuredData\StructuredData;

$rating = StructuredData::employerRating()
    ->itemReviewed('Example Store', 'https://example.com/')
    ->ratingValue(4.1)
    ->ratingCount(58)
    ->bestRating(5)
    ->worstRating(1);

echo $rating;
