---
description: "The rules of the store for returns: how many days, by which means and who pays."
---

# Return policy

The rules of the store for returns: how many days, by which means and who pays.

## Example

<<< ../../examples/recipes/return-policy.php

## The JSON it produces

<<< ../parts/json/return-policy.json

## What Google does with it

Google can show the policy next to the products of the store and in the knowledge panel. If you also set it in
Merchant Center or Search Console, those settings win.

## Good to know

- Give it to the [organization](./organization), once. You do not need to repeat it in every product.
- When one product has other rules, use the `returns` argument of `offer()` on that [product](./product).
- If you prefer not to describe it, `merchantReturnLink()` with the address of your policy page is enough.

## Properties

`validate()` checks these. "Required" is what Google needs for the feature. "Recommended" can be left out. The rules of
a property inside another one, such as `offers.price`, count only when the outer one is there.

<!--@include: ../parts/en/rules/merchant-return-policy.md-->

## Methods

The methods of `StructuredData::merchantReturnPolicy()`. Empty values are left out, and [How recipes work](../guide/recipes)
explains the rest. For any other property of schema.org, use `with()`.

<!--@include: ../parts/en/methods/return-policy.md-->

## Official pages

- [Google documentation](https://developers.google.com/search/docs/appearance/structured-data/return-policy)
- [`MerchantReturnPolicy` on schema.org](https://schema.org/MerchantReturnPolicy)
