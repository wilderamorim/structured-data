---
description: "One product, on its own page. It can be your store selling it or a site that reviews it."
---

# Product

One product, on its own page. It can be your store selling it or a site that reviews it.

## Example

<<< ../../examples/recipes/product.php

## The JSON it produces

<<< ../parts/json/product.json

## What Google does with it

Google has two features. A **product snippet** is a normal result with price, stars or availability, and works for
reviews too. A **merchant listing** is for pages where people can buy, appears also in the shopping results and in
Google Images, and asks for more.

## Good to know

- Call `merchantListing()` when the product is sold on the page. It changes only how `validate()` checks the data, not
  the output.
- Write the price as a number: `399.90`. For a sale, give the current price in `price` and the previous one in
  `listPrice`.
- When several shops sell the same product, use `aggregateOffer()`. For sizes and colors, use [Product with
  variants](./product-group).
- Pros and cons are for editorial reviews only, never for customer reviews or for the store itself.

## Properties

`validate()` checks these. "Required" is what Google needs for the feature. "Recommended" can be left out. The rules of
a property inside another one, such as `offers.price`, count only when the outer one is there.

### As a product snippet

<!--@include: ../parts/en/rules/product-snippet.md-->

### As a merchant listing

<!--@include: ../parts/en/rules/merchant-listing.md-->

## Methods

The methods of `StructuredData::product()`. Empty values are left out, and [How recipes work](../guide/recipes)
explains the rest. For any other property of schema.org, use `with()`.

<!--@include: ../parts/en/methods/product.md-->

## Official pages

- [Google documentation: product-snippet](https://developers.google.com/search/docs/appearance/structured-data/product-snippet)
- [Google documentation: merchant-listing](https://developers.google.com/search/docs/appearance/structured-data/merchant-listing)
- [`Product` on schema.org](https://schema.org/Product)
