<?php

declare(strict_types=1);

// The values the product pages accept, short or as schema.org URLs.
$term = static fn(string $values): string => '~^(https?://schema\.org/)?(' . $values . ')$~D';

return [
    'availability' => $term('BackOrder|Discontinued|InStock|InStoreOnly|LimitedAvailability|OnlineOnly|OutOfStock|PreOrder|PreSale|SoldOut'),
    'itemCondition' => $term('NewCondition|RefurbishedCondition|UsedCondition'),
];
