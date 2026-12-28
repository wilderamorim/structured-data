---
description: "A cooking recipe, for a dish or a drink. The code calls it `CookingRecipe`, because every builder of this package is called a recipe."
---

# Recipe

A cooking recipe, for a dish or a drink. The code calls it `CookingRecipe`, because every builder of this package is
called a recipe.

## Example

<<< ../../examples/recipes/recipe.php

## The JSON it produces

<<< ../parts/json/recipe.json

## What Google does with it

Google can show the photo, the time, the rating and the ingredients. Only the name and an image are required.

## Good to know

- Times are in minutes. `prepTime()` and `cookTime()` go together, or use `totalTime()`.
- Do not number the steps in the text. The order of the calls is the order of the recipe.
- When the recipe has parts, such as dough and filling, use `section()`.
- `calories()` is per serving, so it needs `yield()`.
- A face cream or a paint is not a recipe for Google. It has to be food.

## Properties

`validate()` checks these. "Required" is what Google needs for the feature. "Recommended" can be left out. The rules of
a property inside another one, such as `offers.price`, count only when the outer one is there.

<!--@include: ../parts/en/rules/recipe.md-->

## Methods

The methods of `StructuredData::recipe()`. Empty values are left out, and [How recipes work](../guide/recipes)
explains the rest. For any other property of schema.org, use `with()`.

<!--@include: ../parts/en/methods/recipe.md-->

## Official pages

- [Google documentation](https://developers.google.com/search/docs/appearance/structured-data/recipe)
- [`Recipe` on schema.org](https://schema.org/Recipe)
