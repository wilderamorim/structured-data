---
description: "How the store ships: how much it costs, how long it takes and where it delivers."
---

# Shipping policy

How the store ships: how much it costs, how long it takes and where it delivers.

## Example

<<< ../../examples/recipes/shipping-policy.php

## The JSON it produces

<<< ../parts/json/shipping-policy.json

## What Google does with it

Google can show the cost and the time next to the products of the store. Settings in Merchant Center or Search Console
win over the markup.

## Good to know

- Call `condition()` once for each case: one for each region or range of order value.
- `rate: 0` means free shipping. Without a rate, the cost is missing.
- When one product ships in another way, use the `shipping` argument of `offer()` on that [product](./product).

## Properties

`validate()` checks these. "Required" is what Google needs for the feature. "Recommended" can be left out. The rules of
a property inside another one, such as `offers.price`, count only when the outer one is there.

<!--@include: ../parts/en/rules/shipping-policy.md-->

## Methods

The methods of `StructuredData::shippingPolicy()`. Empty values are left out, and [How recipes work](../guide/recipes)
explains the rest. For any other property of schema.org, use `with()`.

<!--@include: ../parts/en/methods/shipping-policy.md-->

## Official pages

- [Google documentation](https://developers.google.com/search/docs/appearance/structured-data/shipping-policy)
- [`ShippingService` on schema.org](https://schema.org/ShippingService)
