Generated from the rules of the `product-group` profile, which follow [this Google page](https://developers.google.com/search/docs/appearance/structured-data/product-variants), checked on 2026-12-28.

| Property | What it is | Level | Format |
|---|---|---|---|
| `name` | Name | **Required** |  |
| `aggregateRating` | Average of the ratings on the page | Recommended |  |
| `brand` | Brand | Recommended |  |
| `description` | Text about the item | Recommended |  |
| `hasAdultConsideration` | Marks a product for adults | Recommended |  |
| `hasVariant` | The variants of the product | Recommended |  |
| `review` | Reviews shown on the page | Recommended |  |
| `variesBy` | What changes between variants | Recommended | One of `color`, `size`, `suggestedAge`, `suggestedGender`, `material`, `pattern` |
| `productGroupID` | Your code for the whole group | Recommended: this or `hasVariant.inProductGroupWithID` |  |
| `hasVariant.inProductGroupWithID` | Id of the group of variants | Recommended: this or `productGroupID` |  |

::: details Inside `brand`

| Property | What it is | Level | Format |
|---|---|---|---|
| `name` | Name | Recommended |  |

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

::: details Inside `hasVariant`

| Property | What it is | Level | Format |
|---|---|---|---|
| `name` | Name | **Required**: this or `url` |  |
| `url` | Address of the page | **Required**: this or `name` | Absolute URL |
| `offers` | Price and availability | Recommended when `name` is given |  |
| `sku` | Your own code of the product | Recommended: this or `gtin`, `gtin8`, `gtin12`, `gtin13`, `gtin14` when `name` is given |  |
| `gtin` | Barcode number, of any length | Recommended: this or `sku`, `gtin8`, `gtin12`, `gtin13`, `gtin14` when `name` is given |  |
| `gtin8` | Barcode number of 8 digits | Recommended: this or `sku`, `gtin`, `gtin12`, `gtin13`, `gtin14` when `name` is given |  |
| `gtin12` | Barcode number of 12 digits (UPC) | Recommended: this or `sku`, `gtin`, `gtin8`, `gtin13`, `gtin14` when `name` is given |  |
| `gtin13` | Barcode number of 13 digits (EAN) | Recommended: this or `sku`, `gtin`, `gtin8`, `gtin12`, `gtin14` when `name` is given |  |
| `gtin14` | Barcode number of 14 digits | Recommended: this or `sku`, `gtin`, `gtin8`, `gtin12`, `gtin13` when `name` is given |  |

:::

::: details Inside `hasVariant.offers`, when it is `Offer`

| Property | What it is | Level | Format |
|---|---|---|---|
| `availability` | Whether it can be bought now | Recommended | One of `BackOrder`, `Discontinued`, `InStock`, `InStoreOnly`, `LimitedAvailability`, `OnlineOnly`, `OutOfStock`, `PreOrder`, `PreSale`, `SoldOut` |
| `priceValidUntil` | Last day of the price | Recommended | Full ISO 8601 date |
| `priceCurrency` | Currency of the price | Recommended: this or `priceSpecification.priceCurrency` |  |
| `priceSpecification.priceCurrency` | Currency of the price | Recommended: this or `priceCurrency` |  |
| `price` | Price | **Required** when no `priceSpecification` has the price without a `priceType` or a member tier | Number |
| `priceSpecification.price` | Price | Optional | Number |

:::

::: details Inside `hasVariant.offers`, when it is `AggregateOffer`

| Property | What it is | Level | Format |
|---|---|---|---|
| `lowPrice` | Lowest price | **Required** | Number |
| `priceCurrency` | Currency of the price | **Required** |  |
| `highPrice` | Highest price | Recommended | Number |
| `offerCount` | How many offers there are | Recommended |  |

:::

Inside `hasVariant.review`: the same rules as inside `review`.

Inside `hasVariant.aggregateRating`: the same rules as inside `aggregateRating`.
