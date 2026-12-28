---
description: "A house, flat or room rented for short stays."
---

# Vacation rental

A house, flat or room rented for short stays.

## Example

<<< ../../examples/recipes/vacation-rental.php

## The JSON it produces

<<< ../parts/json/vacation-rental.json

## What Google does with it

Google shows them only from sites connected to **Hotel Center** and accepted there. Without that connection, the
markup does nothing in the results.

## Good to know

- It needs at least 8 photos, with one of a bedroom, one of a bathroom and one of a common area.
- Give the coordinates with 5 decimal places, as text if the last ones are zeros.
- The names of the amenities come from a closed list of Google, such as `wifi`, `pool` and `petsAllowed`. The table
  below has all of them.

## Properties

`validate()` checks these. "Required" is what Google needs for the feature. "Recommended" can be left out. The rules of
a property inside another one, such as `offers.price`, count only when the outer one is there.

<!--@include: ../parts/en/rules/vacation-rental.md-->

## Methods

The methods of `StructuredData::vacationRental()`. Empty values are left out, and [How recipes work](../guide/recipes)
explains the rest. For any other property of schema.org, use `with()`.

<!--@include: ../parts/en/methods/vacation-rental.md-->

## Official pages

- [Google documentation](https://developers.google.com/search/docs/appearance/structured-data/vacation-rental)
- [`VacationRental` on schema.org](https://schema.org/VacationRental)
