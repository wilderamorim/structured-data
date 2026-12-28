---
description: "Something a company does for its customers: a repair, a consultation, a cleaning plan."
---

# Service

Something a company does for its customers: a repair, a consultation, a cleaning plan.

## Example

<<< ../../examples/recipes/service.php

## The JSON it produces

<<< ../parts/json/service.json

## What Google does with it

**Google has no rich result for services.** The markup describes the page in a form programs understand, and changes
nothing in the results by itself.

## Good to know

- If customers visit you, [Local business](./local-business) matters more. The provider of the service can be that
  business.
- Do not use [Product](./product) for a service just to get stars. Google asks for the markup to be what the page is.

## Properties

`validate()` checks these. "Required" is what Google needs for the feature. "Recommended" can be left out. The rules of
a property inside another one, such as `offers.price`, count only when the outer one is there.

<!--@include: ../parts/en/rules/service.md-->

## Methods

The methods of `StructuredData::service()`. Empty values are left out, and [How recipes work](../guide/recipes)
explains the rest. For any other property of schema.org, use `with()`.

<!--@include: ../parts/en/methods/service.md-->

## Official pages

- [Google documentation](https://developers.google.com/search/docs/appearance/structured-data/search-gallery)
- [`Service` on schema.org](https://schema.org/Service)
