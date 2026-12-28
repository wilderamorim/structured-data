Generated from the rules of the `review` profile, which follow [this Google page](https://developers.google.com/search/docs/appearance/structured-data/review-snippet), checked on 2026-12-28.

| Property | Level | What it is | Value |
|---|---|---|---|
| `author` | **Required** | Who wrote it | `Organization` or `Person` |
| `reviewRating` | **Required** | The rating given | `Rating` |
| `itemReviewed` | **Required** | What was rated | `Thing` |
| `itemReviewed.name` | **Required** | Name | Text |
| `itemReviewed.@type` | **Required** | The schema.org type | One of `Book`, `Course`, `CreativeWorkSeason`, `CreativeWorkSeries`, `Episode`, `Event`, `Game`, `HowTo`, `LocalBusiness`, `MediaObject`, `Movie`, `MusicPlaylist`, `MusicRecording`, `Organization`, `Product`, `Recipe`, `SoftwareApplication` |
| `datePublished` | Recommended | When it was published | ISO 8601 date with year, month and day, such as `2026-12-28` or `2026-12-28T09:30:00-03:00` |
| `author.name` | Optional | Name | Shorter than 100 characters |

::: details Inside `author`

| Property | Level | What it is | Value |
|---|---|---|---|
| `name` | **Required** | Name | Text |

:::

::: details Inside `reviewRating`

| Property | Level | What it is | Value |
|---|---|---|---|
| `ratingValue` | **Required** | The rating | Number or text |
| `bestRating` | Recommended | Top of the rating scale, 5 when left out | Number or text |
| `worstRating` | Recommended | Bottom of the rating scale, 1 when left out | Number or text |

:::
