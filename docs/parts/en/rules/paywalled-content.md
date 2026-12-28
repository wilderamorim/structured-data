Generated from the rules of the `paywalled-content` profile, which follow [this Google page](https://developers.google.com/search/docs/appearance/structured-data/paywalled-content), checked on 2026-12-28.

| Property | Level | What it is | Value |
|---|---|---|---|
| `isAccessibleForFree` | **Required** | Whether it is free to read or use | True or false |
| `hasPart` | Recommended | The sections behind the paywall | `CreativeWork` |

::: details Inside `hasPart`, when it is `WebPageElement`

| Property | Level | What it is | Value |
|---|---|---|---|
| `@type` | Recommended | The schema.org type | Name of a schema.org type |
| `isAccessibleForFree` | Recommended | Whether it is free to read or use | True or false |
| `cssSelector` | Recommended | CSS selector of the part of the page | Class selector, such as `.paywall` |

:::
