Generated from the rules of the `faq-page` profile, which follow [this Google page](https://developers.google.com/search/docs/appearance/structured-data/faqpage), checked on 2026-12-28.

| Property | Level | What it is | Value |
|---|---|---|---|
| `mainEntity` | **Required** | The questions | `Thing` |

::: details Inside `mainEntity`, when it is `Question`

| Property | Level | What it is | Value |
|---|---|---|---|
| `name` | **Required** | The question | Text |
| `acceptedAnswer` | **Required** | The right or accepted answer | `Answer` or `ItemList` |
| `acceptedAnswer.text` | **Required** | The text | Text |

:::
