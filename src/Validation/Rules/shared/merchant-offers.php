<?php

declare(strict_types=1);

// offers of a merchant listing: https://developers.google.com/search/docs/appearance/structured-data/merchant-listing
/** @var array<string, string> $values */
$values = require __DIR__ . '/offer-values.php';

return [
    [
        'types' => ['Offer'],
        'oneOf' => [['price', 'priceSpecification.price']],
        'recommended' => [
            'availability', 'hasMerchantReturnPolicy', 'itemCondition', 'priceValidUntil', 'shippingDetails', 'url',
            'validFrom', 'validThrough',
        ],
        'dates' => ['priceValidUntil', 'validFrom', 'validThrough'],
        'patterns' => [
            'availability' => $values['availability'],
            'itemCondition' => $values['itemCondition'],
            'priceCurrency' => '~^[A-Z]{3}$~D',
        ],
        // "Merchant listing experiences require a price greater than zero."
        'greaterThan' => ['price' => 0],
        'conditional' => [
            ['if' => ['path' => 'price', 'present' => true], 'then' => ['required' => ['priceCurrency']]],
        ],
        'nested' => [
            'priceSpecification' => [
                'patterns' => ['priceCurrency' => '~^[A-Z]{3}$~D'],
                'greaterThan' => ['price' => 0],
                'dates' => ['validFrom', 'validThrough'],
                'conditional' => [
                    // A specification may only give the points a member earns.
                    ['if' => ['path' => 'membershipPointsEarned', 'present' => false], 'then' => ['required' => ['price']]],
                    ['if' => ['path' => 'price', 'present' => true], 'then' => ['required' => ['priceCurrency']]],
                    [
                        'if' => ['path' => 'membershipPointsEarned', 'present' => true],
                        'then' => ['required' => ['validForMemberTier']],
                    ],
                ],
                'nested' => [
                    'referenceQuantity' => [
                        'required' => ['value', 'unitCode'],
                        'recommended' => ['valueReference'],
                        'nested' => ['valueReference' => ['required' => ['value', 'unitCode']]],
                    ],
                ],
            ],
            'hasMerchantReturnPolicy' => require __DIR__ . '/offer-return-policy.php',
            'shippingDetails' => require __DIR__ . '/offer-shipping.php',
        ],
    ],
    // Only an Offer will do: the merchant has to be the seller.
    ['types' => ['AggregateOffer'], 'required' => ['price', 'priceCurrency']],
];
