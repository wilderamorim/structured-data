Generated from the rules of the `product-group` profile, which follow [this Google page](https://developers.google.com/search/docs/appearance/structured-data/product-variants), checked on 2026-12-28.

- At least one of these is recommended: `productGroupID` or `hasVariant.inProductGroupWithID`.

| Property | Level | What it is | Value |
|---|---|---|---|
| `name` | **Required** | Name | Text |
| `aggregateRating` | Recommended | Average of the ratings on the page | `AggregateRating` |
| `brand` | Recommended | Brand | `Brand` or `Organization` |
| `description` | Recommended | Text about the item | Text or `TextObject` |
| `hasAdultConsideration` | Recommended | Marks a product for adults | `AdultOrientedEnumeration` |
| `hasVariant` | Recommended | The variants of the product | `Product` |
| `review` | Recommended | Reviews shown on the page | `Review` |
| `variesBy` | Recommended | What changes between variants | One of `color`, `size`, `suggestedAge`, `suggestedGender`, `material`, `pattern` |
| `productGroupID` | At least one recommended, see above | Your code for the whole group | Text |
| `hasVariant.inProductGroupWithID` | At least one recommended, see above | Id of the group of variants | Text |

::: details Inside `brand`

| Property | Level | What it is | Value |
|---|---|---|---|
| `name` | Recommended | Name | Text |

:::

::: details Inside `aggregateRating`

- At least one of these is **required**: `ratingCount` or `reviewCount`.

| Property | Level | What it is | Value |
|---|---|---|---|
| `ratingValue` | **Required** | The rating | Number or text |
| `bestRating` | Recommended | Top of the rating scale, 5 when left out | Number or text |
| `worstRating` | Recommended | Bottom of the rating scale, 1 when left out | Number or text |
| `ratingCount` | **At least one**, see above | How many ratings there are | Whole number |
| `reviewCount` | **At least one**, see above | How many written reviews there are | Whole number |

:::

::: details Inside `review`

- At least one of these is **required**: `reviewRating`, `positiveNotes` or `negativeNotes`.

| Property | Level | What it is | Value |
|---|---|---|---|
| `author` | **Required** | Who wrote it | `Organization` or `Person` |
| `datePublished` | Recommended | When it was published | ISO 8601 date with year, month and day, such as `2026-12-28` or `2026-12-28T09:30:00-03:00` |
| `reviewRating` | **At least one**, see above | The rating given | `Rating` |
| `positiveNotes` | **At least one**, see above | Points in favor, in an editorial review | `ItemList`, `ListItem`, text or `WebContent` |
| `negativeNotes` | **At least one**, see above | Points against, in an editorial review | `ItemList`, `ListItem`, text or `WebContent` |
| `author.name` | **Required** | Name | Shorter than 100 characters |
| `negativeNotes.itemListElement` | **Required** | The items, in order | At least 2 items when `positiveNotes` is missing |
| `positiveNotes.itemListElement` | **Required** | The items, in order | At least 2 items when `negativeNotes` is missing |
| `reviewRating.ratingValue` | **Required** | The rating | Number or text |
| `reviewRating.bestRating` | Recommended | Top of the rating scale, 5 when left out | Number or text |
| `reviewRating.worstRating` | Recommended | Bottom of the rating scale, 1 when left out | Number or text |
| `positiveNotes.itemListElement.name` | **Required** | Text of the item | Text |
| `positiveNotes.itemListElement.position` | Recommended | Place in the list, starting at 1 | Whole number or text |
| `negativeNotes.itemListElement.name` | **Required** | Text of the item | Text |
| `negativeNotes.itemListElement.position` | Recommended | Place in the list, starting at 1 | Whole number or text |

:::

::: details Inside `hasVariant`

- At least one of these is **required**: `name` or `url`.
- At least one of these is recommended: `sku`, `gtin`, `gtin8`, `gtin12`, `gtin13` or `gtin14` when `name` is given.

| Property | Level | What it is | Value |
|---|---|---|---|
| `name` | **At least one**, see above | Name | Text |
| `url` | **At least one**, see above | Address of the page | Absolute URL |
| `offers` | Recommended when `name` is given | Price and availability | `Demand` or `Offer` |
| `sku` | At least one recommended, see above | Your own code of the product | Text |
| `gtin` | At least one recommended, see above | Barcode number, of any length | Text or URL |
| `gtin8` | At least one recommended, see above | Barcode number of 8 digits | Text |
| `gtin12` | At least one recommended, see above | Barcode number of 12 digits (UPC) | Text |
| `gtin13` | At least one recommended, see above | Barcode number of 13 digits (EAN) | Text |
| `gtin14` | At least one recommended, see above | Barcode number of 14 digits | Text |

:::

::: details Inside `hasVariant.offers`, when it is `Offer`

- At least one of these is recommended: `priceCurrency` or `priceSpecification.priceCurrency`.

| Property | Level | What it is | Value |
|---|---|---|---|
| `availability` | Recommended | Whether it can be bought now | One of `BackOrder`, `Discontinued`, `InStock`, `InStoreOnly`, `LimitedAvailability`, `OnlineOnly`, `OutOfStock`, `PreOrder`, `PreSale`, `SoldOut` |
| `priceValidUntil` | Recommended | Last day of the price | ISO 8601 date with year, month and day, such as `2026-12-28` or `2026-12-28T09:30:00-03:00` |
| `priceCurrency` | At least one recommended, see above | Currency of the price | Text |
| `priceSpecification.priceCurrency` | At least one recommended, see above | Currency of the price | Text |
| `price` | **Required** when no `priceSpecification` has the price without a `priceType` or a member tier | Price | Number |
| `priceSpecification.price` | Optional | Price | Number |

:::

::: details Inside `hasVariant.offers`, when it is `AggregateOffer`

| Property | Level | What it is | Value |
|---|---|---|---|
| `lowPrice` | **Required** | Lowest price | Number |
| `priceCurrency` | **Required** | Currency of the price | Text |
| `highPrice` | Recommended | Highest price | Number |
| `offerCount` | Recommended | How many offers there are | Whole number |

:::

Inside `hasVariant.review`: the same rules as inside `review`.

Inside `hasVariant.aggregateRating`: the same rules as inside `aggregateRating`.
