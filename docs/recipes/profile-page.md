---
description: "A page about one person or organization that takes part in the site: the page of an author, of a forum member or of an employee."
---

# Profile page

A page about one person or organization that takes part in the site: the page of an author, of a forum member or of an
employee.

## Example

<<< ../../examples/recipes/profile-page.php

## The JSON it produces

<<< ../parts/json/profile-page.json

## What Google does with it

It helps Google understand who creates the content, for its results about discussions and people.

## Good to know

- The home page of a store and a page that lists many people are not profile pages.
- `interactionStatistic()` is what others did, such as following. `agentInteractionStatistic()` is what the person
  did, such as writing posts.

## Properties

`validate()` checks these. "Required" is what Google needs for the feature. "Recommended" can be left out. The rules of
a property inside another one, such as `offers.price`, count only when the outer one is there.

<!--@include: ../parts/en/rules/profile-page.md-->

## Methods

The methods of `StructuredData::profilePage()`. Empty values are left out, and [How recipes work](../guide/recipes)
explains the rest. For any other property of schema.org, use `with()`.

<!--@include: ../parts/en/methods/profile-page.md-->

## Official pages

- [Google documentation](https://developers.google.com/search/docs/appearance/structured-data/profile-page)
- [`ProfilePage` on schema.org](https://schema.org/ProfilePage)
