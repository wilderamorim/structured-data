<?php

use ElePHPant\StructuredData\StructuredData;

$person = StructuredData::person()
    ->url('https://example.com/authors/ann-lee')
    ->name('Ann Lee')
    ->jobTitle('Running coach')
    ->image('https://example.com/images/ann-lee.jpg')
    ->worksFor('Example Magazine', 'https://example.com/')
    ->sameAs('https://www.instagram.com/annlee');

echo $person;
