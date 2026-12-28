Generated from the rules of the `course-list` profile, which follow [this Google page](https://developers.google.com/search/docs/appearance/structured-data/course), checked on 2026-12-28.

| Property | What it is | Level | Format |
|---|---|---|---|
| `itemListElement` | The items, in order | **Required** | At least 3 items |

::: details Inside `itemListElement`

| Property | What it is | Level | Format |
|---|---|---|---|
| `position` | Place in the list, starting at 1 | **Required** | Number |
| `url` | Address of the page | **Required**: this or `item` | Absolute URL |
| `item` | The page or thing in this position | **Required**: this or `url` |  |
| `item.@type` | The schema.org type | Optional | Only `Course` when `item` is not a `Course` |

:::

::: details Inside `itemListElement.item`

| Property | What it is | Level | Format |
|---|---|---|---|
| `name` | Name | **Required** |  |
| `url` | Address of the page | **Required** | Absolute URL |

:::

::: details Inside `itemListElement.item`, when it is `Course`

| Property | What it is | Level | Format |
|---|---|---|---|
| `description` | Text about the item | **Required** |  |
| `name` | Name | **Required** |  |
| `provider` | Who offers the course | Recommended | Plain text is accepted too |
| `provider.name` | Name | Recommended |  |

:::
