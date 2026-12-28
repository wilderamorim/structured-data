Generated from the rules of the `quiz` profile, which follow [this Google page](https://developers.google.com/search/docs/appearance/structured-data/education-qa), checked on 2026-12-28.

| Property | Level | What it is | Value |
|---|---|---|---|
| `hasPart` | **Required** | The cards | `CreativeWork` |
| `about.name` | Recommended | Name | Text |
| `educationalAlignment` | Recommended | Subject and school level | `AlignmentObject` |

::: details Inside `hasPart`, when it is `Question`

| Property | Level | What it is | Value |
|---|---|---|---|
| `acceptedAnswer` | **Required** | The right or accepted answer | Only one when `eduQuestionType` is `flashcard` |
| `eduQuestionType` | **Required** | Kind of question | Only `Flashcard` |
| `text` | **Required** | The text | Text |
| `acceptedAnswer.@type` | Optional | The schema.org type | Only `Answer` |
| `acceptedAnswer.text` | **Required** | The text | Text |

:::

::: details Inside `educationalAlignment`

| Property | Level | What it is | Value |
|---|---|---|---|
| `alignmentType` | Recommended | How the cards relate to the subject or level | Text |
| `targetName` | Recommended | Name of the subject or level | Text |

:::
