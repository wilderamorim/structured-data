---
description: Structured Data next to spatie/schema-org, laravel/head, ralphjsmit/laravel-seo and larament/seokit, and when to choose each one.
---

# Compared with other packages

Each package on this page was installed with Composer and run in a container on 2026-12-28, on PHP 8.5.

| Package | Version | What it is |
|---|---|---|
| Structured Data | 1.0, before release | schema.org JSON-LD for PHP and Laravel |
| [`spatie/schema-org`](https://github.com/spatie/schema-org) | 5.0.3 | A builder for schema.org types, for any PHP project |
| [`laravel/head`](https://laravel.com/docs/head) | 0.4.0 | The Laravel team's package for the `<head>` of a page |
| [`ralphjsmit/laravel-seo`](https://github.com/ralphjsmit/laravel-seo) | 1.8.3 | SEO tags for Laravel, from a model or an object |
| [`larament/seokit`](https://github.com/larament/seokit) | 1.7.0 | SEO tags for Laravel, with a facade |

The last three write more than structured data. This package writes structured data only.

## Structured data

| | Structured Data | spatie/schema-org | laravel/head | laravel-seo | seokit |
|---|---|---|---|---|---|
| schema.org 30.1 types with their own class or method, of 921 | 921 | 917 | 19 | 3 | 7 |
| Ready-made builders for kinds of pages | 39 recipes | no | the 19 typed builders | 3 templates | 7 methods |
| Any other type written by hand | yes | yes | yes | yes, as an array | yes, as an array |
| Checks data against Google's rules | yes | no | no | no | no |
| Reads and checks the JSON-LD of an HTML page | yes | no | no | no | no |
| Several nodes in one `@graph`, linked by `@id` | yes | yes | yes | no | no |

The test for Google's rules was a `Product` with a name and nothing else. Google asks for at least one of `review`,
`aggregateRating` or `offers`.

- Structured Data reports it as an error.
- spatie/schema-org and laravel/head print it. laravel/head does check the `@context`, the `@type` and empty values: a
  `name` with an empty string throws `InvalidSchema`.
- laravel-seo prints the array it received.
- `product()` in seokit prints it after filling in `description` and `price` as empty strings and `priceCurrency` as
  `USD`.

spatie/schema-org 5.0.3 is generated from schema.org 30.0. The four types it lacks from 30.1 are `Class`,
`DeclarationOfConformity`, `DigitalProductPassport` and `EnvironmentalProductDeclaration`.

## The rest of the head

| | Structured Data | spatie/schema-org | laravel/head | laravel-seo | seokit |
|---|---|---|---|---|---|
| Title, meta description, canonical, robots | no | no | yes | yes | yes |
| Open Graph and Twitter cards | no | no | yes | yes | yes |
| Alternate language links | no | no | yes | yes | yes |
| SEO fields saved in the database | no | no | no | yes | yes |

## Where each one runs

| | Structured Data | spatie/schema-org | laravel/head | laravel-seo | seokit |
|---|---|---|---|---|---|
| Plain PHP, without Laravel | yes | yes | no | no | no |
| Minimum PHP | 8.3 | 8.4 | 8.3 | 8.2 | 8.3 |
| Minimum Laravel | 12, optional | does not use it | 13.17 | 11.11 | 11 |
| Published by the Laravel team | no | no | yes | no | no |

The minimums are the ones each package declares. On Laravel 12, Composer refused `laravel/head`, and it installed the
other Laravel packages. With the platform set to PHP 8.3, Composer chose `spatie/schema-org` 4.0.2 instead of 5.0.3.
Version 4 was not tested here.

## What the others do that this package does not

**spatie/schema-org**

- `if()` changes an object only when a condition is true, without breaking the chain.
- Its `Graph` returns the node of a type when you ask for it again, and can hide a node from the output and show it
  later.
- `MultiTypedEntity` builds one node with two types from both sets of methods. Here, `addType()` adds the second type,
  and the properties of that type go through `set()`.
- Properties can be read and written as array keys.
- It has a longer history: it is at its fifth major version, and this package is at its first.

**laravel/head**

- It comes from the Laravel team and is documented on laravel.com.
- Title, meta, Open Graph, Twitter, canonical, robots, feeds, alternate languages, theme color, icons, web app manifest
  and resource hints, in the same API as its schemas.
- Metadata can be set on a route, and each error status can have its own.
- With Inertia installed, the head is shared as a `head` prop without any setup.
- Its schema objects have `when()`.

**ralphjsmit/laravel-seo**

- A model with `HasSEO` keeps title and robots in a database table.
- A title suffix, a favicon link and a sitemap link from the configuration.
- It accepts PHP 8.2 and Laravel 11.

**larament/seokit**

- A model with `HasSeo` keeps the SEO fields in a database table.
- Meta, Open Graph and Twitter tags through one facade and the `@seoKit` directive.
- An `artisan seokit:install` command, and Laravel 11.

## When to choose another package

- **You want one package for the whole `<head>` of a Laravel 13 application**: `laravel/head`.
- **You want to edit title and description per record in the database**: `ralphjsmit/laravel-seo` or
  `larament/seokit`.
- **You already build your types with `spatie/schema-org`**, or you only need a type builder and run PHP 8.4: stay with
  it, unless you want recipes or the checks against Google's rules.

Structured Data can be used next to any of the meta tag packages: let one write the meta tags and this one the
structured data. Do not describe the same thing twice on a page, once in each.

If something here is out of date, please
[open an issue](https://github.com/wilderamorim/structured-data/issues).
