<?php

use ElePHPant\StructuredData\StructuredData;

$video = StructuredData::video()
    ->url('https://example.com/videos/tie-running-shoes')
    ->name('How to tie running shoes')
    ->description('Two knots that do not come loose.')
    ->thumbnailUrl('https://example.com/images/knots-16x9.jpg')
    ->uploadDate('2026-10-12T09:00:00-03:00')
    ->duration(154) // seconds
    ->contentUrl('https://example.com/videos/knots.mp4')
    ->interactionStatistic('WatchAction', 5647)
    ->clip('The simple knot', 10, 'https://example.com/videos/tie-running-shoes?t=10', 60)
    ->clip('The runner knot', 61, 'https://example.com/videos/tie-running-shoes?t=61', 150);

echo $video;
