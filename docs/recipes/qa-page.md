---
description: "A page with one question that users can answer, as in a support forum."
---

# Question page

A page with one question that users can answer, as in a support forum.

## Example

<<< ../../examples/recipes/qa-page.php

## The JSON it produces

<<< ../parts/json/qa-page.json

## What Google does with it

Google can show the question with some of the answers.

## Good to know

- One question per page. If the site itself wrote the questions and the answers, it is a [FAQ](./faq-page), not this.
- `answerCount()` is the total, also with answers on other pages. A question without answers has `0`.
- Use `acceptedAnswer()` for the one that was chosen or has most votes, and `suggestedAnswer()` for the others.

## Properties

`validate()` checks these. "Required" is what Google needs for the feature. "Recommended" can be left out. The rules of
a property inside another one, such as `offers.price`, count only when the outer one is there.

<!--@include: ../parts/en/rules/qa-page.md-->

## Methods

The methods of `StructuredData::qaPage()`. Empty values are left out, and [How recipes work](../guide/recipes)
explains the rest. For any other property of schema.org, use `with()`.

<!--@include: ../parts/en/methods/qa-page.md-->

## Official pages

- [Google documentation](https://developers.google.com/search/docs/appearance/structured-data/qapage)
- [`QAPage` on schema.org](https://schema.org/QAPage)
