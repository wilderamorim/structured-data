---
description: "Questions and answers written by the site itself."
---

# FAQ

Questions and answers written by the site itself.

## Example

<<< ../../examples/recipes/faq-page.php

## The JSON it produces

<<< ../parts/json/faq-page.json

## What Google does with it

**Google no longer shows FAQ results.** It limited them to government and health sites in August 2023 and removed them
on May 7, 2026. The markup is still valid schema.org, and other programs may read it.

## Good to know

- You do not need to remove what you already have. It does no harm.
- An answer may have simple HTML, such as paragraphs, lists and links.
- For questions that users answer, use the [question page](./qa-page).

## Properties

`validate()` checks these. "Required" is what Google needs for the feature. "Recommended" can be left out. The rules of
a property inside another one, such as `offers.price`, count only when the outer one is there.

<!--@include: ../parts/en/rules/faq-page.md-->

## Methods

The methods of `StructuredData::faqPage()`. Empty values are left out, and [How recipes work](../guide/recipes)
explains the rest. For any other property of schema.org, use `with()`.

<!--@include: ../parts/en/methods/faq-page.md-->

## Official pages

- [Google documentation](https://developers.google.com/search/docs/appearance/structured-data/faqpage)
- [`FAQPage` on schema.org](https://schema.org/FAQPage)
