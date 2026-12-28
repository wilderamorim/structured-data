---
description: "Someone. You will mostly use it inside other recipes: as the author of an article or the subject of a profile page."
---

# Person

Someone. You will mostly use it inside other recipes: as the author of an article or the subject of a [profile
page](./profile-page).

## Example

<<< ../../examples/recipes/person.php

## The JSON it produces

<<< ../parts/json/person.json

## What Google does with it

Google has no feature for a person alone. It reads one as an author or as the main entity of a profile page.

## Good to know

- Publish only what the page already shows about the person.
- Give the recipe to `author()`, `mainEntity()` or `performer()` of another recipe.

## Properties

Google has no rules for a person alone. Inside another recipe, the page of that recipe lists what it asks of the person.
The general checks still apply: names in the vocabulary, dates and URLs.

## Methods

The methods of `StructuredData::person()`. Empty values are left out, and [How recipes work](../guide/recipes)
explains the rest. For any other property of schema.org, use `with()`.

<!--@include: ../parts/en/methods/person.md-->

## Official pages

- [Google documentation](https://developers.google.com/search/docs/appearance/structured-data/profile-page)
- [`Person` on schema.org](https://schema.org/Person)
