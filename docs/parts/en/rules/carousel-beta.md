Generated from the rules of the `carousel-beta` profile, which follow [this Google page](https://developers.google.com/search/docs/appearance/structured-data/carousels-beta), checked on 2026-12-28.

| Property | Level | What it is | Value |
|---|---|---|---|
| `itemListElement` | **Required** | The items, in order | At least 3 items |
| `itemListElement.item.url` | Optional | Address of the page | Absolute URL<br>No repeated values |

::: details Inside `itemListElement`

| Property | Level | What it is | Value |
|---|---|---|---|
| `item` | **Required** | The page or thing in this position | `Thing` |
| `position` | **Required** | Place in the list, starting at 1 | Whole number, zero or more<br>Greater than 0 |
| `item.@type` | Optional | The schema.org type | One of `LocalBusiness`, `Product`, `Event` |

:::

::: details Inside `itemListElement.item`

- At least one of these is recommended: `aggregateRating.ratingCount` or `aggregateRating.reviewCount`.

| Property | Level | What it is | Value |
|---|---|---|---|
| `image` | **Required** | Image address, or an image node | Absolute URL |
| `name` | **Required** | Name | Text |
| `url` | **Required** | Address of the page | Absolute URL |
| `aggregateRating.ratingValue` | Recommended | The rating | Number or text |
| `aggregateRating.ratingCount` | At least one recommended, see above | How many ratings there are | Whole number |
| `aggregateRating.reviewCount` | At least one recommended, see above | How many written reviews there are | Whole number |

:::

::: details Inside `itemListElement.item`, when it is `LocalBusiness`

| Property | Level | What it is | Value |
|---|---|---|---|
| `priceRange` | Recommended | How expensive it is, such as $$ | Text |

:::

::: details Inside `itemListElement.item`, when it is `Restaurant`

| Property | Level | What it is | Value |
|---|---|---|---|
| `priceRange` | Recommended | How expensive it is, such as $$ | Text |
| `servesCuisine` | Recommended | Kind of food | Text |

:::

::: details Inside `itemListElement.item`, when it is `Product`

| Property | Level | What it is | Value |
|---|---|---|---|
| `offers` | Recommended | Price and availability | `Demand` or `Offer` |

:::

::: details Inside `itemListElement.item.offers`, when it is `Offer`

| Property | Level | What it is | Value |
|---|---|---|---|
| `price` | Recommended | Price | Number |
| `priceCurrency` | Recommended | Currency of the price | Text |

:::

::: details Inside `itemListElement.item.offers`, when it is `AggregateOffer`

| Property | Level | What it is | Value |
|---|---|---|---|
| `lowPrice` | Recommended | Lowest price | Number |
| `highPrice` | Recommended | Highest price | Number |
| `priceCurrency` | Recommended | Currency of the price | Text |

:::

::: details Inside `itemListElement.item`, when it is `Event`

| Property | Level | What it is | Value |
|---|---|---|---|
| `offers` | Recommended | Price and availability | `Demand` or `Offer` |

:::

::: details Inside `itemListElement.item.offers`, when it is `Offer`

| Property | Level | What it is | Value |
|---|---|---|---|
| `price` | Recommended | Price | Number |
| `priceCurrency` | Recommended | Currency of the price | Text |

:::

::: details Inside `itemListElement.item.offers`, when it is `AggregateOffer`

| Property | Level | What it is | Value |
|---|---|---|---|
| `lowPrice` | Recommended | Lowest price | Number |
| `highPrice` | Recommended | Highest price | Number |
| `priceCurrency` | Recommended | Currency of the price | Text |

:::
