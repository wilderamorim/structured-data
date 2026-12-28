<?php

declare(strict_types=1);

return [
    'types' => ['BreadcrumbList'],
    'source' => 'https://developers.google.com/search/docs/appearance/structured-data/breadcrumb',
    'checked' => '2026-12-28',
    'required' => ['itemListElement'],
    'minItems' => ['itemListElement' => 2],
    'urls' => ['itemListElement.item'],
    'nested' => [
        'itemListElement' => [
            'required' => ['position'],
            // The name may come from the item when it is a node; the current page needs no URL.
            'oneOf' => [['name', 'item.name']],
            'requiredExceptLast' => ['item'],
        ],
    ],
];
