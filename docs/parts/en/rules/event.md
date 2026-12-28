Generated from the rules of the `event` profile, which follow [this Google page](https://developers.google.com/search/docs/appearance/structured-data/event), checked on 2026-12-28.

| Property | Level | What it is | Value |
|---|---|---|---|
| `location` | **Required** | Where it takes place | `Place`, `PostalAddress`, text or `VirtualLocation` |
| `location.address` | **Required** | Postal address | `PostalAddress` or text |
| `name` | **Required** | Name | Text |
| `startDate` | **Required** | When it starts | ISO 8601 date with year, month and day, such as `2026-12-28` or `2026-12-28T09:30:00-03:00` |
| `description` | Recommended | Text about the item | Text or `TextObject` |
| `endDate` | Recommended | When it ends | ISO 8601 date with year, month and day, such as `2026-12-28` or `2026-12-28T09:30:00-03:00` |
| `eventStatus` | Recommended<br>**Required** when `previousStartDate` is given | Scheduled, postponed, cancelled or rescheduled | One of `EventCancelled`, `EventPostponed`, `EventRescheduled`, `EventScheduled`<br>Only `EventRescheduled` when `previousStartDate` is given |
| `image` | Recommended | Image address, or an image node | Absolute URL |
| `location.name` | Recommended | Name | Text |
| `offers` | Recommended | Tickets | `Demand` or `Offer` |
| `organizer` | Recommended | Who organizes it | `Organization` or `Person` |
| `performer` | Recommended | Who performs | `Organization` or `Person` |
| `previousStartDate` | Optional | The old date of a rescheduled event | ISO 8601 date with year, month and day, such as `2026-12-28` or `2026-12-28T09:30:00-03:00` |

::: details Inside `offers`

- At least one of these is recommended: `availability` or `validFrom`.

| Property | Level | What it is | Value |
|---|---|---|---|
| `price` | Recommended | Price | Number |
| `priceCurrency` | Recommended | Currency of the price | Text |
| `url` | Recommended | Address of the page | Absolute URL |
| `availability` | At least one recommended, see above | Whether it can be bought now | One of `InStock`, `SoldOut`, `PreOrder` |
| `validFrom` | At least one recommended, see above | First day it is valid | ISO 8601 date with year, month and day, such as `2026-12-28` or `2026-12-28T09:30:00-03:00` |

:::

::: details Inside `organizer`

| Property | Level | What it is | Value |
|---|---|---|---|
| `name` | Recommended | Name | Text |
| `url` | Recommended | Address of the page | Absolute URL |

:::

::: details Inside `performer`

| Property | Level | What it is | Value |
|---|---|---|---|
| `name` | Recommended | Name | Text |

:::
