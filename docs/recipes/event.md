---
description: "Something with a date and a place: a concert, a race, a course that meets in person."
---

# Event

Something with a date and a place: a concert, a race, a course that meets in person.

## Example

<<< ../../examples/recipes/event.php

## The JSON it produces

<<< ../parts/json/event.json

## What Google does with it

Google can show it in its list of events, with date, place and tickets, in some countries, Brazil among them. It does
not show events that happen only online.

## Good to know

- Each event has its own page. A band on tour has one event for each city.
- Do not remove a cancelled event. Call `eventStatus('EventCancelled')` and keep the date.
- When the date changes, use `eventStatus('EventRescheduled')`, the new date in `startDate()` and the old one in
  `previousStartDate()`.
- If you do not know the time, give only the day: `2027-03-13`. Midnight would be wrong.

## Properties

`validate()` checks these. "Required" is what Google needs for the feature. "Recommended" can be left out. The rules of
a property inside another one, such as `offers.price`, count only when the outer one is there.

<!--@include: ../parts/en/rules/event.md-->

## Methods

The methods of `StructuredData::event()`. Empty values are left out, and [How recipes work](../guide/recipes)
explains the rest. For any other property of schema.org, use `with()`.

<!--@include: ../parts/en/methods/event.md-->

## Official pages

- [Google documentation](https://developers.google.com/search/docs/appearance/structured-data/event)
- [`Event` on schema.org](https://schema.org/Event)
