---
description: "An article is a text with a title, an author and a date: a guide, an interview, an explanation. Use this recipe when the text is neither a post of a blog nor news."
---

# Article

An article is a text with a title, an author and a date: a guide, an interview, an explanation. Use this recipe when
the text is neither a post of a blog nor news.

## Example

<<< ../../examples/recipes/article.php

## The JSON it produces

<<< ../parts/json/article.json

## What Google does with it

Google may show a better title, image and date for the page in Search and in Google News. It requires no property, so
every recommendation you follow is a help and not an obligation.

## Good to know

- Give the name of the author only, without the job or "by". The job goes in `jobTitle`.
- Link the author to a page that says who the person is. It helps Google tell two people with the same name apart.
- Call `author()` once per author.

## Properties

`validate()` checks these. "Required" is what Google needs for the feature. "Recommended" can be left out. The rules of
a property inside another one, such as `offers.price`, count only when the outer one is there.

<!--@include: ../parts/en/rules/article.md-->

## Methods

The methods of `StructuredData::article()`. Empty values are left out, and [How recipes work](../guide/recipes)
explains the rest. For any other property of schema.org, use `with()`.

<!--@include: ../parts/en/methods/article.md-->

## Official pages

- [Google documentation](https://developers.google.com/search/docs/appearance/structured-data/article)
- [`Article` on schema.org](https://schema.org/Article)
