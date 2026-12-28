---
description: "The company, institution or project behind the site. It usually goes on the home page or on the 'about us' page."
---

# Organization

The company, institution or project behind the site. It usually goes on the home page or on the "about us" page.

## Example

<<< ../../examples/recipes/organization.php

## The JSON it produces

<<< ../parts/json/organization.json

## What Google does with it

Google can use the logo, the contacts and the identifiers in the knowledge panel and to tell the company apart from
others. Nothing is required.

## Good to know

- Google recommends about twenty properties. Give the ones that exist in your company and ignore the other warnings.
- The logo needs at least 112 by 112 pixels.
- If customers go to your address, use [Local business](./local-business), which is an organization too.
- For a store, add the [return](./return-policy) and [shipping](./shipping-policy) policies here.

## Properties

`validate()` checks these. "Required" is what Google needs for the feature. "Recommended" can be left out. The rules of
a property inside another one, such as `offers.price`, count only when the outer one is there.

<!--@include: ../parts/en/rules/organization.md-->

## Methods

The methods of `StructuredData::organization()`. Empty values are left out, and [How recipes work](../guide/recipes)
explains the rest. For any other property of schema.org, use `with()`.

<!--@include: ../parts/en/methods/organization.md-->

## Official pages

- [Google documentation](https://developers.google.com/search/docs/appearance/structured-data/organization)
- [`Organization` on schema.org](https://schema.org/Organization)
