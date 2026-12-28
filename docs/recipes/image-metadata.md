---
description: "The licence and the credit of a photo or an illustration."
---

# Image metadata

The licence and the credit of a photo or an illustration.

## Example

<<< ../../examples/recipes/image-metadata.php

## The JSON it produces

<<< ../parts/json/image-metadata.json

## What Google does with it

Google Images can show who made the picture and, with `license()`, the "Licensable" badge and the link to get it.

## Good to know

- It is for pages that show the image, one block for each image. Put several in one [graph](../guide/graph).
- The validator checks an image alone only when it has a licence, since a logo is an image too.

## Properties

`validate()` checks these. "Required" is what Google needs for the feature. "Recommended" can be left out. The rules of
a property inside another one, such as `offers.price`, count only when the outer one is there.

<!--@include: ../parts/en/rules/image-metadata.md-->

## Methods

The methods of `StructuredData::imageMetadata()`. Empty values are left out, and [How recipes work](../guide/recipes)
explains the rest. For any other property of schema.org, use `with()`.

<!--@include: ../parts/en/methods/image-metadata.md-->

## Official pages

- [Google documentation](https://developers.google.com/search/docs/appearance/structured-data/image-license-metadata)
- [`ImageObject` on schema.org](https://schema.org/ImageObject)
