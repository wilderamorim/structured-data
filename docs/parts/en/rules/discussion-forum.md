Generated from the rules of the `discussion-forum` profile, which follow [this Google page](https://developers.google.com/search/docs/appearance/structured-data/discussion-forum), checked on 2026-12-28.

- At least one of these is **required**: `text`, `image`, `video` or `url`.
- At least one of these is recommended: `text`, `image` or `video`.

| Property | Level | What it is | Value |
|---|---|---|---|
| `author` | **Required** | Who wrote it | `Organization` or `Person` |
| `datePublished` | **Required** | When it was published | ISO 8601 date with year, month and day, such as `2026-12-28` or `2026-12-28T09:30:00-03:00` |
| `url` | Recommended<br>**At least one**, see above | Address of the page | Absolute URL |
| `text` | **At least one**, see above<br>At least one recommended, see above | The text | Text |
| `image` | **At least one**, see above<br>At least one recommended, see above | Image address, or an image node | Absolute URL |
| `video` | **At least one**, see above<br>At least one recommended, see above | Video | `Clip` or `VideoObject` |
| `dateModified` | Optional | Last change | ISO 8601 date with year, month and day, such as `2026-12-28` or `2026-12-28T09:30:00-03:00` |
| `commentCount` | Optional | How many comments there are | Number |
| `digitalSourceType` | Optional | Says that a machine wrote it | One of `TrainedAlgorithmicMediaDigitalSource`, `AlgorithmicMediaDigitalSource` |
| `creativeWorkStatus` | Optional | Says that the text was deleted | Only `Deleted` |

::: details Inside `author`

| Property | Level | What it is | Value |
|---|---|---|---|
| `name` | **Required** | Name | Text |
| `url` | Recommended | Address of the page | Absolute URL |

:::

::: details Inside `interactionStatistic`

| Property | Level | What it is | Value |
|---|---|---|---|
| `interactionType` | **Required** | What is counted: likes, views, follows | `Action` |
| `userInteractionCount` | **Required** | The number | Number |

:::

::: details Inside `comment`

- At least one of these is **required**: `text`, `image` or `video` when `creativeWorkStatus` is not `Deleted`.

| Property | Level | What it is | Value |
|---|---|---|---|
| `author` | **Required** | Who wrote it | `Organization` or `Person` |
| `datePublished` | **Required** | When it was published | ISO 8601 date with year, month and day, such as `2026-12-28` or `2026-12-28T09:30:00-03:00` |
| `dateModified` | Optional | Last change | ISO 8601 date with year, month and day, such as `2026-12-28` or `2026-12-28T09:30:00-03:00` |
| `url` | Optional | Address of the page | Absolute URL |
| `commentCount` | Optional | How many comments there are | Number |
| `digitalSourceType` | Optional | Says that a machine wrote it | One of `TrainedAlgorithmicMediaDigitalSource`, `AlgorithmicMediaDigitalSource` |
| `creativeWorkStatus` | Optional | Says that the text was deleted | Only `Deleted` |
| `text` | **At least one**, see above | The text | Text |
| `image` | **At least one**, see above | Image address, or an image node | Absolute URL |
| `video` | **At least one**, see above | Video | `Clip` or `VideoObject` |

:::

Inside `comment.author`: the same rules as inside `author`.

Inside `comment.interactionStatistic`: the same rules as inside `interactionStatistic`.

Inside `comment.comment`: the same rules as inside `comment`.
