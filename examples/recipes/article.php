<?php

use ElePHPant\StructuredData\StructuredData;

$page = StructuredData::article()
    ->url('https://example.com/guides/choose-running-shoes')
    ->headline('How to choose running shoes')
    ->description('What to look at before you buy: foot type, cushioning and where you run.')
    ->image('https://example.com/images/shoes-16x9.jpg', 'https://example.com/images/shoes-1x1.jpg')
    ->datePublished('2026-11-03T09:00:00-03:00')
    ->dateModified('2026-12-01T14:30:00-03:00')
    ->author(name: 'Ann Lee', url: 'https://example.com/authors/ann-lee', jobTitle: 'Running coach')
    ->publisher(name: 'Example Magazine', url: 'https://example.com/', logo: 'https://example.com/logo.png');

echo $page;
