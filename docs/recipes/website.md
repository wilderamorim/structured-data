---
description: "The site as a whole. It goes on the home page and says what the site is called."
---

# Website

The site as a whole. It goes on the home page and says what the site is called.

## Example

<<< ../../examples/recipes/website.php

## The JSON it produces

<<< ../parts/json/website.json

## What Google does with it

Google uses it to choose the site name shown above the address in the results. It also looks at other signals, such as
the title of the home page.

## Good to know

- Put it on the home page only. The name is for the whole domain, not for a folder.
- Use the short name people know. Give other options, in order of preference, in `alternateName()`.
- The search box that Google used to show under a site was discontinued in 2024, so there is no method for it.

## Properties

`validate()` checks these. "Required" is what Google needs for the feature. "Recommended" can be left out. The rules of
a property inside another one, such as `offers.price`, count only when the outer one is there.

<!--@include: ../parts/en/rules/website.md-->

## Methods

The methods of `StructuredData::website()`. Empty values are left out, and [How recipes work](../guide/recipes)
explains the rest. For any other property of schema.org, use `with()`.

<!--@include: ../parts/en/methods/website.md-->

## Official pages

- [Google documentation](https://developers.google.com/search/docs/appearance/site-names)
- [`WebSite` on schema.org](https://schema.org/WebSite)
