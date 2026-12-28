<?php

use ElePHPant\StructuredData\StructuredData;

$list = StructuredData::courseList()
    ->course(
        name: 'Your first 5K',
        description: 'Eight weeks of training for people who have never run.',
        url: 'https://example.com/courses#first-5k',
        provider: 'Example Academy',
        providerSameAs: 'https://example.com/',
    )
    ->course(
        name: 'From 5K to 10K',
        description: 'Ten weeks to double the distance without injuries.',
        url: 'https://example.com/courses#5k-to-10k',
        provider: 'Example Academy',
        providerSameAs: 'https://example.com/',
    )
    ->course(
        name: 'Half marathon',
        description: 'A sixteen week plan for runners who already do 10K.',
        url: 'https://example.com/courses#half-marathon',
        provider: 'Example Academy',
        providerSameAs: 'https://example.com/',
    );

echo $list;
