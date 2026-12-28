---
description: "One post of a blog. It is an article with a more exact type, so everything about articles is valid here."
---

# Blog post

One post of a blog. It is an [article](./article) with a more exact type, so everything about articles is valid here.

## Example

<<< ../../examples/recipes/blog-post.php

## The JSON it produces

<<< ../parts/json/blog-post.json

## What Google does with it

The same as for an article: Google may show a better title, image and date. No property is required.

## Good to know

- The list of posts of the blog does not need this markup. Put it on the page of each post.
- Change `dateModified` when the text really changes, not on every deploy.

## Properties

`validate()` checks these. "Required" is what Google needs for the feature. "Recommended" can be left out. The rules of
a property inside another one, such as `offers.price`, count only when the outer one is there.

<!--@include: ../parts/en/rules/article.md-->

## Methods

The methods of `StructuredData::blogPost()`. Empty values are left out, and [How recipes work](../guide/recipes)
explains the rest. For any other property of schema.org, use `with()`.

<!--@include: ../parts/en/methods/blog-post.md-->

## Official pages

- [Google documentation](https://developers.google.com/search/docs/appearance/structured-data/article)
- [`BlogPosting` on schema.org](https://schema.org/BlogPosting)
