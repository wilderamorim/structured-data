<?php

use ElePHPant\StructuredData\StructuredData;

$cards = StructuredData::quiz()
    ->name('Cell biology flashcards')
    ->about('Cell transport')
    ->educationalSubject('Biology')
    ->educationalLevel('Grade 7')
    ->flashcard('What moves water across a membrane?', 'Osmosis.')
    ->flashcard('What does active transport need?', 'Energy, usually from ATP.');

echo $cards;
