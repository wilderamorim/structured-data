---
description: "An app for phones, computers or the browser."
---

# Software app

An app for phones, computers or the browser.

## Example

<<< ../../examples/recipes/software-app.php

## The JSON it produces

<<< ../parts/json/software-app.json

## What Google does with it

Google may show the rating, the price and the category. It needs a price and a rating or a review.

## Good to know

- A free app has the price `0`: `offer(0)`.
- Google shows nothing for a game with the type `VideoGame` alone. Give two types: `type('VideoGame',
  'MobileApplication')`.

## Properties

`validate()` checks these. "Required" is what Google needs for the feature. "Recommended" can be left out. The rules of
a property inside another one, such as `offers.price`, count only when the outer one is there.

<!--@include: ../parts/en/rules/software-app.md-->

## Methods

The methods of `StructuredData::softwareApp()`. Empty values are left out, and [How recipes work](../guide/recipes)
explains the rest. For any other property of schema.org, use `with()`.

<!--@include: ../parts/en/methods/software-app.md-->

## Official pages

- [Google documentation](https://developers.google.com/search/docs/appearance/structured-data/software-app)
- [`SoftwareApplication` on schema.org](https://schema.org/SoftwareApplication)
