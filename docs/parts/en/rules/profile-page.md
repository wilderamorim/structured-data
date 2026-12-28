Generated from the rules of the `profile-page` profile, which follow [this Google page](https://developers.google.com/search/docs/appearance/structured-data/profile-page), checked on 2026-12-28.

| Property | What it is | Level | Format |
|---|---|---|---|
| `mainEntity` | The person or organization of the profile | **Required** |  |
| `dateCreated` | When it was created | Recommended | Full ISO 8601 date |
| `dateModified` | Last change | Recommended | Full ISO 8601 date |

::: details Inside `mainEntity`

| Property | What it is | Level | Format |
|---|---|---|---|
| `agentInteractionStatistic` | What the person did on the site, such as posts written | Recommended |  |
| `alternateName` | Another name it is known by | Recommended<br>**Required**: this or `name` |  |
| `description` | Text about the item | Recommended |  |
| `identifier` | A code that identifies it | Recommended |  |
| `image` | Image address, or an image node | Recommended | Absolute URL |
| `interactionStatistic` | Counters, such as likes and views | Recommended |  |
| `sameAs` | Other pages about the same thing, such as profiles | Recommended | Absolute URL |
| `name` | Name | **Required**: this or `alternateName` |  |

:::
