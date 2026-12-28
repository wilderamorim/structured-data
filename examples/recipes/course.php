<?php

use ElePHPant\StructuredData\StructuredData;

$course = StructuredData::course()
    ->url('https://example.com/courses/first-5k')
    ->name('Your first 5K')
    ->description('Eight weeks of training for people who have never run.')
    ->provider('Example Academy', sameAs: 'https://example.com/');

echo $course;
