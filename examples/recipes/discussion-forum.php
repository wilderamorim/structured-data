<?php

use ElePHPant\StructuredData\StructuredData;

$post = StructuredData::discussionForum()
    ->url('https://example.com/forum/running-in-the-rain')
    ->headline('Do you run in the rain?')
    ->text('It has rained every morning this week. Do you go out anyway?')
    ->author('Rui Matos', 'https://example.com/users/rui')
    ->datePublished('2026-12-03T07:20:00-03:00')
    ->interactionStatistic('LikeAction', 12)
    ->comment(
        'Always. A cap keeps the water out of your eyes.',
        author: 'Ann Lee',
        datePublished: '2026-12-03T07:45:00-03:00',
        authorUrl: 'https://example.com/users/ann',
        replies: [[
            'text' => 'Buying one today, thanks.',
            'author' => 'Rui Matos',
            'authorUrl' => 'https://example.com/users/rui',
            'datePublished' => '2026-12-03T08:02:00-03:00',
        ]],
    );

echo $post;
