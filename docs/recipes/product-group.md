---
description: "A product sold in more than one size, color or material. The group says what they share, and each variant says what is its own."
---

# Product with variants

A product sold in more than one size, color or material. The group says what they share, and each variant says what is
its own.

## Example

<<< ../../examples/recipes/product-group.php

## The JSON it produces

<<< ../parts/json/product-group.json

## What Google does with it

Google understands that the variants are the same product and can show the options. The features are the same as for a
[product](./product).

## Good to know

- Each variant needs its own `sku()` or barcode number.
- When each variant has its own page, describe the one of the page and give only the address of the others:
  `->variant($current, 'https://example.com/shoes/runner-one-green')`.
- Call `merchantListing()` to check each variant with the stricter rules.

## Properties

`validate()` checks these. "Required" is what Google needs for the feature. "Recommended" can be left out. The rules of
a property inside another one, such as `offers.price`, count only when the outer one is there.

### The group

<!--@include: ../parts/en/rules/product-group.md-->

### When the variants are sold on the page

<!--@include: ../parts/en/rules/product-group-merchant-listing.md-->

## Methods

The methods of `StructuredData::productGroup()`. Empty values are left out, and [How recipes work](../guide/recipes)
explains the rest. For any other property of schema.org, use `with()`.

<!--@include: ../parts/en/methods/product-group.md-->

## Official pages

- [Google documentation](https://developers.google.com/search/docs/appearance/structured-data/product-variants)
- [`ProductGroup` on schema.org](https://schema.org/ProductGroup)
