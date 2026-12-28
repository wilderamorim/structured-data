---
description: "Cards to study, with a question on one side and the answer on the other."
---

# Flashcards

Cards to study, with a question on one side and the answer on the other.

## Example

<<< ../../examples/recipes/quiz.php

## The JSON it produces

<<< ../parts/json/quiz.json

## What Google does with it

Google can show the questions in a carousel for education searches, in English, Portuguese and Vietnamese, and in
Spanish in Mexico.

## Good to know

- Say the subject and the school level with `educationalSubject()` and `educationalLevel()`.
- For a question that users answer, use the [question page](./qa-page).

## Properties

`validate()` checks these. "Required" is what Google needs for the feature. "Recommended" can be left out. The rules of
a property inside another one, such as `offers.price`, count only when the outer one is there.

<!--@include: ../parts/en/rules/quiz.md-->

## Methods

The methods of `StructuredData::quiz()`. Empty values are left out, and [How recipes work](../guide/recipes)
explains the rest. For any other property of schema.org, use `with()`.

<!--@include: ../parts/en/methods/quiz.md-->

## Official pages

- [Google documentation](https://developers.google.com/search/docs/appearance/structured-data/education-qa)
- [`Quiz` on schema.org](https://schema.org/Quiz)
