---
description: "The path from the home page to the current one, as in 'Home > Shoes > Running shoes'. Nearly every page can have it."
---

# Breadcrumb

The path from the home page to the current one, as in "Home > Shoes > Running shoes". Nearly every page can have it.

## Example

<<< ../../examples/recipes/breadcrumb.php

## The JSON it produces

<<< ../parts/json/breadcrumb.json

## What Google does with it

Google may show the path in the result, in the place of the plain address.

## Good to know

- The current page comes last, with `null` in the place of the address.
- Most recipes have a `breadcrumb()` method that takes the same array, so you do not need two recipes on the page.
- Google asks for at least two items. The home page does not need a breadcrumb.

## Properties

`validate()` checks these. "Required" is what Google needs for the feature. "Recommended" can be left out. The rules of
a property inside another one, such as `offers.price`, count only when the outer one is there.

<!--@include: ../parts/en/rules/breadcrumb.md-->

## Methods

The methods of `StructuredData::breadcrumb()`. Empty values are left out, and [How recipes work](../guide/recipes)
explains the rest. For any other property of schema.org, use `with()`.

<!--@include: ../parts/en/methods/breadcrumb.md-->

## Official pages

- [Google documentation](https://developers.google.com/search/docs/appearance/structured-data/breadcrumb)
- [`BreadcrumbList` on schema.org](https://schema.org/BreadcrumbList)
