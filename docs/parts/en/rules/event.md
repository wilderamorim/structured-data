Generated from the rules of the `event` profile, which follow [this Google page](https://developers.google.com/search/docs/appearance/structured-data/event), checked on 2026-12-28.

| Property | What it is | Level | Format |
|---|---|---|---|
| `location` | Where it takes place | **Required** |  |
| `location.address` | Postal address | **Required** |  |
| `name` | Name | **Required** |  |
| `startDate` | When it starts | **Required** | Full ISO 8601 date |
| `description` | Text about the item | Recommended |  |
| `endDate` | When it ends | Recommended | Full ISO 8601 date |
| `eventStatus` | Scheduled, postponed, cancelled or rescheduled | Recommended<br>**Required** when `previousStartDate` is given | One of `EventCancelled`, `EventPostponed`, `EventRescheduled`, `EventScheduled`<br>Only `EventRescheduled` when `previousStartDate` is given |
| `image` | Image address, or an image node | Recommended | Absolute URL |
| `location.name` | Name | Recommended |  |
| `offers` | Tickets | Recommended |  |
| `organizer` | Who organizes it | Recommended |  |
| `performer` | Who performs | Recommended |  |
| `previousStartDate` | The old date of a rescheduled event | Optional | Full ISO 8601 date |

::: details Inside `offers`

| Property | What it is | Level | Format |
|---|---|---|---|
| `price` | Price | Recommended | Number |
| `priceCurrency` | Currency of the price | Recommended |  |
| `url` | Address of the page | Recommended | Absolute URL |
| `availability` | Whether it can be bought now | Recommended: this or `validFrom` | One of `InStock`, `SoldOut`, `PreOrder` |
| `validFrom` | First day it is valid | Recommended: this or `availability` | Full ISO 8601 date |

:::

::: details Inside `organizer`

| Property | What it is | Level | Format |
|---|---|---|---|
| `name` | Name | Recommended |  |
| `url` | Address of the page | Recommended | Absolute URL |

:::

::: details Inside `performer`

| Property | What it is | Level | Format |
|---|---|---|---|
| `name` | Name | Recommended |  |

:::
