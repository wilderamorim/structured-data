---
description: "A place that serves food. It is a local business with a menu, a cuisine and reservations."
---

# Restaurant

A place that serves food. It is a [local business](./local-business) with a menu, a cuisine and reservations.

## Example

<<< ../../examples/recipes/restaurant.php

## The JSON it produces

<<< ../parts/json/restaurant.json

## What Google does with it

The same as for a local business. There is also a carousel of restaurants, which Google limits to some providers.

## Good to know

- For a bar or a cafe, use `type('BarOrPub')` or `type('CafeOrCoffeeShop')`.
- Hours that pass midnight stay in one call: from `18:00` to `01:00`.
- For holidays, use `closedOn()` with the first and the last day.

## Properties

`validate()` checks these. "Required" is what Google needs for the feature. "Recommended" can be left out. The rules of
a property inside another one, such as `offers.price`, count only when the outer one is there.

### The restaurant

<!--@include: ../parts/en/rules/food-establishment.md-->

### In a restaurant carousel

<!--@include: ../parts/en/rules/restaurant-carousel.md-->

## Methods

The methods of `StructuredData::restaurant()`. Empty values are left out, and [How recipes work](../guide/recipes)
explains the rest. For any other property of schema.org, use `with()`.

<!--@include: ../parts/en/methods/restaurant.md-->

## Official pages

- [Google documentation](https://developers.google.com/search/docs/appearance/structured-data/local-business)
- [`Restaurant` on schema.org](https://schema.org/Restaurant)
