Generated from the rules of the `dataset` profile, which follow [this Google page](https://developers.google.com/search/docs/appearance/structured-data/dataset), checked on 2026-12-28.

| Property | What it is | Level | Format |
|---|---|---|---|
| `description` | Text about the item | **Required** | 50 to 5000 characters |
| `name` | Name | **Required** |  |
| `creator` | Who made it | Recommended |  |
| `identifier` | A code that identifies it | Recommended |  |
| `isAccessibleForFree` | Whether it is free to read or use | Recommended |  |
| `keywords` | Search words | Recommended |  |
| `license` | Page with the licence | Recommended | Absolute URL |

::: details Inside `creator`

Plain text is accepted too. When it is a node:

| Property | What it is | Level | Format |
|---|---|---|---|
| `name` | Name | Recommended |  |

:::

::: details Inside `funder`

Plain text is accepted too. When it is a node:

| Property | What it is | Level | Format |
|---|---|---|---|
| `name` | Name | Recommended |  |

:::

::: details Inside `hasPart`, when it is `Dataset`

Plain text is accepted too. When it is a node:

| Property | What it is | Level | Format |
|---|---|---|---|
| `name` | Name | **Required** |  |
| `description` | Text about the item | **Required** | 50 to 5000 characters |

:::

::: details Inside `isPartOf`, when it is `Dataset`

Plain text is accepted too. When it is a node:

| Property | What it is | Level | Format |
|---|---|---|---|
| `name` | Name | **Required** |  |
| `description` | Text about the item | **Required** | 50 to 5000 characters |

:::

::: details Inside `distribution`, when it is `DataDownload`

| Property | What it is | Level | Format |
|---|---|---|---|
| `contentUrl` | Address of the file itself | **Required** | Absolute URL |
| `encodingFormat` | File format, such as CSV | Recommended |  |

:::
