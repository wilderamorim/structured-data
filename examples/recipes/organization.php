<?php

use ElePHPant\StructuredData\StructuredData;

$organization = StructuredData::organization()
    ->url('https://example.com/')
    ->name('Example Store')
    ->legalName('Example Store Ltda.')
    ->logo('https://example.com/logo.png')
    ->description('Running shoes and accessories.')
    ->email('hello@example.com')
    ->telephone('+55-11-5550-0100')
    ->address('Av. Paulista, 1000', 'São Paulo', 'SP', '01310-100', 'BR')
    ->contactPoint('+55-11-5550-0101', 'support@example.com', 'customer support')
    ->foundingDate('2015-03-01')
    ->numberOfEmployees(minValue: 10, maxValue: 50)
    ->sameAs('https://www.instagram.com/example', 'https://www.linkedin.com/company/example');

echo $organization;
