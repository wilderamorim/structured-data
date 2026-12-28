<?php

use ElePHPant\StructuredData\StructuredData;

$feed = StructuredData::bookFeed()
    ->dateModified('2026-12-28T06:00:00Z')
    ->book(
        id: 'https://example.com/books/the-long-run',
        name: 'The Long Run',
        url: 'https://example.com/books/the-long-run',
        author: 'Marina Couto',
        editions: [[
            'id' => 'https://example.com/books/the-long-run#paperback',
            'isbn' => '9787543321724',
            'format' => 'Paperback',
            'language' => 'en',
            'read' => [
                'url' => 'https://example.com/buy/9787543321724',
                'platforms' => ['DesktopWebPlatform', 'AndroidPlatform', 'IOSPlatform'],
                'offers' => [['category' => 'purchase', 'price' => 59.90, 'priceCurrency' => 'BRL', 'regions' => ['BR']]],
            ],
        ]],
    );

// A feed is a file you host and submit to Google, not a script element of a page.
echo $feed->toJson();
