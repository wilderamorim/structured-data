---
description: "A thread that a user started and others answered, or a post of a social network."
---

# Discussion forum

A thread that a user started and others answered, or a post of a social network.

## Example

<<< ../../examples/recipes/discussion-forum.php

## The JSON it produces

<<< ../parts/json/discussion-forum.json

## What Google does with it

Google can show it in the results about discussions and forums.

## Good to know

- It is for what users write. A text of the site itself, with comments below, is an [article](./article).
- When the thread is a question and its answers, use the [question page](./qa-page).
- Keep the comments in the order of the page. Answers to a comment go in `replies`.
- For a social network, call `type('SocialMediaPosting')`.

## Properties

`validate()` checks these. "Required" is what Google needs for the feature. "Recommended" can be left out. The rules of
a property inside another one, such as `offers.price`, count only when the outer one is there.

<!--@include: ../parts/en/rules/discussion-forum.md-->

## Methods

The methods of `StructuredData::discussionForum()`. Empty values are left out, and [How recipes work](../guide/recipes)
explains the rest. For any other property of schema.org, use `with()`.

<!--@include: ../parts/en/methods/discussion-forum.md-->

## Official pages

- [Google documentation](https://developers.google.com/search/docs/appearance/structured-data/discussion-forum)
- [`DiscussionForumPosting` on schema.org](https://schema.org/DiscussionForumPosting)
