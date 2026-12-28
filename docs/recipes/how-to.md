---
description: "Instructions to do something, step by step."
---

# How-to

Instructions to do something, step by step.

## Example

<<< ../../examples/recipes/how-to.php

## The JSON it produces

<<< ../parts/json/how-to.json

## What Google does with it

**Google no longer shows how-to results.** It removed them from phones in August 2023 and from computers on September
13, 2023. The markup is still valid schema.org, and other programs may read it.

## Good to know

- For cooking, use [Recipe](./recipe), which Google does show.
- If there is a video of the steps, the [video](./video) recipe is worth more.

## Properties

`validate()` checks these. "Required" is what Google needs for the feature. "Recommended" can be left out. The rules of
a property inside another one, such as `offers.price`, count only when the outer one is there.

<!--@include: ../parts/en/rules/how-to.md-->

## Methods

The methods of `StructuredData::howTo()`. Empty values are left out, and [How recipes work](../guide/recipes)
explains the rest. For any other property of schema.org, use `with()`.

<!--@include: ../parts/en/methods/how-to.md-->

## Official pages

- [Google's removal notice](https://developers.google.com/search/blog/2023/08/howto-faq-changes)
- [`HowTo` on schema.org](https://schema.org/HowTo)
