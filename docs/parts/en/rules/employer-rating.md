Generated from the rules of the `employer-rating` profile, which follow [this Google page](https://developers.google.com/search/docs/appearance/structured-data/employer-rating), checked on 2026-12-28.

- At least one of these is **required**: `ratingCount` or `reviewCount`.

| Property | Level | What it is | Value |
|---|---|---|---|
| `itemReviewed` | **Required** | What was rated | `Thing` |
| `ratingValue` | **Required** | The rating | Number or text |
| `bestRating` | Recommended | Top of the rating scale, 5 when left out | Number |
| `worstRating` | Recommended | Bottom of the rating scale, 1 when left out | Number |
| `ratingCount` | **At least one**, see above | How many ratings there are | Number |
| `reviewCount` | **At least one**, see above | How many written reviews there are | Number |
| `itemReviewed.@type` | Optional | The schema.org type | Only `Organization` |

::: details Inside `itemReviewed`

| Property | Level | What it is | Value |
|---|---|---|---|
| `name` | **Required** | Name | Text |

:::
