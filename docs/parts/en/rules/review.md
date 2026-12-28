Generated from the rules of the `review` profile, which follow [this Google page](https://developers.google.com/search/docs/appearance/structured-data/review-snippet), checked on 2026-12-28.

| Property | What it is | Level | Format |
|---|---|---|---|
| `author` | Who wrote it | **Required** |  |
| `reviewRating` | The rating given | **Required** |  |
| `itemReviewed` | What was rated | **Required** |  |
| `itemReviewed.name` | Name | **Required** |  |
| `itemReviewed.@type` | The schema.org type | **Required** |  |
| `datePublished` | When it was published | Recommended | Full ISO 8601 date |
| `author.name` | Name | Optional | Shorter than 100 characters |

::: details Inside `author`

| Property | What it is | Level | Format |
|---|---|---|---|
| `name` | Name | **Required** |  |

:::

::: details Inside `reviewRating`

| Property | What it is | Level | Format |
|---|---|---|---|
| `ratingValue` | The rating | **Required** |  |
| `bestRating` | Top of the rating scale, 5 when left out | Recommended |  |
| `worstRating` | Bottom of the rating scale, 1 when left out | Recommended |  |

:::
