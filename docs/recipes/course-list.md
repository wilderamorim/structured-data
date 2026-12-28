---
description: "The page of a school that lists its courses."
---

# Course list

The page of a school that lists its courses.

## Example

<<< ../../examples/recipes/course-list.php

## The JSON it produces

<<< ../parts/json/course-list.json

## What Google does with it

Google can show the courses with name and provider in one result. The feature exists only in English.

## Good to know

- It needs at least three courses.
- When each course has its page, give the addresses with `items()` and put a [course](./course) on each page.

## Properties

`validate()` checks these. "Required" is what Google needs for the feature. "Recommended" can be left out. The rules of
a property inside another one, such as `offers.price`, count only when the outer one is there.

<!--@include: ../parts/en/rules/course-list.md-->

## Methods

The methods of `StructuredData::courseList()`. Empty values are left out, and [How recipes work](../guide/recipes)
explains the rest. For any other property of schema.org, use `with()`.

<!--@include: ../parts/en/methods/course-list.md-->

## Official pages

- [Google documentation](https://developers.google.com/search/docs/appearance/structured-data/course)
- [`ItemList` on schema.org](https://schema.org/ItemList)
