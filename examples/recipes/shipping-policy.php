<?php

use ElePHPant\StructuredData\StructuredData;

$policy = StructuredData::shippingPolicy()
    ->name('Standard shipping')
    ->handlingTime(minDays: 0, maxDays: 1, businessDays: ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'])
    // Orders up to R$ 199.99 pay R$ 19.90.
    ->condition(addressCountry: 'BR', maxOrderValue: 199.99, currency: 'BRL', rate: 19.90, minTransitDays: 2, maxTransitDays: 6)
    // From R$ 200 shipping is free.
    ->condition(addressCountry: 'BR', minOrderValue: 200, currency: 'BRL', rate: 0, minTransitDays: 2, maxTransitDays: 6);

// Google reads the policy inside the organization of the store.
echo StructuredData::organization()
    ->url('https://example.com/')
    ->name('Example Store')
    ->shippingPolicy($policy);
