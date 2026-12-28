Generated from the rules of the `paywalled-content` profile, which follow [this Google page](https://developers.google.com/search/docs/appearance/structured-data/paywalled-content), checked on 2026-12-28.

| Property | What it is | Level | Format |
|---|---|---|---|
| `isAccessibleForFree` | Whether it is free to read or use | **Required** |  |
| `hasPart` | The sections behind the paywall | Recommended |  |

::: details Inside `hasPart`, when it is `WebPageElement`

| Property | What it is | Level | Format |
|---|---|---|---|
| `@type` | The schema.org type | Recommended |  |
| `isAccessibleForFree` | Whether it is free to read or use | Recommended |  |
| `cssSelector` | CSS selector of the part of the page | Recommended | Class selector, such as `.paywall` |

:::
