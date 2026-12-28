Generated from the rules of the `profile-page` profile, which follow [this Google page](https://developers.google.com/search/docs/appearance/structured-data/profile-page), checked on 2026-12-28.

| Property | Level | What it is | Value |
|---|---|---|---|
| `mainEntity` | **Required** | The person or organization of the profile | `Thing` |
| `dateCreated` | Recommended | When it was created | ISO 8601 date with year, month and day, such as `2026-12-28` or `2026-12-28T09:30:00-03:00` |
| `dateModified` | Recommended | Last change | ISO 8601 date with year, month and day, such as `2026-12-28` or `2026-12-28T09:30:00-03:00` |
| `mainEntity.@type` | Optional | The schema.org type | One of `Person`, `Organization` |

::: details Inside `mainEntity`

- At least one of these is **required**: `name` or `alternateName`.

| Property | Level | What it is | Value |
|---|---|---|---|
| `agentInteractionStatistic` | Recommended | What the person did on the site, such as posts written | `InteractionCounter` |
| `alternateName` | Recommended<br>**At least one**, see above | Another name it is known by | Text |
| `description` | Recommended | Text about the item | Text or `TextObject` |
| `identifier` | Recommended | A code that identifies it | `PropertyValue`, text or URL |
| `image` | Recommended | Image address, or an image node | Absolute URL |
| `interactionStatistic` | Recommended | Counters, such as likes and views | `InteractionCounter` |
| `sameAs` | Recommended | Other pages about the same thing, such as profiles | Absolute URL |
| `name` | **At least one**, see above | Name | Text |

:::
