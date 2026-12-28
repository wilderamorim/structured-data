---
description: "A list of pages of your site that are all of the same kind: recipes, movies, courses or restaurants."
---

# Carousel

A list of pages of your site that are all of the same kind: recipes, movies, courses or restaurants.

## Example

<<< ../../examples/recipes/carousel.php

## The JSON it produces

<<< ../parts/json/carousel.json

## What Google does with it

Google can show the items side by side in one result. Products and events are not accepted here. A beta version for
local businesses, products and events exists in the European Economic Area, Türkiye and South Africa.

## Good to know

- There are two ways. Give addresses when each item has its page with its own markup. Give whole recipes, such as
  `StructuredData::movie()`, when everything is on one page.
- All the items have to be of the same type and in the order of the page.
- Call `beta()` to check the list with the rules of the beta version.
- The recipe checks itself. Inside a graph, ask for the rules: `validate('carousel')`.

## Properties

`validate()` checks these. "Required" is what Google needs for the feature. "Recommended" can be left out. The rules of
a property inside another one, such as `offers.price`, count only when the outer one is there.

### The carousel

<!--@include: ../parts/en/rules/carousel.md-->

### The beta version

<!--@include: ../parts/en/rules/carousel-beta.md-->

## Methods

The methods of `StructuredData::carousel()`. Empty values are left out, and [How recipes work](../guide/recipes)
explains the rest. For any other property of schema.org, use `with()`.

<!--@include: ../parts/en/methods/carousel.md-->

## Official pages

- [Google documentation: carousel](https://developers.google.com/search/docs/appearance/structured-data/carousel)
- [Google documentation: carousels-beta](https://developers.google.com/search/docs/appearance/structured-data/carousels-beta)
- [`ItemList` on schema.org](https://schema.org/ItemList)
