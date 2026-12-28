<?php

declare(strict_types=1);

// Values of returnPolicyCategory that mean a limited return window.
return [
    'finite' => [
        'https://schema.org/MerchantReturnFiniteReturnWindow',
        'http://schema.org/MerchantReturnFiniteReturnWindow',
        'MerchantReturnFiniteReturnWindow',
    ],
    'unlimited' => [
        'https://schema.org/MerchantReturnUnlimitedWindow',
        'http://schema.org/MerchantReturnUnlimitedWindow',
        'MerchantReturnUnlimitedWindow',
    ],
];
