Generated from the rules of the `aggregate-rating` profile, which follow [this Google page](https://developers.google.com/search/docs/appearance/structured-data/review-snippet), checked on 2026-12-28.

| Property | What it is | Level | Format |
|---|---|---|---|
| `itemReviewed` | What was rated | **Required** |  |
| `itemReviewed.name` | Name | **Required** |  |
| `itemReviewed.@type` | The schema.org type | **Required** |  |
| `ratingValue` | The rating | **Required** |  |
| `bestRating` | Top of the rating scale, 5 when left out | Recommended |  |
| `worstRating` | Bottom of the rating scale, 1 when left out | Recommended |  |
| `ratingCount` | How many ratings there are | **Required**: this or `reviewCount` |  |
| `reviewCount` | How many written reviews there are | **Required**: this or `ratingCount` |  |
