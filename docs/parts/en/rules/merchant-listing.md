Generated from the rules of the `merchant-listing` profile, which follow [this Google page](https://developers.google.com/search/docs/appearance/structured-data/merchant-listing), checked on 2026-12-28.

| Property | What it is | Level | Format |
|---|---|---|---|
| `name` | Name | **Required** |  |
| `image` | Image address, or an image node | **Required** | Absolute URL |
| `offers` | Price and availability | **Required** |  |
| `aggregateRating` | Average of the ratings on the page | Recommended |  |
| `audience` | Who the product is for | Recommended |  |
| `brand.name` | Name | Recommended |  |
| `category` | Your own category or one of Google's taxonomy | Recommended |  |
| `color` | Color | Recommended |  |
| `description` | Text about the item | Recommended |  |
| `hasAdultConsideration` | Marks a product for adults | Recommended |  |
| `hasCertification` | Certifications, such as an energy label | Recommended |  |
| `inProductGroupWithID` | Id of the group of variants | Recommended |  |
| `isVariantOf` | The group the product belongs to | Recommended |  |
| `material` | Material | Recommended |  |
| `mpn` | Code given by the manufacturer | Recommended |  |
| `pattern` | Pattern, such as striped | Recommended |  |
| `review` | Reviews shown on the page | Recommended |  |
| `size` | Size | Recommended |  |
| `sku` | Your own code of the product | Recommended | No spaces |
| `subjectOf` | 3D model of the product | Recommended |  |
| `gtin` | Barcode number, of any length | Recommended: this or `gtin8`, `gtin12`, `gtin13`, `gtin14`, `isbn` |  |
| `gtin8` | Barcode number of 8 digits | Recommended: this or `gtin`, `gtin12`, `gtin13`, `gtin14`, `isbn` |  |
| `gtin12` | Barcode number of 12 digits (UPC) | Recommended: this or `gtin`, `gtin8`, `gtin13`, `gtin14`, `isbn` |  |
| `gtin13` | Barcode number of 13 digits (EAN) | Recommended: this or `gtin`, `gtin8`, `gtin12`, `gtin14`, `isbn` |  |
| `gtin14` | Barcode number of 14 digits | Recommended: this or `gtin`, `gtin8`, `gtin12`, `gtin13`, `isbn` |  |
| `isbn` | ISBN | Recommended: this or `gtin`, `gtin8`, `gtin12`, `gtin13`, `gtin14` |  |

::: details Inside `offers`, when it is `Offer`

| Property | What it is | Level | Format |
|---|---|---|---|
| `availability` | Whether it can be bought now | Recommended | One of `BackOrder`, `Discontinued`, `InStock`, `InStoreOnly`, `LimitedAvailability`, `OnlineOnly`, `OutOfStock`, `PreOrder`, `PreSale`, `SoldOut` |
| `hasMerchantReturnPolicy` | Return policy | Recommended |  |
| `itemCondition` | New, used or refurbished | Recommended | One of `NewCondition`, `RefurbishedCondition`, `UsedCondition` |
| `priceValidUntil` | Last day of the price | Recommended | Full ISO 8601 date |
| `shippingDetails` | How this offer ships | Recommended |  |
| `url` | Address of the page | Recommended | Absolute URL |
| `validFrom` | First day it is valid | Recommended | Full ISO 8601 date |
| `validThrough` | Last day it is valid | Recommended | Full ISO 8601 date |
| `price` | Price | **Required** when no `priceSpecification` has the price without a `priceType` or a member tier | Greater than 0 |
| `priceCurrency` | Currency of the price | **Required** when `price` is given | Three-letter currency code, such as `BRL` |
| `priceSpecification.validFrom` | First day it is valid | Optional | Full ISO 8601 date |
| `priceSpecification.validThrough` | Last day it is valid | Optional | Full ISO 8601 date |
| `priceSpecification.price` | Price | **Required** when `membershipPointsEarned` is missing | Greater than 0 |
| `priceSpecification.priceCurrency` | Currency of the price | **Required** when `price` is given | Three-letter currency code, such as `BRL` |
| `priceSpecification.priceType` | Kind of price, such as the one before a sale | Optional | One of `StrikethroughPrice`, `ListPrice` |
| `priceSpecification.validForMemberTier` | Member tier it is for | **Required** when `membershipPointsEarned` is given |  |
| `priceSpecification.referenceQuantity.value` | The value | **Required** |  |
| `priceSpecification.referenceQuantity.unitCode` | Unit of the value | **Required** |  |
| `priceSpecification.referenceQuantity.valueReference` | Unit the price is compared by | Recommended |  |
| `priceSpecification.referenceQuantity.valueReference.value` | The value | **Required** |  |
| `priceSpecification.referenceQuantity.valueReference.unitCode` | Unit of the value | **Required** |  |
| `hasMerchantReturnPolicy.applicableCountry` | Countries where the policy is valid | **Required** | Two-letter country code, such as `BR` |
| `hasMerchantReturnPolicy.returnPolicyCategory` | Whether returns are accepted and for how long | **Required** | One of `MerchantReturnFiniteReturnWindow`, `MerchantReturnNotPermitted`, `MerchantReturnUnlimitedWindow` |
| `hasMerchantReturnPolicy.itemCondition` | New, used or refurbished | Optional | One of `DamagedCondition`, `NewCondition`, `RefurbishedCondition`, `UsedCondition` |
| `hasMerchantReturnPolicy.returnMethod` | By mail, in the store or at a kiosk | Recommended when `returnPolicyCategory` is `MerchantReturnFiniteReturnWindow` or `MerchantReturnUnlimitedWindow` | One of `ReturnAtKiosk`, `ReturnByMail`, `ReturnInStore` |
| `hasMerchantReturnPolicy.returnFees` | Who pays for the return | Recommended when `returnPolicyCategory` is `MerchantReturnFiniteReturnWindow` or `MerchantReturnUnlimitedWindow` | One of `FreeReturn`, `ReturnFeesCustomerResponsibility`, `ReturnShippingFees` |
| `hasMerchantReturnPolicy.refundType` | Refund, credit or exchange | Optional | One of `ExchangeRefund`, `FullRefund`, `StoreCreditRefund` |
| `hasMerchantReturnPolicy.returnLabelSource` | Where the return label comes from | Optional | One of `ReturnLabelCustomerResponsibility`, `ReturnLabelDownloadAndPrint`, `ReturnLabelInBox` |
| `hasMerchantReturnPolicy.customerRemorseReturnFees` | Who pays when the customer changes their mind | Optional | One of `FreeReturn`, `ReturnFeesCustomerResponsibility`, `ReturnShippingFees` |
| `hasMerchantReturnPolicy.customerRemorseReturnLabelSource` | Where the label comes from in that case | Optional | One of `ReturnLabelCustomerResponsibility`, `ReturnLabelDownloadAndPrint`, `ReturnLabelInBox` |
| `hasMerchantReturnPolicy.itemDefectReturnFees` | Who pays when the product is defective | Optional | One of `FreeReturn`, `ReturnFeesCustomerResponsibility`, `ReturnShippingFees` |
| `hasMerchantReturnPolicy.itemDefectReturnLabelSource` | Where the label comes from in that case | Optional | One of `ReturnLabelCustomerResponsibility`, `ReturnLabelDownloadAndPrint`, `ReturnLabelInBox` |
| `hasMerchantReturnPolicy.returnPolicySeasonalOverride.returnPolicyCategory` | Whether returns are accepted and for how long | Optional | One of `MerchantReturnFiniteReturnWindow`, `MerchantReturnNotPermitted`, `MerchantReturnUnlimitedWindow` |
| `hasMerchantReturnPolicy.merchantReturnDays` | Days to return the product | **Required** when `returnPolicyCategory` is `MerchantReturnFiniteReturnWindow` |  |
| `hasMerchantReturnPolicy.returnShippingFeesAmount` | Shipping the customer pays | **Required** when `returnFees` is `ReturnShippingFees`<br>**Not allowed** when `returnFees` is `FreeReturn` or `ReturnFeesCustomerResponsibility` |  |
| `hasMerchantReturnPolicy.customerRemorseReturnShippingFeesAmount` | Shipping charged in that case | **Required** when `customerRemorseReturnFees` is `ReturnShippingFees`<br>**Not allowed** when `customerRemorseReturnFees` is `FreeReturn` or `ReturnFeesCustomerResponsibility` |  |
| `hasMerchantReturnPolicy.itemDefectReturnShippingFeesAmount` | Shipping charged in that case | **Required** when `itemDefectReturnFees` is `ReturnShippingFees`<br>**Not allowed** when `itemDefectReturnFees` is `FreeReturn` or `ReturnFeesCustomerResponsibility` |  |
| `shippingDetails.deliveryTime` | How long delivery takes | **Required** when `hasShippingService` is missing |  |
| `shippingDetails.shippingDestination` | Where it is delivered | **Required** when `hasShippingService` is missing |  |
| `shippingDetails.shippingRate` | Cost of shipping | **Required** when `hasShippingService` is missing |  |
| `shippingDetails.deliveryTime.handlingTime` | Time to prepare the parcel | Recommended |  |
| `shippingDetails.deliveryTime.transitTime` | Time on the way | Recommended |  |
| `shippingDetails.deliveryTime.handlingTime.minValue` | Lowest value | **Required** |  |
| `shippingDetails.deliveryTime.handlingTime.maxValue` | Highest value | **Required** |  |
| `shippingDetails.deliveryTime.handlingTime.unitCode` | Unit of the value | **Required** | One of `DAY`, `d` |
| `shippingDetails.deliveryTime.transitTime.minValue` | Lowest value | **Required** |  |
| `shippingDetails.deliveryTime.transitTime.maxValue` | Highest value | **Required** |  |
| `shippingDetails.deliveryTime.transitTime.unitCode` | Unit of the value | **Required** | One of `DAY`, `d` |
| `shippingDetails.shippingDestination.addressCountry` | Country | **Required** | Two-letter country code, such as `BR` |
| `shippingDetails.shippingDestination.postalCode` | Postal code | **Not allowed** when `addressRegion` is given |  |
| `shippingDetails.shippingRate.currency` | Currency | **Required** |  |
| `shippingDetails.shippingRate.value` | The value | **Required**: this or `maxValue` |  |
| `shippingDetails.shippingRate.maxValue` | Highest value | **Required**: this or `value` |  |

:::

::: details Inside `offers`, when it is `AggregateOffer`

| Property | What it is | Level | Format |
|---|---|---|---|
| `price` | Price | **Required** |  |
| `priceCurrency` | Currency of the price | **Required** |  |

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

::: details Inside `brand`

| Property | What it is | Level | Format |
|---|---|---|---|
| `name` | Name | **Required** |  |

:::

::: details Inside `audience`

| Property | What it is | Level | Format |
|---|---|---|---|
| `suggestedGender` | Gender the product is for | Recommended |  |

:::

::: details Inside `size`

Plain text is accepted too. When it is a node:

| Property | What it is | Level | Format |
|---|---|---|---|
| `name` | Name | Recommended |  |
| `sizeGroup` | Size group, such as plus size | Recommended |  |
| `sizeSystem` | Size system of a country | Recommended |  |

:::

::: details Inside `hasCertification`

| Property | What it is | Level | Format |
|---|---|---|---|
| `issuedBy` | Who issued it | **Required** |  |
| `name` | Name | **Required** |  |
| `certificationIdentification` | Code of the certification | Recommended |  |
| `certificationRating` | Grade given by the certification | Recommended |  |
| `issuedBy.name` | Name | **Required** |  |
| `certificationRating.ratingValue` | The rating | **Required** |  |

:::

::: details Inside `subjectOf`, when it is `3DModel`

| Property | What it is | Level | Format |
|---|---|---|---|
| `encoding` | The 3D file | **Required** |  |
| `encoding.contentUrl` | Address of the file itself | **Required** | Absolute URL |

:::
