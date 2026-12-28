<?php

declare(strict_types=1);

// positiveNotes and negativeNotes: https://developers.google.com/search/docs/appearance/structured-data/product-snippet
return [
    'required' => ['itemListElement'],
    'nested' => ['itemListElement' => ['required' => ['name'], 'recommended' => ['position']]],
];
