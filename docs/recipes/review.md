---
description: "One review of something: a restaurant, a book, a film. The page is about the review itself."
---

# Review

One review of something: a restaurant, a book, a film. The page is about the review itself.

## Example

<<< ../../examples/recipes/review.php

## The JSON it produces

<<< ../parts/json/review.json

## What Google does with it

Google may show stars and an excerpt. It does so for some types of item only, such as books, courses, events, local
businesses, movies, products, recipes and software apps.

## Good to know

- A business cannot get stars from reviews of itself on its own site. Google ignores them for local businesses and
  organizations.
- To review a product or an app that has its own markup, use `review()` of that recipe.
- The name of the author is a person or an organization, not "50% off until Saturday". It needs fewer than 100
  characters.

## Properties

`validate()` checks these. "Required" is what Google needs for the feature. "Recommended" can be left out. The rules of
a property inside another one, such as `offers.price`, count only when the outer one is there.

<!--@include: ../parts/en/rules/review.md-->

## Methods

The methods of `StructuredData::review()`. Empty values are left out, and [How recipes work](../guide/recipes)
explains the rest. For any other property of schema.org, use `with()`.

<!--@include: ../parts/en/methods/review.md-->

## Official pages

- [Google documentation](https://developers.google.com/search/docs/appearance/structured-data/review-snippet)
- [`Review` on schema.org](https://schema.org/Review)
