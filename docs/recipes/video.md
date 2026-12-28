---
description: "A page where the video is the main thing, such as the page of one lesson or one trailer."
---

# Video

A page where the video is the main thing, such as the page of one lesson or one trailer.

## Example

<<< ../../examples/recipes/video.php

## The JSON it produces

<<< ../parts/json/video.json

## What Google does with it

Google can show the video with its image and duration, and with a list of key moments. A live broadcast can get a
"LIVE" badge.

## Good to know

- Give `contentUrl()`, the address of the file, when you have it. With a player of another site, use `embedUrl()`.
- `clip()` marks the moments you choose. `seekToAction()` lets Google find them. Use one of the two.
- The address in `clip()` has to open the video at that second.
- For a live video, use `liveBroadcast()` with the start and the end.

## Properties

`validate()` checks these. "Required" is what Google needs for the feature. "Recommended" can be left out. The rules of
a property inside another one, such as `offers.price`, count only when the outer one is there.

<!--@include: ../parts/en/rules/video.md-->

## Methods

The methods of `StructuredData::video()`. Empty values are left out, and [How recipes work](../guide/recipes)
explains the rest. For any other property of schema.org, use `with()`.

<!--@include: ../parts/en/methods/video.md-->

## Official pages

- [Google documentation](https://developers.google.com/search/docs/appearance/structured-data/video)
- [`VideoObject` on schema.org](https://schema.org/VideoObject)
