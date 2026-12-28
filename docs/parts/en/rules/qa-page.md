Generated from the rules of the `qa-page` profile, which follow [this Google page](https://developers.google.com/search/docs/appearance/structured-data/qapage), checked on 2026-12-28.

| Property | Level | What it is | Value |
|---|---|---|---|
| `mainEntity` | **Required** | The question | `Thing` |

::: details Inside `mainEntity`, when it is `Question`

- At least one of these is **required**: `acceptedAnswer` or `suggestedAnswer` when `answerCount` is above `0`.

| Property | Level | What it is | Value |
|---|---|---|---|
| `name` | **Required** | The question, in short | Text |
| `answerCount` | **Required** | How many answers there are | Whole number, zero or more |
| `author` | Recommended | Who wrote it | Plain text is accepted too |
| `datePublished` | Recommended | When it was published | ISO 8601 date with year, month and day, such as `2026-12-28` or `2026-12-28T09:30:00-03:00` |
| `text` | Recommended | The text | Text |
| `upvoteCount` | Recommended | Votes in favor | Number |
| `dateModified` | Optional | Last change | ISO 8601 date with year, month and day, such as `2026-12-28` or `2026-12-28T09:30:00-03:00` |
| `commentCount` | Optional | How many comments there are | Number |
| `digitalSourceType` | Optional | Says that a machine wrote it | One of `TrainedAlgorithmicMediaDigitalSource`, `AlgorithmicMediaDigitalSource` |
| `acceptedAnswer` | **At least one**, see above | The right or accepted answer | `Answer` or `ItemList` |
| `suggestedAnswer` | **At least one**, see above | The other answers | `Answer` or `ItemList` |
| `author.name` | Recommended | Name | Text |
| `author.url` | Recommended | Address of the page | Absolute URL |
| `comment.text` | **Required** | The text | Text |
| `comment.author` | Recommended | Who wrote it | Plain text is accepted too |
| `comment.datePublished` | Recommended | When it was published | ISO 8601 date with year, month and day, such as `2026-12-28` or `2026-12-28T09:30:00-03:00` |
| `comment.dateModified` | Optional | Last change | ISO 8601 date with year, month and day, such as `2026-12-28` or `2026-12-28T09:30:00-03:00` |
| `comment.digitalSourceType` | Optional | Says that a machine wrote it | One of `TrainedAlgorithmicMediaDigitalSource`, `AlgorithmicMediaDigitalSource` |
| `comment.author.name` | Recommended | Name | Text |
| `comment.author.url` | Recommended | Address of the page | Absolute URL |
| `acceptedAnswer.text` | **Required** | The text | Text |
| `acceptedAnswer.author` | Recommended | Who wrote it | Plain text is accepted too |
| `acceptedAnswer.datePublished` | Recommended | When it was published | ISO 8601 date with year, month and day, such as `2026-12-28` or `2026-12-28T09:30:00-03:00` |
| `acceptedAnswer.url` | Recommended | Address of the page | Absolute URL |
| `acceptedAnswer.dateModified` | Optional | Last change | ISO 8601 date with year, month and day, such as `2026-12-28` or `2026-12-28T09:30:00-03:00` |
| `acceptedAnswer.upvoteCount` | Optional | Votes in favor | Number |
| `acceptedAnswer.commentCount` | Optional | How many comments there are | Number |
| `acceptedAnswer.digitalSourceType` | Optional | Says that a machine wrote it | One of `TrainedAlgorithmicMediaDigitalSource`, `AlgorithmicMediaDigitalSource` |
| `acceptedAnswer.author.name` | Recommended | Name | Text |
| `acceptedAnswer.author.url` | Recommended | Address of the page | Absolute URL |
| `suggestedAnswer.text` | **Required** | The text | Text |
| `suggestedAnswer.author` | Recommended | Who wrote it | Plain text is accepted too |
| `suggestedAnswer.datePublished` | Recommended | When it was published | ISO 8601 date with year, month and day, such as `2026-12-28` or `2026-12-28T09:30:00-03:00` |
| `suggestedAnswer.url` | Recommended | Address of the page | Absolute URL |
| `suggestedAnswer.dateModified` | Optional | Last change | ISO 8601 date with year, month and day, such as `2026-12-28` or `2026-12-28T09:30:00-03:00` |
| `suggestedAnswer.upvoteCount` | Optional | Votes in favor | Number |
| `suggestedAnswer.commentCount` | Optional | How many comments there are | Number |
| `suggestedAnswer.digitalSourceType` | Optional | Says that a machine wrote it | One of `TrainedAlgorithmicMediaDigitalSource`, `AlgorithmicMediaDigitalSource` |
| `suggestedAnswer.author.name` | Recommended | Name | Text |
| `suggestedAnswer.author.url` | Recommended | Address of the page | Absolute URL |

:::

Inside `mainEntity.comment.comment`: the same rules as inside `mainEntity.comment`.

Inside `mainEntity.acceptedAnswer.comment`: the same rules as inside `mainEntity.comment`.

Inside `mainEntity.suggestedAnswer.comment`: the same rules as inside `mainEntity.comment`.
