Generated from the rules of the `video` profile, which follow [this Google page](https://developers.google.com/search/docs/appearance/structured-data/video), checked on 2026-12-28.

- At least one of these is recommended: `contentUrl` or `embedUrl`.
- At least one of these is recommended: `creator` or `author`.

| Property | Level | What it is | Value |
|---|---|---|---|
| `name` | **Required** | Name | Text |
| `thumbnailUrl` | **Required** | Image that stands for the video | Absolute URL |
| `uploadDate` | **Required** | When the video was published | ISO 8601 date with year, month and day, such as `2026-12-28` or `2026-12-28T09:30:00-03:00` |
| `description` | Recommended | Text about the item | Text or `TextObject` |
| `duration` | Recommended | How long it lasts | ISO 8601 duration, such as `PT1H30M` |
| `interactionStatistic` | Recommended | Counters, such as likes and views | `InteractionCounter` |
| `contentUrl` | At least one recommended, see above | Address of the file itself | Absolute URL |
| `embedUrl` | At least one recommended, see above | Address of the player | Absolute URL |
| `creator` | At least one recommended, see above | Who made it | `Organization` or `Person` |
| `author` | At least one recommended, see above | Who wrote it | `Organization` or `Person` |
| `expires` | Optional | When the video goes away | ISO 8601 date with year, month and day, such as `2026-12-28` or `2026-12-28T09:30:00-03:00` |

::: details Inside `creator`

- At least one of these is **required**: `name` or `alternateName`.

| Property | Level | What it is | Value |
|---|---|---|---|
| `url` | Recommended | Address of the page | Absolute URL |
| `name` | **At least one**, see above | Name | Text |
| `alternateName` | **At least one**, see above | Another name it is known by | Text |

:::

::: details Inside `author`

- At least one of these is **required**: `name` or `alternateName`.

| Property | Level | What it is | Value |
|---|---|---|---|
| `url` | Recommended | Address of the page | Absolute URL |
| `name` | **At least one**, see above | Name | Text |
| `alternateName` | **At least one**, see above | Another name it is known by | Text |

:::

::: details Inside `interactionStatistic`

| Property | Level | What it is | Value |
|---|---|---|---|
| `interactionType` | Recommended | What is counted: likes, views, follows | `Action` |
| `userInteractionCount` | Recommended | The number | Number |

:::

::: details Inside `publication`, when it is `BroadcastEvent`

| Property | Level | What it is | Value |
|---|---|---|---|
| `isLiveBroadcast` | **Required** | Whether it is, was or will be live | True or false |
| `startDate` | **Required** | When it starts | ISO 8601 date with year, month and day, such as `2026-12-28` or `2026-12-28T09:30:00-03:00` |
| `endDate` | Recommended | When it ends | ISO 8601 date with year, month and day, such as `2026-12-28` or `2026-12-28T09:30:00-03:00` |

:::

::: details Inside `hasPart`, when it is `Clip`

| Property | Level | What it is | Value |
|---|---|---|---|
| `name` | **Required** | Name | Text |
| `startOffset` | **Required** | Second where the clip starts | Number |
| `url` | **Required** | Address of the page | Absolute URL |
| `endOffset` | Recommended | Second where the clip ends | Number |

:::

::: details Inside `potentialAction`, when it is `SeekToAction`

| Property | Level | What it is | Value |
|---|---|---|---|
| `target` | **Required** | The address of the action | URL with `{seek_to_second_number}` in it when `target` is not a `EntryPoint` |
| `startOffset-input` | **Required** | Describes the second Google sends | Only `required name=seek_to_second_number` |
| `target.urlTemplate` | Optional | Address the action opens | URL with `{seek_to_second_number}` in it when `target` is a `EntryPoint` |

:::
