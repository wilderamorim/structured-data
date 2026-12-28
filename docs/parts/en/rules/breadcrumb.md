Generated from the rules of the `breadcrumb` profile, which follow [this Google page](https://developers.google.com/search/docs/appearance/structured-data/breadcrumb), checked on 2026-12-28.

| Property | What it is | Level | Format |
|---|---|---|---|
| `itemListElement` | The items, in order | **Required** | At least 2 items |
| `itemListElement.item` | The page or thing in this position | Optional | Absolute URL |

::: details Inside `itemListElement`

| Property | What it is | Level | Format |
|---|---|---|---|
| `position` | Place in the list, starting at 1 | **Required** |  |
| `item` | The page or thing in this position | **Required**, except in the last item |  |
| `name` | Text of the item | **Required**: this or `item.name` |  |
| `item.name` | Name | **Required**: this or `name` |  |

:::
