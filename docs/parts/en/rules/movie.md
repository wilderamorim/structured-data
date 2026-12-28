Generated from the rules of the `movie` profile, which follow [this Google page](https://developers.google.com/search/docs/appearance/structured-data/movie), checked on 2026-12-28.

| Property | What it is | Level | Format |
|---|---|---|---|
| `image` | Image address, or an image node | **Required** | Absolute URL |
| `name` | Name | **Required** |  |
| `aggregateRating` | Average of the ratings on the page | Recommended |  |
| `dateCreated` | Release date | Recommended | Full ISO 8601 date |
| `director` | Director | Recommended |  |
| `review` | Reviews shown on the page | Recommended |  |

::: details Inside `director`

Plain text is accepted too. When it is a node:

| Property | What it is | Level | Format |
|---|---|---|---|
| `name` | Name | Recommended |  |

:::

::: details Inside `aggregateRating`

| Property | What it is | Level | Format |
|---|---|---|---|
| `ratingValue` | The rating | **Required** |  |
| `bestRating` | Top of the rating scale, 5 when left out | Recommended |  |
| `worstRating` | Bottom of the rating scale, 1 when left out | Recommended |  |
| `ratingCount` | How many ratings there are | **Required**: this or `reviewCount` |  |
| `reviewCount` | How many written reviews there are | **Required**: this or `ratingCount` |  |

:::

::: details Inside `review`

| Property | What it is | Level | Format |
|---|---|---|---|
| `author` | Who wrote it | **Required** |  |
| `reviewRating` | The rating given | **Required** |  |
| `datePublished` | When it was published | Recommended | Full ISO 8601 date |
| `author.name` | Name | **Required** | Shorter than 100 characters |
| `reviewRating.ratingValue` | The rating | **Required** |  |
| `reviewRating.bestRating` | Top of the rating scale, 5 when left out | Recommended |  |
| `reviewRating.worstRating` | Bottom of the rating scale, 1 when left out | Recommended |  |

:::
