Generated from the rules of the `math-solver` profile, which follow [this Google page](https://developers.google.com/search/docs/appearance/structured-data/math-solvers), checked on 2026-12-28.

| Property | What it is | Level | Format |
|---|---|---|---|
| `learningResourceType` | Fixed value for math solvers | **Required** | Only `Math solver` |
| `potentialAction` | What can be done from here | **Required** |  |
| `url` | Address of the page | **Required** | Absolute URL |
| `usageInfo` | Page with the privacy policy | **Required** | Absolute URL |
| `inLanguage` | Language | Recommended |  |

::: details Inside `potentialAction`, when it is `SolveMathAction`

| Property | What it is | Level | Format |
|---|---|---|---|
| `target` | The address of the action | **Required** | URL with `{math_expression_string}` in it when `target` is not a `EntryPoint` |
| `mathExpression-input` | Describes the expression Google sends | **Required** |  |
| `eduQuestionType` | Kind of question | Recommended |  |

:::
