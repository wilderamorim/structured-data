<?php

use ElePHPant\StructuredData\StructuredData;

$guide = StructuredData::howTo()
    ->name('How to clean running shoes')
    ->totalTime(30) // minutes
    ->supply('Mild soap', 'Water')
    ->tool('Soft brush')
    ->step('Take out the laces and the insoles.', 'Take apart')
    ->step('Brush with soap and cold water.', 'Wash')
    ->step('Let them dry in the shade.', 'Dry');

echo $guide;
