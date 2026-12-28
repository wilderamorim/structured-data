<?php

use ElePHPant\StructuredData\StructuredData;

$program = StructuredData::loyaltyProgram()
    ->url('https://example.com/club')
    ->name('Example Club')
    ->description('Points on every order and lower prices for Gold members.')
    ->tier('Silver', 'TierBenefitLoyaltyPoints', 'https://example.com/club/silver', points: 1, requirement: 'Free to join')
    ->tier(
        'Gold',
        ['TierBenefitLoyaltyPoints', 'TierBenefitLoyaltyPrice'],
        'https://example.com/club/gold',
        points: 2,
        requirement: 'Spend R$ 2,000 in a year',
        id: 'https://example.com/club#gold',
    );

// Google reads the program inside the organization of the store.
echo StructuredData::organization()
    ->url('https://example.com/')
    ->name('Example Store')
    ->loyaltyProgram($program);
