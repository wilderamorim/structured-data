<?php

use ElePHPant\StructuredData\StructuredData;

$trail = StructuredData::breadcrumb()->trail([
    'Home' => 'https://example.com/',
    'Shoes' => 'https://example.com/shoes',
    'Running shoes' => null, // the current page, which needs no address
]);

echo $trail;
