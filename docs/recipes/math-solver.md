---
description: "A tool of your site that solves equations and shows the steps."
---

# Math solver

A tool of your site that solves equations and shows the steps.

## Example

<<< ../../examples/recipes/math-solver.php

## The JSON it produces

<<< ../parts/json/math-solver.json

## What Google does with it

Google can offer your tool to people who search for an equation, and send the expression to it.

## Good to know

- It goes on the home page of the tool.
- The address in `solve()` has `{math_expression_string}` where the expression goes.
- The problem types come from a list in the page of Google.

## Properties

`validate()` checks these. "Required" is what Google needs for the feature. "Recommended" can be left out. The rules of
a property inside another one, such as `offers.price`, count only when the outer one is there.

<!--@include: ../parts/en/rules/math-solver.md-->

## Methods

The methods of `StructuredData::mathSolver()`. Empty values are left out, and [How recipes work](../guide/recipes)
explains the rest. For any other property of schema.org, use `with()`.

<!--@include: ../parts/en/methods/math-solver.md-->

## Official pages

- [Google documentation](https://developers.google.com/search/docs/appearance/structured-data/math-solvers)
- [`MathSolver` on schema.org](https://schema.org/MathSolver)
