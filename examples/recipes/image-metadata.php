<?php

use ElePHPant\StructuredData\StructuredData;

$image = StructuredData::imageMetadata()
    ->contentUrl('https://example.com/photos/sunset.jpg')
    ->license('https://example.com/photo-license')
    ->acquireLicensePage('https://example.com/photos/sunset#buy')
    ->creditText('Ann Lee / Example Magazine')
    ->copyrightNotice('2026 Example Magazine')
    ->creator('Ann Lee', 'https://example.com/authors/ann-lee');

echo $image;
