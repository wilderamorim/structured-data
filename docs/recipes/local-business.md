---
description: "A business that people visit or call, with an address and opening hours: a shop, a clinic, a salon."
---

# Local business

A business that people visit or call, with an address and opening hours: a shop, a clinic, a salon.

## Example

<<< ../../examples/recipes/local-business.php

## The JSON it produces

<<< ../parts/json/local-business.json

## What Google does with it

Google can use the hours, the phone and the address in the knowledge panel of the business. The Google Business
Profile is still what matters most for Maps, and this does not replace it.

## Good to know

- Give the most exact type of schema.org: `type('Dentist')`, `type('HairSalon')`, `type('AutoRepair')`.
- Call `openingHours()` once for each set of days with the same hours. Say `closedOn('Sunday')` for the days you are
  closed.
- A company with several branches has one page and one block for each branch.
- Reviews of your business on your own site do not give you stars.

## Properties

`validate()` checks these. "Required" is what Google needs for the feature. "Recommended" can be left out. The rules of
a property inside another one, such as `offers.price`, count only when the outer one is there.

<!--@include: ../parts/en/rules/local-business.md-->

## Methods

The methods of `StructuredData::localBusiness()`. Empty values are left out, and [How recipes work](../guide/recipes)
explains the rest. For any other property of schema.org, use `with()`.

<!--@include: ../parts/en/methods/local-business.md-->

## Official pages

- [Google documentation](https://developers.google.com/search/docs/appearance/structured-data/local-business)
- [`LocalBusiness` on schema.org](https://schema.org/LocalBusiness)
