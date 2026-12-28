<?php

use ElePHPant\StructuredData\StructuredData;

$page = StructuredData::speakable()
    ->url('https://example.com/news/new-bridge')
    ->name('City opens a new bridge over the river')
    ->cssSelector('.headline', '.summary');

echo $page;
