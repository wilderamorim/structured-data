<?php

use ElePHPant\StructuredData\StructuredData;

$page = StructuredData::qaPage()
    ->url('https://example.com/questions/118')
    ->question('How often should I replace running shoes?')
    ->text('I run 30 km a week and the sole still looks fine. When should I buy new ones?')
    ->author('Carlos Prado', 'https://example.com/users/carlos')
    ->datePublished('2026-11-02T10:12:00-03:00')
    ->answerCount(2)
    ->upvoteCount(14)
    ->acceptedAnswer(
        'Most shoes last between 500 and 800 km. At 30 km a week, that is four to six months.',
        upvotes: 31,
        url: 'https://example.com/questions/118#answer-1',
        datePublished: '2026-11-02T11:40:00-03:00',
        author: 'Ann Lee',
        authorUrl: 'https://example.com/users/ann',
    )
    ->suggestedAnswer(
        'I change mine when my knees start to hurt.',
        upvotes: 2,
        url: 'https://example.com/questions/118#answer-2',
        datePublished: '2026-11-03T08:05:00-03:00',
        author: 'Rui Matos',
        authorUrl: 'https://example.com/users/rui',
    );

echo $page;
