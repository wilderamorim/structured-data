<?php

use ElePHPant\StructuredData\StructuredData;

$policy = StructuredData::merchantReturnPolicy()
    ->applicableCountry('BR')
    ->returnPolicyCountry('BR')
    ->returnWindow(30)
    ->returnMethod('ReturnByMail', 'ReturnInStore')
    ->returnFees('FreeReturn')
    ->refundType('FullRefund')
    ->merchantReturnLink('https://example.com/returns');

// Google reads the policy inside the organization of the store.
echo StructuredData::organization()
    ->url('https://example.com/')
    ->name('Example Store')
    ->merchantReturnPolicy($policy);
