---
description: Structured Data next to spatie/schema-org, laravel/head, ralphjsmit/laravel-seo, larament/seokit and artesaos/seotools, and when to choose each one.
---

# Compared with other packages

Each package on this page was installed with Composer and run in a container on 2026-12-28, on PHP 8.5.

| Package | Version | What it is |
|---|---|---|
| Structured Data | 1.1, before release | schema.org JSON-LD and meta tags for PHP and Laravel |
| [`spatie/schema-org`](https://github.com/spatie/schema-org) | 5.0.3 | A builder for schema.org types, for any PHP project |
| [`laravel/head`](https://laravel.com/docs/head) | 0.4.0 | The Laravel team's package for the `<head>` of a page |
| [`ralphjsmit/laravel-seo`](https://github.com/ralphjsmit/laravel-seo) | 1.8.3 | SEO tags for Laravel, from a model or an object |
| [`larament/seokit`](https://github.com/larament/seokit) | 1.7.0 | SEO tags for Laravel, with a facade |
| [`artesaos/seotools`](https://github.com/artesaos/seotools) | 1.4.1 | SEO tags for Laravel, with a facade for each kind of tag |

"By hand" means that the package prints it if you give the tag or the array ready.

## Structured data

| | Structured Data | spatie/schema-org | laravel/head | laravel-seo | seokit | seotools |
|---|---|---|---|---|---|---|
| schema.org 30.1 types with their own class or method, of 921 | 921 | 917 | 19 | 3 | 7 | 0 |
| Ready-made builders for kinds of pages | 39 recipes | no | the 19 typed builders | 3 templates | 7 methods | no |
| Any other type written by hand | yes | yes | yes | yes, as an array | yes, as an array | yes, property by property |
| Checks data against Google's rules | yes | no | no | no | no | no |
| Reads and checks the JSON-LD of an HTML page | yes | no | no | no | no | no |
| Several nodes in one `@graph`, linked by `@id` | yes | yes | yes | by hand | by hand | by hand |

The test for Google's rules was a `Product` with a name and nothing else. Google asks for at least one of `review`,
`aggregateRating` or `offers`.

- Structured Data reports it as an error.
- spatie/schema-org and laravel/head print it. laravel/head does check the `@context`, the `@type` and empty values: a
  `name` with an empty string throws `InvalidSchema`.
- laravel-seo and seotools print what they received.
- `product()` in seokit prints it after filling in `description` and `price` as empty strings and `priceCurrency` as
  `USD`.

spatie/schema-org 5.0.3 is generated from schema.org 30.0. The four types it lacks from 30.1 are `Class`,
`DeclarationOfConformity`, `DigitalProductPassport` and `EnvironmentalProductDeclaration`.

## Meta tags

| | Structured Data | spatie/schema-org | laravel/head | laravel-seo | seokit | seotools |
|---|---|---|---|---|---|---|
| Title, meta description, canonical, robots | yes | no | yes | yes | yes | yes |
| Open Graph and Twitter cards | yes | no | yes | yes | yes | yes |
| Tags filled from the structured data | yes | no | no | no | no | no |
| Title format or suffix, off on one page | yes | no | yes | yes | format only | yes |
| `og:title` without the suffix | yes | no | set by hand | set by hand | yes | yes |
| Several images, with size and alternative text | yes | no | yes | one image | yes | yes |
| `og:video` and `og:audio` | yes | no | yes | no | yes | yes |
| `article:*` tags | yes | no | by hand | yes | yes | yes |
| Alternate language links | yes | no | yes | yes | yes | yes |
| Ownership tokens in the configuration | yes | no | no | no | no | yes |
| Checks addresses and language codes of the tags | yes | no | no | no | no | no |
| Test assertions for the tags | yes | no | no | no | no | no |
| Metadata on a route, and for each error page | no | no | yes | no | no | no |
| Icons, web app manifest and preload | by hand | no | yes | favicon | by hand | no |
| Reads the size of a local image | no | no | no | yes | no | no |
| SEO fields saved in the database | no | no | no | yes | yes | no |

Of the six, only Structured Data fills the tags from the data that describes the page (third row). laravel-seo and seotools
go in the other direction. In laravel-seo the `Article` template takes the title, description, image and author
of the tags, and in seotools `SEOTools::setTitle()` also sets the `name` in the JSON-LD.

What each one prints on a page that only has the directive or the call, and nothing set:

- Structured Data, laravel/head: nothing.
- laravel-seo: a title taken from the address, the canonical of the current address, `robots`, Open Graph and Twitter tags.
- seokit: the same kind of tags, with the site name of Laravel and the values of its configuration file.
- seotools: the title and description of its configuration file, in the tags and in the JSON-LD.

The last three give you tags with no work, and you review their configuration before publishing. The first two wait for you
to say what the page is.

For the row about checks, each package received a relative address and `pt_BR` as a language code. Structured Data writes
the code as `pt-BR` and reports the relative address as an error. laravel/head turns a relative canonical into a complete
one. The others print the values as they came.

## Where each one runs

| | Structured Data | spatie/schema-org | laravel/head | laravel-seo | seokit | seotools |
|---|---|---|---|---|---|---|
| Plain PHP, without Laravel | yes | yes | no | no | no | no |
| Minimum PHP | 8.3 | 8.4 | 8.3 | 8.2 | 8.3 | 8.1 |
| Minimum Laravel | 12, optional | does not use it | 13.17 | 11.11 | 11 | 10 |
| Published by the Laravel team | no | no | yes | no | no | no |

The minimums are the ones each package declares. On Laravel 12, Composer refused `laravel/head`. With the platform set to PHP 8.3, Composer chose `spatie/schema-org` 4.0.2 instead of 5.0.3.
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
- Metadata can be set on a route or a group of routes, and each error status can have its own.
- With Inertia installed, the head is shared as a `head` prop without any setup in PHP. Here you send the prop and create one
  component.
- A relative canonical address is completed, and the scheme can be forced.
- Its schema objects have `when()`.

**ralphjsmit/laravel-seo**

- A model with `HasSEO` keeps title and robots in a database table.
- It reads the width and height of an image in the `public` folder.
- A favicon link and a sitemap link from the configuration.
- A page without any data still gets a title and a canonical address.
- It accepts PHP 8.2 and Laravel 11.

**larament/seokit**

- A model with `HasSeo` keeps the SEO fields in a database table.
- Methods for the properties of Open Graph types that here go through `property()`: books, music, movies and series.
- Pagination and AMP links.
- An `artisan seokit:install` command, and Laravel 11.

**artesaos/seotools**

- It accepts PHP 8.1 and Laravel 10, and has instructions for Lumen.
- Methods for the Open Graph types of books, music, movies, series and places.
- An option that writes the attribute Inertia uses in every tag.
- `keywords`, and links to the previous and next page.
- Its facades are `Macroable`.

## When to choose another package

- **You want icons, manifest, preload and metadata on the routes of a Laravel 13 application**: `laravel/head`. Its structured
  data covers common types, without the checks against Google's rules.
- **You want to edit title and description per record in the database**: `ralphjsmit/laravel-seo` or
  `larament/seokit`.
- **Your application is in Laravel 10**: `artesaos/seotools`.
- **You already build your types with `spatie/schema-org`**, or you only need a type builder and run PHP 8.4: stay with
  it, unless you want recipes or the checks against Google's rules.

Structured Data can be used next to any of them. Its meta tags are optional: let the other package write the tags and this
one the structured data, and leave `@metaTags` out. Do not describe the same thing twice on a page, once in each.

If something here is out of date, please
[open an issue](https://github.com/wilderamorim/structured-data/issues).
