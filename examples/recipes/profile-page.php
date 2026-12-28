<?php

use ElePHPant\StructuredData\StructuredData;

$page = StructuredData::profilePage()
    ->url('https://example.com/authors/ann-lee')
    ->dateCreated('2024-02-10T10:00:00-03:00')
    ->dateModified('2026-12-01T18:20:00-03:00')
    ->mainEntity(
        StructuredData::person()
            ->name('Ann Lee')
            ->alternateName('annlee')
            ->identifier('4821')
            ->description('Running coach and writer.')
            ->image('https://example.com/images/ann-lee.jpg')
            ->sameAs('https://www.instagram.com/annlee')
            ->interactionStatistic('FollowAction', 1250)
            ->agentInteractionStatistic('WriteAction', 87),
    );

echo $page;
