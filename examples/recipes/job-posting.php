<?php

use ElePHPant\StructuredData\StructuredData;

$job = StructuredData::jobPosting()
    ->title('PHP developer')
    ->description('<p>You will build and maintain our online store.</p><ul><li>PHP 8</li><li>MySQL</li></ul>')
    ->identifier('JOB-118', 'Example Store')
    ->datePosted('2026-12-15')
    ->validThrough('2027-02-15T23:59:00-03:00')
    ->employmentType('FULL_TIME')
    ->hiringOrganization('Example Store', 'https://example.com/', 'https://example.com/logo.png')
    ->jobLocation('Av. Paulista, 1000', 'São Paulo', 'SP', '01310-100', 'BR')
    ->baseSalary(currency: 'BRL', unitText: 'MONTH', minValue: 7000, maxValue: 9500)
    ->directApply(true);

echo $job;
