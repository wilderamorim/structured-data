<?php

use ElePHPant\StructuredData\StructuredData;

$page = StructuredData::blogPost()
    ->url('https://example.com/blog/first-marathon')
    ->headline('What I learned from my first marathon')
    ->description('Five months of training, one bad pair of socks and the finish line.')
    ->image('https://example.com/images/marathon.jpg')
    ->datePublished('2026-12-10')
    ->dateModified('2026-12-12')
    ->author(name: 'Ann Lee', url: 'https://example.com/authors/ann-lee')
    ->publisher(
        StructuredData::organization()
            ->name('Example Magazine')
            ->url('https://example.com/')
            ->logo('https://example.com/logo.png'),
    )
    ->breadcrumb([
        'Home' => 'https://example.com/',
        'Blog' => 'https://example.com/blog',
        'What I learned from my first marathon' => null,
    ]);

echo $page;
