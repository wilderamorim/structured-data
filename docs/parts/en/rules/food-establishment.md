Generated from the rules of the `food-establishment` profile, which follow [this Google page](https://developers.google.com/search/docs/appearance/structured-data/local-business), checked on 2026-12-28.

| Property | Level | What it is | Value |
|---|---|---|---|
| `address` | **Required** | Postal address | `PostalAddress` or text |
| `name` | **Required** | Name | Text |
| `geo` | Recommended | Coordinates | `GeoCoordinates` or `GeoShape` |
| `openingHoursSpecification` | Recommended | Opening hours | `OpeningHoursSpecification` |
| `priceRange` | Recommended | How expensive it is, such as $$ | Shorter than 100 characters |
| `telephone` | Recommended | Phone, with country and area code | Text |
| `url` | Recommended | Address of the page | Absolute URL |
| `menu` | Recommended | Address of the menu | Absolute URL |
| `servesCuisine` | Recommended | Kind of food | Text |

::: details Inside `openingHoursSpecification`

| Property | Level | What it is | Value |
|---|---|---|---|
| `opens` | Recommended | Opening time | Time, such as `08:00` |
| `closes` | Recommended | Closing time | Time, such as `08:00` |
| `validFrom` | Optional | First day it is valid | ISO 8601 date with year, month and day, such as `2026-12-28` or `2026-12-28T09:30:00-03:00` |
| `validThrough` | Optional | Last day it is valid | ISO 8601 date with year, month and day, such as `2026-12-28` or `2026-12-28T09:30:00-03:00` |
| `dayOfWeek` | Recommended when `validFrom` is missing | Days of the week | One of `Monday`, `Tuesday`, `Wednesday`, `Thursday`, `Friday`, `Saturday`, `Sunday`, `PublicHolidays` |

:::

::: details Inside `geo`

| Property | Level | What it is | Value |
|---|---|---|---|
| `latitude` | Recommended | Latitude | Number |
| `longitude` | Recommended | Longitude | Number |

:::

::: details Inside `department`

| Property | Level | What it is | Value |
|---|---|---|---|
| `name` | **Required** | Name | Text |
| `menu` | Optional | Address of the menu | Absolute URL |
| `priceRange` | Optional | How expensive it is, such as $$ | Shorter than 100 characters |

:::

Inside `department.openingHoursSpecification`: the same rules as inside `openingHoursSpecification`.

Inside `department.geo`: the same rules as inside `geo`.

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

| Property | Level | What it is | Value |
|---|---|---|---|
| `author` | **Required** | Who wrote it | `Organization` or `Person` |
| `reviewRating` | **Required** | The rating given | `Rating` |
| `datePublished` | Recommended | When it was published | ISO 8601 date with year, month and day, such as `2026-12-28` or `2026-12-28T09:30:00-03:00` |
| `author.name` | **Required** | Name | Shorter than 100 characters |
| `reviewRating.ratingValue` | **Required** | The rating | Number or text |
| `reviewRating.bestRating` | Recommended | Top of the rating scale, 5 when left out | Number or text |
| `reviewRating.worstRating` | Recommended | Bottom of the rating scale, 1 when left out | Number or text |

:::

::: details Inside `hasMerchantReturnPolicy`

| Property | Level | What it is | Value |
|---|---|---|---|
| `merchantReturnLink` | Optional | Page with the return policy | Absolute URL |
| `applicableCountry` | **Required** when `merchantReturnLink` is missing | Countries where the policy is valid | Two-letter country code, such as `BR` |
| `returnPolicyCountry` | Recommended when `returnPolicyCategory` is `MerchantReturnFiniteReturnWindow` or `merchantreturnfinitereturnwindow` or `MerchantReturnUnlimitedWindow` or `merchantreturnunlimitedwindow` | Country the product is sent back to | Two-letter country code, such as `BR` |
| `returnPolicyCategory` | **Required** when `merchantReturnLink` is missing | Whether returns are accepted and for how long | One of `MerchantReturnFiniteReturnWindow`, `MerchantReturnNotPermitted`, `MerchantReturnUnlimitedWindow` |
| `itemCondition` | Recommended when `returnPolicyCategory` is `MerchantReturnFiniteReturnWindow` or `merchantreturnfinitereturnwindow` or `MerchantReturnUnlimitedWindow` or `merchantreturnunlimitedwindow` | New, used or refurbished | One of `DamagedCondition`, `NewCondition`, `RefurbishedCondition`, `UsedCondition` |
| `returnMethod` | Recommended when `returnPolicyCategory` is `MerchantReturnFiniteReturnWindow` or `merchantreturnfinitereturnwindow` or `MerchantReturnUnlimitedWindow` or `merchantreturnunlimitedwindow` | By mail, in the store or at a kiosk | One of `ReturnAtKiosk`, `ReturnByMail`, `ReturnInStore` |
| `returnFees` | Recommended when `returnPolicyCategory` is `MerchantReturnFiniteReturnWindow` or `merchantreturnfinitereturnwindow` or `MerchantReturnUnlimitedWindow` or `merchantreturnunlimitedwindow` | Who pays for the return | One of `FreeReturn`, `ReturnFeesCustomerResponsibility`, `ReturnShippingFees` |
| `refundType` | Recommended when `returnPolicyCategory` is `MerchantReturnFiniteReturnWindow` or `merchantreturnfinitereturnwindow` or `MerchantReturnUnlimitedWindow` or `merchantreturnunlimitedwindow` | Refund, credit or exchange | One of `ExchangeRefund`, `FullRefund`, `StoreCreditRefund` |
| `returnLabelSource` | Recommended when `returnPolicyCategory` is `MerchantReturnFiniteReturnWindow` or `merchantreturnfinitereturnwindow` or `MerchantReturnUnlimitedWindow` or `merchantreturnunlimitedwindow` | Where the return label comes from | One of `ReturnLabelCustomerResponsibility`, `ReturnLabelDownloadAndPrint`, `ReturnLabelInBox` |
| `customerRemorseReturnFees` | Recommended when `returnPolicyCategory` is `MerchantReturnFiniteReturnWindow` or `merchantreturnfinitereturnwindow` or `MerchantReturnUnlimitedWindow` or `merchantreturnunlimitedwindow` | Who pays when the customer changes their mind | One of `FreeReturn`, `ReturnFeesCustomerResponsibility`, `ReturnShippingFees` |
| `customerRemorseReturnLabelSource` | Recommended when `returnPolicyCategory` is `MerchantReturnFiniteReturnWindow` or `merchantreturnfinitereturnwindow` or `MerchantReturnUnlimitedWindow` or `merchantreturnunlimitedwindow` | Where the label comes from in that case | One of `ReturnLabelCustomerResponsibility`, `ReturnLabelDownloadAndPrint`, `ReturnLabelInBox` |
| `itemDefectReturnFees` | Recommended when `returnPolicyCategory` is `MerchantReturnFiniteReturnWindow` or `merchantreturnfinitereturnwindow` or `MerchantReturnUnlimitedWindow` or `merchantreturnunlimitedwindow` | Who pays when the product is defective | One of `FreeReturn`, `ReturnFeesCustomerResponsibility`, `ReturnShippingFees` |
| `itemDefectReturnLabelSource` | Recommended when `returnPolicyCategory` is `MerchantReturnFiniteReturnWindow` or `merchantreturnfinitereturnwindow` or `MerchantReturnUnlimitedWindow` or `merchantreturnunlimitedwindow` | Where the label comes from in that case | One of `ReturnLabelCustomerResponsibility`, `ReturnLabelDownloadAndPrint`, `ReturnLabelInBox` |
| `returnPolicySeasonalOverride.returnPolicyCategory` | **Required** | Whether returns are accepted and for how long | One of `MerchantReturnFiniteReturnWindow`, `MerchantReturnNotPermitted`, `MerchantReturnUnlimitedWindow` |
| `merchantReturnDays` | **Required** when `returnPolicyCategory` is `MerchantReturnFiniteReturnWindow` or `merchantreturnfinitereturnwindow` | Days to return the product | Date, date with time or whole number |
| `restockingFee` | Recommended when `returnPolicyCategory` is `MerchantReturnFiniteReturnWindow` or `merchantreturnfinitereturnwindow` or `MerchantReturnUnlimitedWindow` or `merchantreturnunlimitedwindow` | Fee kept from the refund | `MonetaryAmount` or number |
| `returnShippingFeesAmount` | **Required** when `returnFees` is `ReturnShippingFees` or `returnshippingfees`<br>**Not allowed** when `returnFees` is missing<br>**Not allowed** when `returnFees` is `FreeReturn` or `freereturn` or `ReturnFeesCustomerResponsibility` or `returnfeescustomerresponsibility` | Shipping the customer pays | `MonetaryAmount` |
| `customerRemorseReturnShippingFeesAmount` | **Required** when `customerRemorseReturnFees` is `ReturnShippingFees` or `returnshippingfees`<br>**Not allowed** when `customerRemorseReturnFees` is missing<br>**Not allowed** when `customerRemorseReturnFees` is `FreeReturn` or `freereturn` or `ReturnFeesCustomerResponsibility` or `returnfeescustomerresponsibility` | Shipping charged in that case | `MonetaryAmount` |
| `itemDefectReturnShippingFeesAmount` | **Required** when `itemDefectReturnFees` is `ReturnShippingFees` or `returnshippingfees`<br>**Not allowed** when `itemDefectReturnFees` is missing<br>**Not allowed** when `itemDefectReturnFees` is `FreeReturn` or `freereturn` or `ReturnFeesCustomerResponsibility` or `returnfeescustomerresponsibility` | Shipping charged in that case | `MonetaryAmount` |
| `returnPolicySeasonalOverride.startDate` | Recommended | When it starts | ISO 8601 date with year, month and day, such as `2026-12-28` or `2026-12-28T09:30:00-03:00` |
| `returnPolicySeasonalOverride.endDate` | Recommended | When it ends | ISO 8601 date with year, month and day, such as `2026-12-28` or `2026-12-28T09:30:00-03:00` |
| `returnPolicySeasonalOverride.merchantReturnDays` | **Required** when `returnPolicyCategory` is `MerchantReturnFiniteReturnWindow` or `merchantreturnfinitereturnwindow` | Days to return the product | Date, date with time or whole number |

:::

::: details Inside `hasShippingService`

- At least one of these is **required**: `handlingTime.duration.value` or `handlingTime.duration.maxValue`.
- At least one of these is **required**: `shippingConditions.weight.minValue` or `shippingConditions.weight.maxValue`.
- At least one of these is **required**: `shippingConditions.numItems.minValue` or `shippingConditions.numItems.maxValue`.
- At least one of these is **required**: `shippingConditions.orderValue.minValue` or `shippingConditions.orderValue.maxValue`.
- At least one of these is **required**: `shippingConditions.seasonalOverride.validFrom` or `shippingConditions.seasonalOverride.validThrough`.

| Property | Level | What it is | Value |
|---|---|---|---|
| `shippingConditions` | **Required** | Cost and time, by destination or order value | `ShippingConditions` |
| `name` | Recommended | Name | Text |
| `description` | Recommended | Text about the item | Text or `TextObject` |
| `fulfillmentType` | Recommended | Delivery or collection point | `FulfillmentTypeEnumeration` |
| `handlingTime` | Recommended | Time to prepare the parcel | `QuantitativeValue` or `ServicePeriod` |
| `validForMemberTier` | Recommended | Member tier it is for | `MemberProgramTier` |
| `handlingTime.businessDays` | Recommended | Days that count for the time | `DayOfWeek` or `OpeningHoursSpecification` |
| `handlingTime.cutoffTime` | Recommended | Orders after this time count for the next day | Time |
| `handlingTime.duration` | Recommended | How long it lasts | `Duration` or `QuantitativeValue` |
| `handlingTime.duration.unitCode` | **Required** | Unit of the value | One of `DAY`, `d` |
| `handlingTime.duration.value` | **At least one**, see above | The value | Whole number, zero or more |
| `handlingTime.duration.maxValue` | **At least one**, see above<br>**Not allowed** when `value` is given | Highest value | Whole number, zero or more |
| `handlingTime.duration.minValue` | **Not allowed** when `value` is given | Lowest value | Whole number, zero or more |
| `shippingConditions.shippingRate` | **Not allowed** when `doesNotShip` is `true` | Cost of shipping | `MonetaryAmount` or `ShippingRateSettings` |
| `shippingConditions.transitTime` | **Not allowed** when `doesNotShip` is `true` | Time on the way | `QuantitativeValue` or `ServicePeriod` |
| `shippingConditions.shippingDestination.addressCountry` | **Required** | Country | Two-letter country code, such as `BR` |
| `shippingConditions.shippingDestination.postalCode` | **Not allowed** when `addressRegion` is given | Postal code | Text |
| `shippingConditions.shippingOrigin.addressCountry` | **Required** | Country | Two-letter country code, such as `BR` |
| `shippingConditions.shippingOrigin.postalCode` | **Not allowed** when `addressRegion` is given | Postal code | Text |
| `shippingConditions.weight.minValue` | **At least one**, see above | Lowest value | Number |
| `shippingConditions.weight.maxValue` | **At least one**, see above | Highest value | Number |
| `shippingConditions.weight.unitCode` | Optional | Unit of the value | One of `LBR`, `KGM` |
| `shippingConditions.numItems.minValue` | **At least one**, see above | Lowest value | Number |
| `shippingConditions.numItems.maxValue` | **At least one**, see above | Highest value | Number |
| `shippingConditions.orderValue.currency` | **Required** | Currency | Text |
| `shippingConditions.orderValue.minValue` | **At least one**, see above | Lowest value | Number |
| `shippingConditions.orderValue.maxValue` | **At least one**, see above | Highest value | Number |
| `shippingConditions.transitTime.businessDays` | Recommended | Days that count for the time | `DayOfWeek` or `OpeningHoursSpecification` |
| `shippingConditions.transitTime.duration` | Recommended | How long it lasts | `Duration` or `QuantitativeValue` |
| `shippingConditions.seasonalOverride.validFrom` | **At least one**, see above | First day it is valid | ISO 8601 date with year, month and day, such as `2026-12-28` or `2026-12-28T09:30:00-03:00` |
| `shippingConditions.seasonalOverride.validThrough` | **At least one**, see above | Last day it is valid | ISO 8601 date with year, month and day, such as `2026-12-28` or `2026-12-28T09:30:00-03:00` |

:::

::: details Inside `hasShippingService.shippingConditions.shippingRate`, when it is `MonetaryAmount`

- At least one of these is **required**: `value` or `maxValue`.

| Property | Level | What it is | Value |
|---|---|---|---|
| `currency` | **Required** | Currency | Text |
| `value` | **At least one**, see above | The value | True or false, number, `QualitativeValue`, `StructuredValue` or text |
| `maxValue` | **At least one**, see above<br>**Not allowed** when `value` is given | Highest value | Number |

:::

::: details Inside `hasShippingService.shippingConditions.shippingRate`, when it is `ShippingRateSettings`

- At least one of these is **required**: `orderPercentage` or `weightPercentage`.

| Property | Level | What it is | Value |
|---|---|---|---|
| `orderPercentage` | **At least one**, see above | Shipping as a fraction of the order value | Number from 0 to 1 |
| `weightPercentage` | **At least one**, see above | Shipping as a fraction of the weight | Number from 0 to 1 |

:::

Inside `hasShippingService.shippingConditions.transitTime.duration`: the same rules as inside `hasShippingService.handlingTime.duration`.

::: details Inside `hasMemberProgram`

| Property | Level | What it is | Value |
|---|---|---|---|
| `name` | **Required** | Name | Text |
| `description` | **Required** | Text about the item | Text or `TextObject` |
| `hasTiers` | **Required** | The levels of the program | `MemberProgramTier` |
| `url` | Recommended | Address of the page | Absolute URL |
| `hasTiers.name` | **Required** | Name | Text |
| `hasTiers.hasTierBenefit` | **Required** | What members of the tier get | One of `TierBenefitLoyaltyPoints`, `TierBenefitLoyaltyPrice` |
| `hasTiers.hasTierRequirement` | Recommended | What it takes to join the tier | `CreditCard`, `MonetaryAmount`, text or `UnitPriceSpecification` |
| `hasTiers.url` | Recommended | Address of the page | Absolute URL |
| `hasTiers.membershipPointsEarned` | Recommended when `hasTierBenefit` is `TierBenefitLoyaltyPoints` or `tierbenefitloyaltypoints` | Points a member earns | Number or `QuantitativeValue` |

:::
