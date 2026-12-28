Generated from the rules of the `dataset` profile, which follow [this Google page](https://developers.google.com/search/docs/appearance/structured-data/dataset), checked on 2026-12-28.

| Property | Level | What it is | Value |
|---|---|---|---|
| `description` | **Required** | Text about the item | 50 to 5000 characters |
| `name` | **Required** | Name | Text |
| `creator` | Recommended | Who made it | `Organization` or `Person` |
| `identifier` | Recommended | A code that identifies it | `PropertyValue`, text or URL |
| `isAccessibleForFree` | Recommended | Whether it is free to read or use | True or false |
| `keywords` | Recommended | Search words | `DefinedTerm`, text or URL |
| `license` | Recommended | Page with the licence | Absolute URL |

::: details Inside `creator`

Plain text is accepted too. When it is a node:

| Property | Level | What it is | Value |
|---|---|---|---|
| `name` | Recommended | Name | Text |

:::

::: details Inside `funder`

Plain text is accepted too. When it is a node:

| Property | Level | What it is | Value |
|---|---|---|---|
| `name` | Recommended | Name | Text |

:::

::: details Inside `hasPart`, when it is `Dataset`

Plain text is accepted too. When it is a node:

| Property | Level | What it is | Value |
|---|---|---|---|
| `name` | **Required** | Name | Text |
| `description` | **Required** | Text about the item | 50 to 5000 characters |

:::

::: details Inside `isPartOf`, when it is `Dataset`

Plain text is accepted too. When it is a node:

| Property | Level | What it is | Value |
|---|---|---|---|
| `name` | **Required** | Name | Text |
| `description` | **Required** | Text about the item | 50 to 5000 characters |

:::

::: details Inside `distribution`, when it is `DataDownload`

| Property | Level | What it is | Value |
|---|---|---|---|
| `contentUrl` | **Required** | Address of the file itself | Absolute URL |
| `encodingFormat` | Recommended | File format, such as CSV | Text or URL |

:::
