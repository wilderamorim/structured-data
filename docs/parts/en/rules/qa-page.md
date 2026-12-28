Generated from the rules of the `qa-page` profile, which follow [this Google page](https://developers.google.com/search/docs/appearance/structured-data/qapage), checked on 2026-12-28.

| Property | What it is | Level | Format |
|---|---|---|---|
| `mainEntity` | The question | **Required** |  |

::: details Inside `mainEntity`, when it is `Question`

| Property | What it is | Level | Format |
|---|---|---|---|
| `name` | The question, in short | **Required** |  |
| `answerCount` | How many answers there are | **Required** | Number |
| `author` | Who wrote it | Recommended | Plain text is accepted too |
| `datePublished` | When it was published | Recommended | Full ISO 8601 date |
| `text` | The text | Recommended |  |
| `upvoteCount` | Votes in favor | Recommended | Number |
| `dateModified` | Last change | Optional | Full ISO 8601 date |
| `commentCount` | How many comments there are | Optional | Number |
| `digitalSourceType` | Says that a machine wrote it | Optional | One of `TrainedAlgorithmicMediaDigitalSource`, `AlgorithmicMediaDigitalSource` |
| `acceptedAnswer` | The right or accepted answer | **Required**: this or `suggestedAnswer` when `answerCount` is above `0` |  |
| `suggestedAnswer` | The other answers | **Required**: this or `acceptedAnswer` when `answerCount` is above `0` |  |
| `author.name` | Name | Recommended |  |
| `author.url` | Address of the page | Recommended | Absolute URL |
| `comment.text` | The text | **Required** |  |
| `comment.author` | Who wrote it | Recommended | Plain text is accepted too |
| `comment.datePublished` | When it was published | Recommended | Full ISO 8601 date |
| `comment.dateModified` | Last change | Optional | Full ISO 8601 date |
| `comment.digitalSourceType` | Says that a machine wrote it | Optional | One of `TrainedAlgorithmicMediaDigitalSource`, `AlgorithmicMediaDigitalSource` |
| `comment.author.name` | Name | Recommended |  |
| `comment.author.url` | Address of the page | Recommended | Absolute URL |
| `acceptedAnswer.text` | The text | **Required** |  |
| `acceptedAnswer.author` | Who wrote it | Recommended | Plain text is accepted too |
| `acceptedAnswer.datePublished` | When it was published | Recommended | Full ISO 8601 date |
| `acceptedAnswer.url` | Address of the page | Recommended | Absolute URL |
| `acceptedAnswer.dateModified` | Last change | Optional | Full ISO 8601 date |
| `acceptedAnswer.upvoteCount` | Votes in favor | Optional | Number |
| `acceptedAnswer.commentCount` | How many comments there are | Optional | Number |
| `acceptedAnswer.digitalSourceType` | Says that a machine wrote it | Optional | One of `TrainedAlgorithmicMediaDigitalSource`, `AlgorithmicMediaDigitalSource` |
| `acceptedAnswer.author.name` | Name | Recommended |  |
| `acceptedAnswer.author.url` | Address of the page | Recommended | Absolute URL |
| `suggestedAnswer.text` | The text | **Required** |  |
| `suggestedAnswer.author` | Who wrote it | Recommended | Plain text is accepted too |
| `suggestedAnswer.datePublished` | When it was published | Recommended | Full ISO 8601 date |
| `suggestedAnswer.url` | Address of the page | Recommended | Absolute URL |
| `suggestedAnswer.dateModified` | Last change | Optional | Full ISO 8601 date |
| `suggestedAnswer.upvoteCount` | Votes in favor | Optional | Number |
| `suggestedAnswer.commentCount` | How many comments there are | Optional | Number |
| `suggestedAnswer.digitalSourceType` | Says that a machine wrote it | Optional | One of `TrainedAlgorithmicMediaDigitalSource`, `AlgorithmicMediaDigitalSource` |
| `suggestedAnswer.author.name` | Name | Recommended |  |
| `suggestedAnswer.author.url` | Address of the page | Recommended | Absolute URL |

:::

Inside `mainEntity.comment.comment`: the same rules as inside `mainEntity.comment`.

Inside `mainEntity.acceptedAnswer.comment`: the same rules as inside `mainEntity.comment`.

Inside `mainEntity.suggestedAnswer.comment`: the same rules as inside `mainEntity.comment`.
