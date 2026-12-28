<?php

use ElePHPant\StructuredData\StructuredData;

$variant = static fn(string $sku, string $color, int $size, float $price) => StructuredData::product()
    ->url("https://example.com/shoes/runner-one?color={$color}&size={$size}")
    ->name("Runner One, {$color}, {$size}")
    ->sku($sku)
    ->image("https://example.com/images/runner-one-{$color}.jpg")
    ->color($color)
    ->size((string) $size)
    ->offer($price, 'BRL', 'InStock');

$group = StructuredData::productGroup()
    ->url('https://example.com/shoes/runner-one')
    ->productGroupID('RUN-ONE')
    ->name('Runner One')
    ->description('A light shoe for daily training.')
    ->brand('Example')
    ->variesBy('color', 'size')
    ->variant(
        $variant('RUN-ONE-B-41', 'blue', 41, 399.90),
        $variant('RUN-ONE-G-42', 'green', 42, 419.90),
    );

echo $group;
