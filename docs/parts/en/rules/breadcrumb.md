Generated from the rules of the `breadcrumb` profile, which follow [this Google page](https://developers.google.com/search/docs/appearance/structured-data/breadcrumb), checked on 2026-12-28.

| Property | Level | What it is | Value |
|---|---|---|---|
| `itemListElement` | **Required** | The items, in order | At least 2 items |
| `itemListElement.item` | Optional | The page or thing in this position | Absolute URL |

::: details Inside `itemListElement`

- At least one of these is **required**: `name` or `item.name`.

| Property | Level | What it is | Value |
|---|---|---|---|
| `position` | **Required** | Place in the list, starting at 1 | Whole number or text |
| `item` | **Required**, except in the last item | The page or thing in this position | `Thing` |
| `name` | **At least one**, see above | Text of the item | Text |
| `item.name` | **At least one**, see above | Name | Text |

:::
