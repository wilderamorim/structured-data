Generated from the rules of the `course-list` profile, which follow [this Google page](https://developers.google.com/search/docs/appearance/structured-data/course), checked on 2026-12-28.

| Property | Level | What it is | Value |
|---|---|---|---|
| `itemListElement` | **Required** | The items, in order | At least 3 items |
| `itemListElement.url` | Optional | Address of the page | Absolute URL<br>No repeated values |
| `itemListElement.item.url` | Optional | Address of the page | Absolute URL<br>No repeated values |

::: details Inside `itemListElement`

- At least one of these is **required**: `url` or `item`.

| Property | Level | What it is | Value |
|---|---|---|---|
| `position` | **Required** | Place in the list, starting at 1 | Whole number, zero or more<br>Greater than 0 |
| `url` | **At least one**, see above | Address of the page | Absolute URL |
| `item` | **At least one**, see above | The page or thing in this position | `Thing` |
| `item.@type` | Optional | The schema.org type | Only `Course` |

:::

::: details Inside `itemListElement.item`

| Property | Level | What it is | Value |
|---|---|---|---|
| `name` | **Required** | Name | Text |
| `url` | **Required** | Address of the page | Absolute URL |

:::

::: details Inside `itemListElement.item`, when it is `Course`

| Property | Level | What it is | Value |
|---|---|---|---|
| `description` | **Required** | Text about the item | Text or `TextObject` |
| `name` | **Required** | Name | Text |
| `provider` | Recommended | Who offers the course | Plain text is accepted too |
| `provider.name` | Recommended | Name | Text |

:::
