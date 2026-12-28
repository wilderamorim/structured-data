---
description: "One course, on its own page."
---

# Course

One course, on its own page.

## Example

<<< ../../examples/recipes/course.php

## The JSON it produces

<<< ../parts/json/course.json

## What Google does with it

Google shows courses only in a list. This page needs a [course list](./course-list) that points to it.

## Good to know

- The provider is who teaches or publishes the course, not the site that sells it.
- A talk or a single class is not a course for Google. A course has a sequence of lessons on one subject.

## Properties

`validate()` checks these. "Required" is what Google needs for the feature. "Recommended" can be left out. The rules of
a property inside another one, such as `offers.price`, count only when the outer one is there.

<!--@include: ../parts/en/rules/course.md-->

## Methods

The methods of `StructuredData::course()`. Empty values are left out, and [How recipes work](../guide/recipes)
explains the rest. For any other property of schema.org, use `with()`.

<!--@include: ../parts/en/methods/course.md-->

## Official pages

- [Google documentation](https://developers.google.com/search/docs/appearance/structured-data/course)
- [`Course` on schema.org](https://schema.org/Course)
