Generated from the rules of the `quiz` profile, which follow [this Google page](https://developers.google.com/search/docs/appearance/structured-data/education-qa), checked on 2026-12-28.

| Property | What it is | Level | Format |
|---|---|---|---|
| `hasPart` | The cards | **Required** |  |
| `about.name` | Name | Recommended |  |
| `educationalAlignment` | Subject and school level | Recommended |  |

::: details Inside `hasPart`, when it is `Question`

| Property | What it is | Level | Format |
|---|---|---|---|
| `acceptedAnswer` | The right or accepted answer | **Required** |  |
| `eduQuestionType` | Kind of question | **Required** | Only `Flashcard` |
| `text` | The text | **Required** |  |
| `acceptedAnswer.text` | The text | **Required** |  |

:::

::: details Inside `educationalAlignment`

| Property | What it is | Level | Format |
|---|---|---|---|
| `alignmentType` | How the cards relate to the subject or level | Recommended |  |
| `targetName` | Name of the subject or level | Recommended |  |

:::
