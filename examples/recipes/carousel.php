<?php

use ElePHPant\StructuredData\StructuredData;

// A summary page: each recipe has a page of its own, with its own markup.
$list = StructuredData::carousel()->items(
    'https://example.com/recipes/carrot-cake',
    'https://example.com/recipes/corn-bread',
    'https://example.com/recipes/coconut-pudding',
);

echo $list;
