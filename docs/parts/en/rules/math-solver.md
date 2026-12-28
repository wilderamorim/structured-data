Generated from the rules of the `math-solver` profile, which follow [this Google page](https://developers.google.com/search/docs/appearance/structured-data/math-solvers), checked on 2026-12-28.

| Property | Level | What it is | Value |
|---|---|---|---|
| `learningResourceType` | **Required** | Fixed value for math solvers | Only `Math solver` |
| `potentialAction` | **Required** | What can be done from here | `Action` |
| `url` | **Required** | Address of the page | Absolute URL |
| `usageInfo` | **Required** | Page with the privacy policy | Absolute URL |
| `inLanguage` | Recommended | Language | `Language` or text |

::: details Inside `potentialAction`, when it is `SolveMathAction`

| Property | Level | What it is | Value |
|---|---|---|---|
| `target` | **Required** | The address of the action | URL with `{math_expression_string}` in it when `target` is not a `EntryPoint` |
| `mathExpression-input` | **Required** | Describes the expression Google sends | Text |
| `eduQuestionType` | Recommended | Kind of question | Text |

:::
