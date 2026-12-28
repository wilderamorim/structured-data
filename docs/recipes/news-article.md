---
description: "A news story. It is an article with a more exact type and a method for paywalls."
---

# News article

A news story. It is an [article](./article) with a more exact type and a method for paywalls.

## Example

<<< ../../examples/recipes/news-article.php

## The JSON it produces

<<< ../parts/json/news-article.json

## What Google does with it

The same as for an article. For paid content, the markup tells Google that the hidden text is for subscribers and is
not an attempt to deceive it, which is against its spam policies.

## Good to know

- `paywalled()` takes the class of the element only subscribers see. Google accepts class selectors only, such as
  `.paywall`, not `#id`.
- If the story is free, do not call `paywalled()`.

## Properties

`validate()` checks these. "Required" is what Google needs for the feature. "Recommended" can be left out. The rules of
a property inside another one, such as `offers.price`, count only when the outer one is there.

### The article

<!--@include: ../parts/en/rules/article.md-->

### The paywall

<!--@include: ../parts/en/rules/paywalled-content.md-->

## Methods

The methods of `StructuredData::newsArticle()`. Empty values are left out, and [How recipes work](../guide/recipes)
explains the rest. For any other property of schema.org, use `with()`.

<!--@include: ../parts/en/methods/news-article.md-->

## Official pages

- [Google documentation: article](https://developers.google.com/search/docs/appearance/structured-data/article)
- [Google documentation: paywalled-content](https://developers.google.com/search/docs/appearance/structured-data/paywalled-content)
- [`NewsArticle` on schema.org](https://schema.org/NewsArticle)
