---
description: "The average of many ratings of one thing, such as 4.4 stars from 132 people."
---

# Aggregate rating

The average of many ratings of one thing, such as 4.4 stars from 132 people.

## Example

<<< ../../examples/recipes/aggregate-rating.php

## The JSON it produces

<<< ../parts/json/aggregate-rating.json

## What Google does with it

Google may show the stars and the count, for the same types of item as a [review](./review).

## Good to know

- The ratings have to come from users and be visible on the page. Do not copy ratings from other sites.
- Inside a product or an app, use `aggregateRating()` of that recipe.
- The scale goes from 1 to 5 unless you say otherwise with `worstRating()` and `bestRating()`.

## Properties

`validate()` checks these. "Required" is what Google needs for the feature. "Recommended" can be left out. The rules of
a property inside another one, such as `offers.price`, count only when the outer one is there.

<!--@include: ../parts/en/rules/aggregate-rating.md-->

## Methods

The methods of `StructuredData::aggregateRating()`. Empty values are left out, and [How recipes work](../guide/recipes)
explains the rest. For any other property of schema.org, use `with()`.

<!--@include: ../parts/en/methods/aggregate-rating.md-->

## Official pages

- [Google documentation](https://developers.google.com/search/docs/appearance/structured-data/review-snippet)
- [`AggregateRating` on schema.org](https://schema.org/AggregateRating)
