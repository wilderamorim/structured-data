<?php

declare(strict_types=1);

// A return shipping amount belongs to "ReturnShippingFees" only: needed with it, not allowed without it.
$fees = static function (string $property, string $amount): array {
    $values = static fn(string ...$names): array => array_merge(...array_map(
        static fn(string $name): array => ['https://schema.org/' . $name, 'http://schema.org/' . $name, $name],
        $names,
    ));

    return [
        ['if' => ['path' => $property, 'equals' => $values('ReturnShippingFees')], 'then' => ['required' => [$amount]]],
        ['if' => ['path' => $property, 'present' => false], 'then' => ['forbidden' => [$amount]]],
        [
            'if' => ['path' => $property, 'equals' => $values('FreeReturn', 'ReturnFeesCustomerResponsibility')],
            'then' => ['forbidden' => [$amount]],
        ],
    ];
};

return [
    ...$fees('returnFees', 'returnShippingFeesAmount'),
    ...$fees('customerRemorseReturnFees', 'customerRemorseReturnShippingFeesAmount'),
    ...$fees('itemDefectReturnFees', 'itemDefectReturnShippingFeesAmount'),
];
