<?php

declare(strict_types=1);

// The price an offer is sold at: "price", or a specification that is neither a list price (priceType) nor a member
// price (validForMemberTier).
return [
    'if' => ['path' => 'price', 'present' => false],
    'then' => ['conditional' => [[
        'if' => [
            'path' => 'priceSpecification',
            'lacksItem' => ['with' => ['price'], 'without' => ['priceType', 'validForMemberTier']],
        ],
        'then' => ['required' => ['price']],
    ]]],
];
