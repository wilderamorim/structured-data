Generated from the rules of the `merchant-listing` profile, which follow [this Google page](https://developers.google.com/search/docs/appearance/structured-data/merchant-listing), checked on 2026-12-28.

- At least one of these is recommended: `gtin`, `gtin8`, `gtin12`, `gtin13`, `gtin14` or `isbn`.

| Property | Level | What it is | Value |
|---|---|---|---|
| `name` | **Required** | Name | Text |
| `image` | **Required** | Image address, or an image node | Absolute URL |
| `offers` | **Required** | Price and availability | `Demand` or `Offer` |
| `aggregateRating` | Recommended | Average of the ratings on the page | `AggregateRating` |
| `audience` | Recommended | Who the product is for | `Audience` |
| `brand.name` | Recommended | Name | Text |
| `category` | Recommended | Your own category or one of Google's taxonomy | `CategoryCode`, `PhysicalActivityCategory`, text, `Thing` or URL |
| `color` | Recommended | Color | Text |
| `description` | Recommended | Text about the item | Text or `TextObject` |
| `hasAdultConsideration` | Recommended | Marks a product for adults | `AdultOrientedEnumeration` |
| `hasCertification` | Recommended | Certifications, such as an energy label | `Certification` |
| `inProductGroupWithID` | Recommended | Id of the group of variants | Text |
| `isVariantOf` | Recommended | The group the product belongs to | `ProductGroup` or `ProductModel` |
| `material` | Recommended | Material | `Product`, text or URL |
| `mpn` | Recommended | Code given by the manufacturer | Text |
| `pattern` | Recommended | Pattern, such as striped | `DefinedTerm` or text |
| `review` | Recommended | Reviews shown on the page | `Review` |
| `size` | Recommended | Size | `DefinedTerm`, `QuantitativeValue`, `SizeSpecification` or text |
| `sku` | Recommended | Your own code of the product | No spaces |
| `subjectOf` | Recommended | 3D model of the product | `CreativeWork` or `Event` |
| `gtin` | At least one recommended, see above | Barcode number, of any length | Text or URL |
| `gtin8` | At least one recommended, see above | Barcode number of 8 digits | Text |
| `gtin12` | At least one recommended, see above | Barcode number of 12 digits (UPC) | Text |
| `gtin13` | At least one recommended, see above | Barcode number of 13 digits (EAN) | Text |
| `gtin14` | At least one recommended, see above | Barcode number of 14 digits | Text |
| `isbn` | At least one recommended, see above | ISBN | Text |

::: details Inside `offers`, when it is `Offer`

- At least one of these is **required**: `shippingDetails.shippingRate.value` or `shippingDetails.shippingRate.maxValue`.

| Property | Level | What it is | Value |
|---|---|---|---|
| `availability` | Recommended | Whether it can be bought now | One of `BackOrder`, `Discontinued`, `InStock`, `InStoreOnly`, `LimitedAvailability`, `OnlineOnly`, `OutOfStock`, `PreOrder`, `PreSale`, `SoldOut` |
| `hasMerchantReturnPolicy` | Recommended | Return policy | `MerchantReturnPolicy` |
| `itemCondition` | Recommended | New, used or refurbished | One of `NewCondition`, `RefurbishedCondition`, `UsedCondition` |
| `priceValidUntil` | Recommended | Last day of the price | ISO 8601 date with year, month and day, such as `2026-12-28` or `2026-12-28T09:30:00-03:00` |
| `shippingDetails` | Recommended | How this offer ships | `OfferShippingDetails` |
| `url` | Recommended | Address of the page | Absolute URL |
| `validFrom` | Recommended | First day it is valid | ISO 8601 date with year, month and day, such as `2026-12-28` or `2026-12-28T09:30:00-03:00` |
| `validThrough` | Recommended | Last day it is valid | ISO 8601 date with year, month and day, such as `2026-12-28` or `2026-12-28T09:30:00-03:00` |
| `price` | **Required** when no `priceSpecification` has the price without a `priceType` or a member tier | Price | Greater than 0 |
| `priceCurrency` | **Required** when `price` is given | Currency of the price | Three-letter currency code, such as `BRL` |
| `priceSpecification.validFrom` | Optional | First day it is valid | ISO 8601 date with year, month and day, such as `2026-12-28` or `2026-12-28T09:30:00-03:00` |
| `priceSpecification.validThrough` | Optional | Last day it is valid | ISO 8601 date with year, month and day, such as `2026-12-28` or `2026-12-28T09:30:00-03:00` |
| `priceSpecification.price` | **Required** when `membershipPointsEarned` is missing | Price | Greater than 0 |
| `priceSpecification.priceCurrency` | **Required** when `price` is given | Currency of the price | Three-letter currency code, such as `BRL` |
| `priceSpecification.priceType` | Optional | Kind of price, such as the one before a sale | One of `StrikethroughPrice`, `ListPrice` |
| `priceSpecification.validForMemberTier` | **Required** when `membershipPointsEarned` is given | Member tier it is for | `MemberProgramTier` |
| `priceSpecification.referenceQuantity.value` | **Required** | The value | True or false, number, `QualitativeValue`, `StructuredValue` or text |
| `priceSpecification.referenceQuantity.unitCode` | **Required** | Unit of the value | Text or URL |
| `priceSpecification.referenceQuantity.valueReference` | Recommended | Unit the price is compared by | `DefinedTerm`, `Enumeration`, `MeasurementTypeEnumeration`, `PropertyValue`, `QualitativeValue`, `QuantitativeValue`, `StructuredValue` or text |
| `priceSpecification.referenceQuantity.valueReference.value` | **Required** | The value | True or false, number, `QualitativeValue`, `StructuredValue` or text |
| `priceSpecification.referenceQuantity.valueReference.unitCode` | **Required** | Unit of the value | Text or URL |
| `hasMerchantReturnPolicy.applicableCountry` | **Required** | Countries where the policy is valid | Two-letter country code, such as `BR` |
| `hasMerchantReturnPolicy.returnPolicyCategory` | **Required** | Whether returns are accepted and for how long | One of `MerchantReturnFiniteReturnWindow`, `MerchantReturnNotPermitted`, `MerchantReturnUnlimitedWindow` |
| `hasMerchantReturnPolicy.itemCondition` | Optional | New, used or refurbished | One of `DamagedCondition`, `NewCondition`, `RefurbishedCondition`, `UsedCondition` |
| `hasMerchantReturnPolicy.returnMethod` | Recommended when `returnPolicyCategory` is `MerchantReturnFiniteReturnWindow` or `merchantreturnfinitereturnwindow` or `MerchantReturnUnlimitedWindow` or `merchantreturnunlimitedwindow` | By mail, in the store or at a kiosk | One of `ReturnAtKiosk`, `ReturnByMail`, `ReturnInStore` |
| `hasMerchantReturnPolicy.returnFees` | Recommended when `returnPolicyCategory` is `MerchantReturnFiniteReturnWindow` or `merchantreturnfinitereturnwindow` or `MerchantReturnUnlimitedWindow` or `merchantreturnunlimitedwindow` | Who pays for the return | One of `FreeReturn`, `ReturnFeesCustomerResponsibility`, `ReturnShippingFees` |
| `hasMerchantReturnPolicy.refundType` | Optional | Refund, credit or exchange | One of `ExchangeRefund`, `FullRefund`, `StoreCreditRefund` |
| `hasMerchantReturnPolicy.returnLabelSource` | Optional | Where the return label comes from | One of `ReturnLabelCustomerResponsibility`, `ReturnLabelDownloadAndPrint`, `ReturnLabelInBox` |
| `hasMerchantReturnPolicy.customerRemorseReturnFees` | Optional | Who pays when the customer changes their mind | One of `FreeReturn`, `ReturnFeesCustomerResponsibility`, `ReturnShippingFees` |
| `hasMerchantReturnPolicy.customerRemorseReturnLabelSource` | Optional | Where the label comes from in that case | One of `ReturnLabelCustomerResponsibility`, `ReturnLabelDownloadAndPrint`, `ReturnLabelInBox` |
| `hasMerchantReturnPolicy.itemDefectReturnFees` | Optional | Who pays when the product is defective | One of `FreeReturn`, `ReturnFeesCustomerResponsibility`, `ReturnShippingFees` |
| `hasMerchantReturnPolicy.itemDefectReturnLabelSource` | Optional | Where the label comes from in that case | One of `ReturnLabelCustomerResponsibility`, `ReturnLabelDownloadAndPrint`, `ReturnLabelInBox` |
| `hasMerchantReturnPolicy.returnPolicySeasonalOverride.returnPolicyCategory` | Optional | Whether returns are accepted and for how long | One of `MerchantReturnFiniteReturnWindow`, `MerchantReturnNotPermitted`, `MerchantReturnUnlimitedWindow` |
| `hasMerchantReturnPolicy.merchantReturnDays` | **Required** when `returnPolicyCategory` is `MerchantReturnFiniteReturnWindow` or `merchantreturnfinitereturnwindow` | Days to return the product | Date, date with time or whole number |
| `hasMerchantReturnPolicy.returnShippingFeesAmount` | **Required** when `returnFees` is `ReturnShippingFees` or `returnshippingfees`<br>**Not allowed** when `returnFees` is missing<br>**Not allowed** when `returnFees` is `FreeReturn` or `freereturn` or `ReturnFeesCustomerResponsibility` or `returnfeescustomerresponsibility` | Shipping the customer pays | `MonetaryAmount` |
| `hasMerchantReturnPolicy.customerRemorseReturnShippingFeesAmount` | **Required** when `customerRemorseReturnFees` is `ReturnShippingFees` or `returnshippingfees`<br>**Not allowed** when `customerRemorseReturnFees` is missing<br>**Not allowed** when `customerRemorseReturnFees` is `FreeReturn` or `freereturn` or `ReturnFeesCustomerResponsibility` or `returnfeescustomerresponsibility` | Shipping charged in that case | `MonetaryAmount` |
| `hasMerchantReturnPolicy.itemDefectReturnShippingFeesAmount` | **Required** when `itemDefectReturnFees` is `ReturnShippingFees` or `returnshippingfees`<br>**Not allowed** when `itemDefectReturnFees` is missing<br>**Not allowed** when `itemDefectReturnFees` is `FreeReturn` or `freereturn` or `ReturnFeesCustomerResponsibility` or `returnfeescustomerresponsibility` | Shipping charged in that case | `MonetaryAmount` |
| `shippingDetails.deliveryTime` | **Required** when `hasShippingService` is missing | How long delivery takes | `ShippingDeliveryTime` |
| `shippingDetails.shippingDestination` | **Required** when `hasShippingService` is missing | Where it is delivered | `DefinedRegion` |
| `shippingDetails.shippingRate` | **Required** when `hasShippingService` is missing | Cost of shipping | `MonetaryAmount` or `ShippingRateSettings` |
| `shippingDetails.deliveryTime.handlingTime` | Recommended | Time to prepare the parcel | `QuantitativeValue` or `ServicePeriod` |
| `shippingDetails.deliveryTime.transitTime` | Recommended | Time on the way | `QuantitativeValue` or `ServicePeriod` |
| `shippingDetails.deliveryTime.handlingTime.minValue` | **Required** | Lowest value | Whole number, zero or more |
| `shippingDetails.deliveryTime.handlingTime.maxValue` | **Required** | Highest value | Whole number, zero or more |
| `shippingDetails.deliveryTime.handlingTime.unitCode` | **Required** | Unit of the value | One of `DAY`, `d` |
| `shippingDetails.deliveryTime.transitTime.minValue` | **Required** | Lowest value | Whole number, zero or more |
| `shippingDetails.deliveryTime.transitTime.maxValue` | **Required** | Highest value | Whole number, zero or more |
| `shippingDetails.deliveryTime.transitTime.unitCode` | **Required** | Unit of the value | One of `DAY`, `d` |
| `shippingDetails.shippingDestination.addressCountry` | **Required** | Country | Two-letter country code, such as `BR` |
| `shippingDetails.shippingDestination.postalCode` | **Not allowed** when `addressRegion` is given | Postal code | Text |
| `shippingDetails.shippingRate.currency` | **Required** | Currency | Text |
| `shippingDetails.shippingRate.value` | **At least one**, see above | The value | True or false, number, `QualitativeValue`, `StructuredValue` or text |
| `shippingDetails.shippingRate.maxValue` | **At least one**, see above | Highest value | Number |

:::

::: details Inside `offers`, when it is `AggregateOffer`

| Property | Level | What it is | Value |
|---|---|---|---|
| `price` | **Required** | Price | Number or text |
| `priceCurrency` | **Required** | Currency of the price | Text |
| `@type` | Optional | The schema.org type | Only `Offer` |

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

::: details Inside `brand`

| Property | Level | What it is | Value |
|---|---|---|---|
| `name` | **Required** | Name | Text |

:::

::: details Inside `audience`

| Property | Level | What it is | Value |
|---|---|---|---|
| `suggestedGender` | Recommended | Gender the product is for | `GenderType` or text |

:::

::: details Inside `size`

Plain text is accepted too. When it is a node:

| Property | Level | What it is | Value |
|---|---|---|---|
| `name` | Recommended | Name | Text |
| `sizeGroup` | Recommended | Size group, such as plus size | `SizeGroupEnumeration` or text |
| `sizeSystem` | Recommended | Size system of a country | `SizeSystemEnumeration` or text |

:::

::: details Inside `hasCertification`

| Property | Level | What it is | Value |
|---|---|---|---|
| `issuedBy` | **Required** | Who issued it | `Organization` |
| `name` | **Required** | Name | Text |
| `certificationIdentification` | Recommended | Code of the certification | `DefinedTerm` or text |
| `certificationRating` | Recommended | Grade given by the certification | `Rating` |
| `certificationRating.bestRating` | **Required** when `name` is `eprel` and `certificationIdentification` is missing | Top of the rating scale, 5 when left out | Number or text |
| `certificationRating.worstRating` | **Required** when `name` is `eprel` and `certificationIdentification` is missing | Bottom of the rating scale, 1 when left out | Number or text |
| `issuedBy.name` | **Required** | Name | Text |
| `certificationRating.ratingValue` | **Required** | The rating | Number or text |

:::

::: details Inside `subjectOf`, when it is `3DModel`

| Property | Level | What it is | Value |
|---|---|---|---|
| `encoding` | **Required** | The 3D file | `MediaObject` |
| `encoding.contentUrl` | **Required** | Address of the file itself | Absolute URL |

:::
