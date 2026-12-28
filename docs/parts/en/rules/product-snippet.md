Generated from the rules of the `product-snippet` profile, which follow [this Google page](https://developers.google.com/search/docs/appearance/structured-data/product-snippet), checked on 2026-12-28.

| Property | What it is | Level | Format |
|---|---|---|---|
| `name` | Name | **Required** |  |
| `aggregateRating` | Average of the ratings on the page | Recommended<br>**Required**: this or `review`, `offers` |  |
| `offers` | Price and availability | Recommended<br>**Required**: this or `review`, `aggregateRating` |  |
| `review` | Reviews shown on the page | Recommended<br>**Required**: this or `aggregateRating`, `offers` |  |

::: details Inside `offers`, when it is `Offer`

| Property | What it is | Level | Format |
|---|---|---|---|
| `availability` | Whether it can be bought now | Recommended | One of `BackOrder`, `Discontinued`, `InStock`, `InStoreOnly`, `LimitedAvailability`, `OnlineOnly`, `OutOfStock`, `PreOrder`, `PreSale`, `SoldOut` |
| `priceValidUntil` | Last day of the price | Recommended | Full ISO 8601 date |
| `priceCurrency` | Currency of the price | Recommended: this or `priceSpecification.priceCurrency` |  |
| `priceSpecification.priceCurrency` | Currency of the price | Recommended: this or `priceCurrency` |  |
| `price` | Price | **Required** when no `priceSpecification` has the price without a `priceType` or a member tier | Number |
| `priceSpecification.price` | Price | Optional | Number |

:::

::: details Inside `offers`, when it is `AggregateOffer`

| Property | What it is | Level | Format |
|---|---|---|---|
| `lowPrice` | Lowest price | **Required** | Number |
| `priceCurrency` | Currency of the price | **Required** |  |
| `highPrice` | Highest price | Recommended | Number |
| `offerCount` | How many offers there are | Recommended |  |

:::

::: details Inside `review`

| Property | What it is | Level | Format |
|---|---|---|---|
| `author` | Who wrote it | **Required** |  |
| `datePublished` | When it was published | Recommended | Full ISO 8601 date |
| `reviewRating` | The rating given | **Required**: this or `positiveNotes`, `negativeNotes` |  |
| `positiveNotes` | Points in favor, in an editorial review | **Required**: this or `reviewRating`, `negativeNotes` |  |
| `negativeNotes` | Points against, in an editorial review | **Required**: this or `reviewRating`, `positiveNotes` |  |
| `author.name` | Name | **Required** | Shorter than 100 characters |
| `negativeNotes.itemListElement` | The items, in order | **Required** | At least 2 items when `positiveNotes` is missing |
| `positiveNotes.itemListElement` | The items, in order | **Required** | At least 2 items when `negativeNotes` is missing |
| `reviewRating.ratingValue` | The rating | **Required** |  |
| `reviewRating.bestRating` | Top of the rating scale, 5 when left out | Recommended |  |
| `reviewRating.worstRating` | Bottom of the rating scale, 1 when left out | Recommended |  |
| `positiveNotes.itemListElement.name` | Text of the item | **Required** |  |
| `positiveNotes.itemListElement.position` | Place in the list, starting at 1 | Recommended |  |
| `negativeNotes.itemListElement.name` | Text of the item | **Required** |  |
| `negativeNotes.itemListElement.position` | Place in the list, starting at 1 | Recommended |  |

:::

::: details Inside `aggregateRating`

| Property | What it is | Level | Format |
|---|---|---|---|
| `ratingValue` | The rating | **Required** |  |
| `bestRating` | Top of the rating scale, 5 when left out | Recommended |  |
| `worstRating` | Bottom of the rating scale, 1 when left out | Recommended |  |
| `ratingCount` | How many ratings there are | **Required**: this or `reviewCount` |  |
| `reviewCount` | How many written reviews there are | **Required**: this or `ratingCount` |  |

:::
