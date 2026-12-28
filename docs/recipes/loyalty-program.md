---
description: "The program of the store for members, with its levels and what each one gives."
---

# Loyalty program

The program of the store for members, with its levels and what each one gives.

## Example

<<< ../../examples/recipes/loyalty-program.php

## The JSON it produces

<<< ../parts/json/loyalty-program.json

## What Google does with it

Google can show member prices and points next to the products. The feature exists in Australia, Brazil, Canada,
France, Germany, Mexico, the United Kingdom and the United States.

## Good to know

- Google reads two benefits: points (`TierBenefitLoyaltyPoints`) and lower prices (`TierBenefitLoyaltyPrice`).
- Give a level an `id` when a product needs to point to it. The member price goes in the `priceSpecification` argument
  of `offer()`, built with `Commerce::priceSpecification()`.

## Properties

`validate()` checks these. "Required" is what Google needs for the feature. "Recommended" can be left out. The rules of
a property inside another one, such as `offers.price`, count only when the outer one is there.

<!--@include: ../parts/en/rules/loyalty-program.md-->

## Methods

The methods of `StructuredData::loyaltyProgram()`. Empty values are left out, and [How recipes work](../guide/recipes)
explains the rest. For any other property of schema.org, use `with()`.

<!--@include: ../parts/en/methods/loyalty-program.md-->

## Official pages

- [Google documentation](https://developers.google.com/search/docs/appearance/structured-data/loyalty-program)
- [`MemberProgram` on schema.org](https://schema.org/MemberProgram)
