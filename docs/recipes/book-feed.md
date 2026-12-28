---
description: "A file that tells Google where each book can be bought or borrowed. It is for book sellers and library systems."
---

# Book feed

A file that tells Google where each book can be bought or borrowed. It is for book sellers and library systems.

## Example

<<< ../../examples/recipes/book-feed.php

## The JSON it produces

<<< ../parts/json/book-feed.json

## What Google does with it

**Limited access.** Google only takes the feed from providers it accepted. For a normal book shop, use
[Product](./product).

## Good to know

- It is not markup of a page. Write it to a file with `toJson()`. `toScript()` throws an exception.
- A book is a work, and each printed or digital version is an edition with its own ISBN.
- A feed has books or libraries, not both.

## Properties

`validate()` checks these. "Required" is what Google needs for the feature. "Recommended" can be left out. The rules of
a property inside another one, such as `offers.price`, count only when the outer one is there.

<!--@include: ../parts/en/rules/book-feed.md-->

## Methods

The methods of `StructuredData::bookFeed()`. Empty values are left out, and [How recipes work](../guide/recipes)
explains the rest. For any other property of schema.org, use `with()`.

<!--@include: ../parts/en/methods/book-feed.md-->

## Official pages

- [Google documentation](https://developers.google.com/search/docs/appearance/structured-data/book)
- [`DataFeed` on schema.org](https://schema.org/DataFeed)
