---
description: "The average rating that people gave to a company as a place to work."
---

# Employer rating

The average rating that people gave to a company as a place to work.

## Example

<<< ../../examples/recipes/employer-rating.php

## The JSON it produces

<<< ../parts/json/employer-rating.json

## What Google does with it

The rating can appear next to the jobs of that company in the job search of Google.

## Good to know

- It is for sites where users rate employers. The average and the count have to come from the ratings users gave.
- The page has to show the ratings too.

## Properties

`validate()` checks these. "Required" is what Google needs for the feature. "Recommended" can be left out. The rules of
a property inside another one, such as `offers.price`, count only when the outer one is there.

<!--@include: ../parts/en/rules/employer-rating.md-->

## Methods

The methods of `StructuredData::employerRating()`. Empty values are left out, and [How recipes work](../guide/recipes)
explains the rest. For any other property of schema.org, use `with()`.

<!--@include: ../parts/en/methods/employer-rating.md-->

## Official pages

- [Google documentation](https://developers.google.com/search/docs/appearance/structured-data/employer-rating)
- [`EmployerAggregateRating` on schema.org](https://schema.org/EmployerAggregateRating)
