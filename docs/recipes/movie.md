---
description: "A film. Google reads it as an item of a list, such as 'the best films of the year'."
---

# Movie

A film. Google reads it as an item of a list, such as "the best films of the year".

## Example

<<< ../../examples/recipes/movie.php

## The JSON it produces

<<< ../parts/json/movie.json

## What Google does with it

Google shows movies only in a carousel, and only on phones. Give the movies to a [carousel](./carousel).

## Good to know

- The image is a poster, in the proportion 6:9.
- `dateCreated()` is the release date.

## Properties

`validate()` checks these. "Required" is what Google needs for the feature. "Recommended" can be left out. The rules of
a property inside another one, such as `offers.price`, count only when the outer one is there.

<!--@include: ../parts/en/rules/movie.md-->

## Methods

The methods of `StructuredData::movie()`. Empty values are left out, and [How recipes work](../guide/recipes)
explains the rest. For any other property of schema.org, use `with()`.

<!--@include: ../parts/en/methods/movie.md-->

## Official pages

- [Google documentation](https://developers.google.com/search/docs/appearance/structured-data/movie)
- [`Movie` on schema.org](https://schema.org/Movie)
