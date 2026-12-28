---
description: "Data that people can download or query: a table, a collection of measurements, statistics."
---

# Dataset

Data that people can download or query: a table, a collection of measurements, statistics.

## Example

<<< ../../examples/recipes/dataset.php

## The JSON it produces

<<< ../parts/json/dataset.json

## What Google does with it

It appears in [Dataset Search](https://datasetsearch.research.google.com/), a separate search for researchers. It does
not appear in the normal results.

## Good to know

- The description needs 50 to 5000 characters.
- Call `distribution()` once for each file.
- An interval of time is written as `2015-01-01/2025-12-31`. With `..` at the end, the data is still being collected.

## Properties

`validate()` checks these. "Required" is what Google needs for the feature. "Recommended" can be left out. The rules of
a property inside another one, such as `offers.price`, count only when the outer one is there.

<!--@include: ../parts/en/rules/dataset.md-->

## Methods

The methods of `StructuredData::dataset()`. Empty values are left out, and [How recipes work](../guide/recipes)
explains the rest. For any other property of schema.org, use `with()`.

<!--@include: ../parts/en/methods/dataset.md-->

## Official pages

- [Google documentation](https://developers.google.com/search/docs/appearance/structured-data/dataset)
- [`Dataset` on schema.org](https://schema.org/Dataset)
