Generated from the rules of the `movie` profile, which follow [this Google page](https://developers.google.com/search/docs/appearance/structured-data/movie), checked on 2026-12-28.

| Property | Level | What it is | Value |
|---|---|---|---|
| `image` | **Required** | Image address, or an image node | Absolute URL |
| `name` | **Required** | Name | Text |
| `aggregateRating` | Recommended | Average of the ratings on the page | `AggregateRating` |
| `dateCreated` | Recommended | Release date | ISO 8601 date with year, month and day, such as `2026-12-28` or `2026-12-28T09:30:00-03:00` |
| `director` | Recommended | Director | `Person` |
| `review` | Recommended | Reviews shown on the page | `Review` |

::: details Inside `director`

Plain text is accepted too. When it is a node:

| Property | Level | What it is | Value |
|---|---|---|---|
| `name` | Recommended | Name | Text |

:::

::: details Inside `aggregateRating`

- At least one of these is **required**: `ratingCount` or `reviewCount`.

| Property | Level | What it is | Value |
|---|---|---|---|
| `ratingValue` | **Required** | The rating | Number or text |
| `bestRating` | Recommended | Top of the rating scale, 5 when left out | Number or text |
| `worstRating` | Recommended | Bottom of the rating scale, 1 when left out | Number or text |
| `ratingCount` | **At least one**, see above | How many ratings there are | Whole number |
| `reviewCount` | **At least one**, see above | How many written reviews there are | Whole number |

:::

::: details Inside `review`

| Property | Level | What it is | Value |
|---|---|---|---|
| `author` | **Required** | Who wrote it | `Organization` or `Person` |
| `reviewRating` | **Required** | The rating given | `Rating` |
| `datePublished` | Recommended | When it was published | ISO 8601 date with year, month and day, such as `2026-12-28` or `2026-12-28T09:30:00-03:00` |
| `author.name` | **Required** | Name | Shorter than 100 characters |
| `reviewRating.ratingValue` | **Required** | The rating | Number or text |
| `reviewRating.bestRating` | Recommended | Top of the rating scale, 5 when left out | Number or text |
| `reviewRating.worstRating` | Recommended | Bottom of the rating scale, 1 when left out | Number or text |

:::
