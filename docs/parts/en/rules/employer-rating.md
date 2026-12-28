Generated from the rules of the `employer-rating` profile, which follow [this Google page](https://developers.google.com/search/docs/appearance/structured-data/employer-rating), checked on 2026-12-28.

| Property | What it is | Level | Format |
|---|---|---|---|
| `itemReviewed` | What was rated | **Required** |  |
| `ratingValue` | The rating | **Required** |  |
| `bestRating` | Top of the rating scale, 5 when left out | Recommended | Number |
| `worstRating` | Bottom of the rating scale, 1 when left out | Recommended | Number |
| `ratingCount` | How many ratings there are | **Required**: this or `reviewCount` | Number |
| `reviewCount` | How many written reviews there are | **Required**: this or `ratingCount` | Number |

::: details Inside `itemReviewed`

| Property | What it is | Level | Format |
|---|---|---|---|
| `name` | Name | **Required** |  |

:::
