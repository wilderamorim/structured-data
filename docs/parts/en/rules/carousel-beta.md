Generated from the rules of the `carousel-beta` profile, which follow [this Google page](https://developers.google.com/search/docs/appearance/structured-data/carousels-beta), checked on 2026-12-28.

| Property | What it is | Level | Format |
|---|---|---|---|
| `itemListElement` | The items, in order | **Required** | At least 3 items |

::: details Inside `itemListElement`

| Property | What it is | Level | Format |
|---|---|---|---|
| `item` | The page or thing in this position | **Required** |  |
| `position` | Place in the list, starting at 1 | **Required** | Number |

:::

::: details Inside `itemListElement.item`

| Property | What it is | Level | Format |
|---|---|---|---|
| `image` | Image address, or an image node | **Required** | Absolute URL |
| `name` | Name | **Required** |  |
| `url` | Address of the page | **Required** | Absolute URL |
| `aggregateRating.ratingValue` | The rating | Recommended |  |
| `aggregateRating.ratingCount` | How many ratings there are | Recommended: this or `aggregateRating.reviewCount` |  |
| `aggregateRating.reviewCount` | How many written reviews there are | Recommended: this or `aggregateRating.ratingCount` |  |

:::

::: details Inside `itemListElement.item`, when it is `LocalBusiness`

| Property | What it is | Level | Format |
|---|---|---|---|
| `priceRange` | How expensive it is, such as $$ | Recommended |  |

:::

::: details Inside `itemListElement.item`, when it is `Restaurant`

| Property | What it is | Level | Format |
|---|---|---|---|
| `priceRange` | How expensive it is, such as $$ | Recommended |  |
| `servesCuisine` | Kind of food | Recommended |  |

:::

::: details Inside `itemListElement.item`, when it is `Product`

| Property | What it is | Level | Format |
|---|---|---|---|
| `offers` | Price and availability | Recommended |  |

:::

::: details Inside `itemListElement.item.offers`, when it is `Offer`

| Property | What it is | Level | Format |
|---|---|---|---|
| `price` | Price | Recommended | Number |
| `priceCurrency` | Currency of the price | Recommended |  |

:::

::: details Inside `itemListElement.item.offers`, when it is `AggregateOffer`

| Property | What it is | Level | Format |
|---|---|---|---|
| `lowPrice` | Lowest price | Recommended | Number |
| `highPrice` | Highest price | Recommended | Number |
| `priceCurrency` | Currency of the price | Recommended |  |

:::

::: details Inside `itemListElement.item`, when it is `Event`

| Property | What it is | Level | Format |
|---|---|---|---|
| `offers` | Price and availability | Recommended |  |

:::

::: details Inside `itemListElement.item.offers`, when it is `Offer`

| Property | What it is | Level | Format |
|---|---|---|---|
| `price` | Price | Recommended | Number |
| `priceCurrency` | Currency of the price | Recommended |  |

:::

::: details Inside `itemListElement.item.offers`, when it is `AggregateOffer`

| Property | What it is | Level | Format |
|---|---|---|---|
| `lowPrice` | Lowest price | Recommended | Number |
| `highPrice` | Highest price | Recommended | Number |
| `priceCurrency` | Currency of the price | Recommended |  |

:::
