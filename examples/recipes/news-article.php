<?php

use ElePHPant\StructuredData\StructuredData;

$page = StructuredData::newsArticle()
    ->url('https://example.com/news/new-bridge')
    ->headline('City opens a new bridge over the river')
    ->image('https://example.com/images/bridge.jpg')
    ->datePublished('2026-12-20T08:00:00-03:00')
    ->dateModified('2026-12-20T11:15:00-03:00')
    ->author(name: 'Carlos Prado', url: 'https://example.com/authors/carlos-prado')
    ->publisher(name: 'Example News', url: 'https://example.com/')
    // Only subscribers see the element with the class "paywall".
    ->paywalled('.paywall');

echo $page;
