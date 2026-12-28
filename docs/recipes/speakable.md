---
description: "It marks the parts of a news page that sound good when read aloud, such as the title and the summary."
---

# Speakable

It marks the parts of a news page that sound good when read aloud, such as the title and the summary.

## Example

<<< ../../examples/recipes/speakable.php

## The JSON it produces

<<< ../parts/json/speakable.json

## What Google does with it

A **beta** feature for users in the United States with Google Home devices in English. Elsewhere it has no effect.

## Good to know

- Articles have the same thing in the `speakable()` method, so use this recipe only when the page has no article.
- Choose short parts, of 20 to 30 seconds of speech.
- Use CSS selectors or XPath, not both.

## Properties

`validate()` checks these. "Required" is what Google needs for the feature. "Recommended" can be left out. The rules of
a property inside another one, such as `offers.price`, count only when the outer one is there.

<!--@include: ../parts/en/rules/speakable.md-->

## Methods

The methods of `StructuredData::speakable()`. Empty values are left out, and [How recipes work](../guide/recipes)
explains the rest. For any other property of schema.org, use `with()`.

<!--@include: ../parts/en/methods/speakable.md-->

## Official pages

- [Google documentation](https://developers.google.com/search/docs/appearance/structured-data/speakable)
- [`SpeakableSpecification` on schema.org](https://schema.org/SpeakableSpecification)
