Generated from the rules of the `discussion-forum` profile, which follow [this Google page](https://developers.google.com/search/docs/appearance/structured-data/discussion-forum), checked on 2026-12-28.

| Property | What it is | Level | Format |
|---|---|---|---|
| `author` | Who wrote it | **Required** |  |
| `datePublished` | When it was published | **Required** | Full ISO 8601 date |
| `url` | Address of the page | Recommended<br>**Required**: this or `text`, `image`, `video` | Absolute URL |
| `text` | The text | **Required**: this or `image`, `video`, `url`<br>Recommended: this or `image`, `video` |  |
| `image` | Image address, or an image node | **Required**: this or `text`, `video`, `url`<br>Recommended: this or `text`, `video` | Absolute URL |
| `video` | Video | **Required**: this or `text`, `image`, `url`<br>Recommended: this or `text`, `image` |  |
| `dateModified` | Last change | Optional | Full ISO 8601 date |
| `commentCount` | How many comments there are | Optional | Number |
| `digitalSourceType` | Says that a machine wrote it | Optional | One of `TrainedAlgorithmicMediaDigitalSource`, `AlgorithmicMediaDigitalSource` |
| `creativeWorkStatus` | Says that the text was deleted | Optional | Only `Deleted` |

::: details Inside `author`

| Property | What it is | Level | Format |
|---|---|---|---|
| `name` | Name | **Required** |  |
| `url` | Address of the page | Recommended | Absolute URL |

:::

::: details Inside `interactionStatistic`

| Property | What it is | Level | Format |
|---|---|---|---|
| `interactionType` | What is counted: likes, views, follows | **Required** |  |
| `userInteractionCount` | The number | **Required** | Number |

:::

::: details Inside `comment`

| Property | What it is | Level | Format |
|---|---|---|---|
| `author` | Who wrote it | **Required** |  |
| `datePublished` | When it was published | **Required** | Full ISO 8601 date |
| `dateModified` | Last change | Optional | Full ISO 8601 date |
| `url` | Address of the page | Optional | Absolute URL |
| `commentCount` | How many comments there are | Optional | Number |
| `digitalSourceType` | Says that a machine wrote it | Optional | One of `TrainedAlgorithmicMediaDigitalSource`, `AlgorithmicMediaDigitalSource` |
| `creativeWorkStatus` | Says that the text was deleted | Optional | Only `Deleted` |
| `text` | The text | **Required**: this or `image`, `video` when `creativeWorkStatus` is missing |  |
| `image` | Image address, or an image node | **Required**: this or `text`, `video` when `creativeWorkStatus` is missing | Absolute URL |
| `video` | Video | **Required**: this or `text`, `image` when `creativeWorkStatus` is missing |  |

:::

Inside `comment.author`: the same rules as inside `author`.

Inside `comment.interactionStatistic`: the same rules as inside `interactionStatistic`.

Inside `comment.comment`: the same rules as inside `comment`.
