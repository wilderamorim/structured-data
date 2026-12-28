---
description: "One job opening, on its own page, where people can apply."
---

# Job posting

One job opening, on its own page, where people can apply.

## Example

<<< ../../examples/recipes/job-posting.php

## The JSON it produces

<<< ../parts/json/job-posting.json

## What Google does with it

The job can appear in the job search of Google, in the countries where it exists.

## Good to know

- When the job is filled, remove the page or give `validThrough()` a past date. Leaving expired jobs is against the
  policies of Google.
- The title is only the job: "PHP developer", without salary, city or company.
- For a job that is always remote, call `remote()` and say where people may live with
  `applicantLocationRequirements('Brazil')`.
- The salary is what the company pays, not an estimate.

## Properties

`validate()` checks these. "Required" is what Google needs for the feature. "Recommended" can be left out. The rules of
a property inside another one, such as `offers.price`, count only when the outer one is there.

<!--@include: ../parts/en/rules/job-posting.md-->

## Methods

The methods of `StructuredData::jobPosting()`. Empty values are left out, and [How recipes work](../guide/recipes)
explains the rest. For any other property of schema.org, use `with()`.

<!--@include: ../parts/en/methods/job-posting.md-->

## Official pages

- [Google documentation](https://developers.google.com/search/docs/appearance/structured-data/job-posting)
- [`JobPosting` on schema.org](https://schema.org/JobPosting)
