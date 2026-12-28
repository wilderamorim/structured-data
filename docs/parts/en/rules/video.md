Generated from the rules of the `video` profile, which follow [this Google page](https://developers.google.com/search/docs/appearance/structured-data/video), checked on 2026-12-28.

| Property | What it is | Level | Format |
|---|---|---|---|
| `name` | Name | **Required** |  |
| `thumbnailUrl` | Image that stands for the video | **Required** | Absolute URL |
| `uploadDate` | When the video was published | **Required** | Full ISO 8601 date |
| `description` | Text about the item | Recommended |  |
| `duration` | How long it lasts | Recommended | ISO 8601 duration, such as `PT1H30M` |
| `interactionStatistic` | Counters, such as likes and views | Recommended |  |
| `contentUrl` | Address of the file itself | Recommended: this or `embedUrl` | Absolute URL |
| `embedUrl` | Address of the player | Recommended: this or `contentUrl` | Absolute URL |
| `creator` | Who made it | Recommended: this or `author` |  |
| `author` | Who wrote it | Recommended: this or `creator` |  |
| `expires` | When the video goes away | Optional | Full ISO 8601 date |

::: details Inside `creator`

| Property | What it is | Level | Format |
|---|---|---|---|
| `url` | Address of the page | Recommended | Absolute URL |
| `name` | Name | **Required**: this or `alternateName` |  |
| `alternateName` | Another name it is known by | **Required**: this or `name` |  |

:::

::: details Inside `author`

| Property | What it is | Level | Format |
|---|---|---|---|
| `url` | Address of the page | Recommended | Absolute URL |
| `name` | Name | **Required**: this or `alternateName` |  |
| `alternateName` | Another name it is known by | **Required**: this or `name` |  |

:::

::: details Inside `interactionStatistic`

| Property | What it is | Level | Format |
|---|---|---|---|
| `interactionType` | What is counted: likes, views, follows | Recommended |  |
| `userInteractionCount` | The number | Recommended | Number |

:::

::: details Inside `publication`, when it is `BroadcastEvent`

| Property | What it is | Level | Format |
|---|---|---|---|
| `isLiveBroadcast` | Whether it is, was or will be live | **Required** |  |
| `startDate` | When it starts | **Required** | Full ISO 8601 date |
| `endDate` | When it ends | **Required** | Full ISO 8601 date |

:::

::: details Inside `hasPart`, when it is `Clip`

| Property | What it is | Level | Format |
|---|---|---|---|
| `name` | Name | **Required** |  |
| `startOffset` | Second where the clip starts | **Required** | Number |
| `url` | Address of the page | **Required** | Absolute URL |
| `endOffset` | Second where the clip ends | Recommended | Number |

:::

::: details Inside `potentialAction`, when it is `SeekToAction`

| Property | What it is | Level | Format |
|---|---|---|---|
| `target` | The address of the action | **Required** | URL with `{seek_to_second_number}` in it when `target` is not a `EntryPoint` |
| `startOffset-input` | Describes the second Google sends | **Required** |  |

:::
