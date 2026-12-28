<?php

use ElePHPant\StructuredData\StructuredData;

$site = StructuredData::website()
    ->url('https://example.com/')
    ->name('Example Store')
    ->alternateName('Example', 'example.com')
    ->language('en-US');

echo $site;
