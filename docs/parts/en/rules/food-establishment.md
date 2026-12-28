Generated from the rules of the `food-establishment` profile, which follow [this Google page](https://developers.google.com/search/docs/appearance/structured-data/local-business), checked on 2026-12-28.

| Property | What it is | Level | Format |
|---|---|---|---|
| `address` | Postal address | **Required** |  |
| `name` | Name | **Required** |  |
| `geo` | Coordinates | Recommended |  |
| `openingHoursSpecification` | Opening hours | Recommended |  |
| `priceRange` | How expensive it is, such as $$ | Recommended | Shorter than 100 characters |
| `telephone` | Phone, with country and area code | Recommended |  |
| `url` | Address of the page | Recommended | Absolute URL |
| `menu` | Address of the menu | Recommended | Absolute URL |
| `servesCuisine` | Kind of food | Recommended |  |

::: details Inside `openingHoursSpecification`

| Property | What it is | Level | Format |
|---|---|---|---|
| `opens` | Opening time | Recommended | Time, such as `08:00` |
| `closes` | Closing time | Recommended | Time, such as `08:00` |
| `validFrom` | First day it is valid | Optional | Full ISO 8601 date |
| `validThrough` | Last day it is valid | Optional | Full ISO 8601 date |
| `dayOfWeek` | Days of the week | Recommended when `validFrom` is missing | One of `Monday`, `Tuesday`, `Wednesday`, `Thursday`, `Friday`, `Saturday`, `Sunday`, `PublicHolidays` |

:::

::: details Inside `geo`

| Property | What it is | Level | Format |
|---|---|---|---|
| `latitude` | Latitude | Recommended | Number |
| `longitude` | Longitude | Recommended | Number |

:::

::: details Inside `department`

| Property | What it is | Level | Format |
|---|---|---|---|
| `name` | Name | **Required** |  |
| `menu` | Address of the menu | Optional | Absolute URL |
| `priceRange` | How expensive it is, such as $$ | Optional | Shorter than 100 characters |

:::

Inside `department.openingHoursSpecification`: the same rules as inside `openingHoursSpecification`.

Inside `department.geo`: the same rules as inside `geo`.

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
| `reviewRating` | The rating given | **Required** |  |
| `datePublished` | When it was published | Recommended | Full ISO 8601 date |
| `author.name` | Name | **Required** | Shorter than 100 characters |
| `reviewRating.ratingValue` | The rating | **Required** |  |
| `reviewRating.bestRating` | Top of the rating scale, 5 when left out | Recommended |  |
| `reviewRating.worstRating` | Bottom of the rating scale, 1 when left out | Recommended |  |

:::

::: details Inside `hasMerchantReturnPolicy`

| Property | What it is | Level | Format |
|---|---|---|---|
| `merchantReturnLink` | Page with the return policy | Optional | Absolute URL |
| `applicableCountry` | Countries where the policy is valid | **Required** when `merchantReturnLink` is missing | Two-letter country code, such as `BR` |
| `returnPolicyCountry` | Country the product is sent back to | Recommended when `returnPolicyCategory` is `MerchantReturnFiniteReturnWindow` or `MerchantReturnUnlimitedWindow` | Two-letter country code, such as `BR` |
| `returnPolicyCategory` | Whether returns are accepted and for how long | **Required** when `merchantReturnLink` is missing | One of `MerchantReturnFiniteReturnWindow`, `MerchantReturnNotPermitted`, `MerchantReturnUnlimitedWindow` |
| `itemCondition` | New, used or refurbished | Recommended when `returnPolicyCategory` is `MerchantReturnFiniteReturnWindow` or `MerchantReturnUnlimitedWindow` | One of `DamagedCondition`, `NewCondition`, `RefurbishedCondition`, `UsedCondition` |
| `returnMethod` | By mail, in the store or at a kiosk | Recommended when `returnPolicyCategory` is `MerchantReturnFiniteReturnWindow` or `MerchantReturnUnlimitedWindow` | One of `ReturnAtKiosk`, `ReturnByMail`, `ReturnInStore` |
| `returnFees` | Who pays for the return | Recommended when `returnPolicyCategory` is `MerchantReturnFiniteReturnWindow` or `MerchantReturnUnlimitedWindow` | One of `FreeReturn`, `ReturnFeesCustomerResponsibility`, `ReturnShippingFees` |
| `refundType` | Refund, credit or exchange | Recommended when `returnPolicyCategory` is `MerchantReturnFiniteReturnWindow` or `MerchantReturnUnlimitedWindow` | One of `ExchangeRefund`, `FullRefund`, `StoreCreditRefund` |
| `returnLabelSource` | Where the return label comes from | Recommended when `returnPolicyCategory` is `MerchantReturnFiniteReturnWindow` or `MerchantReturnUnlimitedWindow` | One of `ReturnLabelCustomerResponsibility`, `ReturnLabelDownloadAndPrint`, `ReturnLabelInBox` |
| `customerRemorseReturnFees` | Who pays when the customer changes their mind | Recommended when `returnPolicyCategory` is `MerchantReturnFiniteReturnWindow` or `MerchantReturnUnlimitedWindow` | One of `FreeReturn`, `ReturnFeesCustomerResponsibility`, `ReturnShippingFees` |
| `customerRemorseReturnLabelSource` | Where the label comes from in that case | Recommended when `returnPolicyCategory` is `MerchantReturnFiniteReturnWindow` or `MerchantReturnUnlimitedWindow` | One of `ReturnLabelCustomerResponsibility`, `ReturnLabelDownloadAndPrint`, `ReturnLabelInBox` |
| `itemDefectReturnFees` | Who pays when the product is defective | Recommended when `returnPolicyCategory` is `MerchantReturnFiniteReturnWindow` or `MerchantReturnUnlimitedWindow` | One of `FreeReturn`, `ReturnFeesCustomerResponsibility`, `ReturnShippingFees` |
| `itemDefectReturnLabelSource` | Where the label comes from in that case | Recommended when `returnPolicyCategory` is `MerchantReturnFiniteReturnWindow` or `MerchantReturnUnlimitedWindow` | One of `ReturnLabelCustomerResponsibility`, `ReturnLabelDownloadAndPrint`, `ReturnLabelInBox` |
| `returnPolicySeasonalOverride.returnPolicyCategory` | Whether returns are accepted and for how long | **Required** | One of `MerchantReturnFiniteReturnWindow`, `MerchantReturnNotPermitted`, `MerchantReturnUnlimitedWindow` |
| `merchantReturnDays` | Days to return the product | **Required** when `returnPolicyCategory` is `MerchantReturnFiniteReturnWindow` |  |
| `restockingFee` | Fee kept from the refund | Recommended when `returnPolicyCategory` is `MerchantReturnFiniteReturnWindow` or `MerchantReturnUnlimitedWindow` |  |
| `returnShippingFeesAmount` | Shipping the customer pays | **Required** when `returnFees` is `ReturnShippingFees`<br>**Not allowed** when `returnFees` is `FreeReturn` or `ReturnFeesCustomerResponsibility` |  |
| `customerRemorseReturnShippingFeesAmount` | Shipping charged in that case | **Required** when `customerRemorseReturnFees` is `ReturnShippingFees`<br>**Not allowed** when `customerRemorseReturnFees` is `FreeReturn` or `ReturnFeesCustomerResponsibility` |  |
| `itemDefectReturnShippingFeesAmount` | Shipping charged in that case | **Required** when `itemDefectReturnFees` is `ReturnShippingFees`<br>**Not allowed** when `itemDefectReturnFees` is `FreeReturn` or `ReturnFeesCustomerResponsibility` |  |
| `returnPolicySeasonalOverride.startDate` | When it starts | Recommended | Full ISO 8601 date |
| `returnPolicySeasonalOverride.endDate` | When it ends | Recommended | Full ISO 8601 date |
| `returnPolicySeasonalOverride.merchantReturnDays` | Days to return the product | **Required** when `returnPolicyCategory` is `MerchantReturnFiniteReturnWindow` |  |

:::

::: details Inside `hasShippingService`

| Property | What it is | Level | Format |
|---|---|---|---|
| `shippingConditions` | Cost and time, by destination or order value | **Required** |  |
| `name` | Name | Recommended |  |
| `description` | Text about the item | Recommended |  |
| `fulfillmentType` | Delivery or collection point | Recommended |  |
| `handlingTime` | Time to prepare the parcel | Recommended |  |
| `validForMemberTier` | Member tier it is for | Recommended |  |
| `handlingTime.businessDays` | Days that count for the time | Recommended |  |
| `handlingTime.cutoffTime` | Orders after this time count for the next day | Recommended |  |
| `handlingTime.duration` | How long it lasts | Recommended |  |
| `handlingTime.duration.unitCode` | Unit of the value | **Required** | One of `DAY`, `d` |
| `handlingTime.duration.value` | The value | **Required**: this or `maxValue` |  |
| `handlingTime.duration.maxValue` | Highest value | **Required**: this or `value`<br>**Not allowed** when `value` is given |  |
| `handlingTime.duration.minValue` | Lowest value | **Not allowed** when `value` is given |  |
| `shippingConditions.shippingRate` | Cost of shipping | **Not allowed** when `doesNotShip` is `true` |  |
| `shippingConditions.transitTime` | Time on the way | **Not allowed** when `doesNotShip` is `true` |  |
| `shippingConditions.shippingDestination.addressCountry` | Country | **Required** | Two-letter country code, such as `BR` |
| `shippingConditions.shippingDestination.postalCode` | Postal code | **Not allowed** when `addressRegion` is given |  |
| `shippingConditions.shippingOrigin.addressCountry` | Country | **Required** | Two-letter country code, such as `BR` |
| `shippingConditions.shippingOrigin.postalCode` | Postal code | **Not allowed** when `addressRegion` is given |  |
| `shippingConditions.weight.minValue` | Lowest value | **Required**: this or `maxValue` |  |
| `shippingConditions.weight.maxValue` | Highest value | **Required**: this or `minValue` |  |
| `shippingConditions.weight.unitCode` | Unit of the value | Optional | One of `LBR`, `KGM` |
| `shippingConditions.numItems.minValue` | Lowest value | **Required**: this or `maxValue` |  |
| `shippingConditions.numItems.maxValue` | Highest value | **Required**: this or `minValue` |  |
| `shippingConditions.orderValue.currency` | Currency | **Required** |  |
| `shippingConditions.orderValue.minValue` | Lowest value | **Required**: this or `maxValue` |  |
| `shippingConditions.orderValue.maxValue` | Highest value | **Required**: this or `minValue` |  |
| `shippingConditions.transitTime.businessDays` | Days that count for the time | Recommended |  |
| `shippingConditions.transitTime.duration` | How long it lasts | Recommended |  |
| `shippingConditions.seasonalOverride.validFrom` | First day it is valid | **Required**: this or `validThrough` | Full ISO 8601 date |
| `shippingConditions.seasonalOverride.validThrough` | Last day it is valid | **Required**: this or `validFrom` | Full ISO 8601 date |

:::

::: details Inside `hasShippingService.shippingConditions.shippingRate`, when it is `MonetaryAmount`

| Property | What it is | Level | Format |
|---|---|---|---|
| `currency` | Currency | **Required** |  |
| `value` | The value | **Required**: this or `maxValue` |  |
| `maxValue` | Highest value | **Required**: this or `value`<br>**Not allowed** when `value` is given |  |

:::

::: details Inside `hasShippingService.shippingConditions.shippingRate`, when it is `ShippingRateSettings`

| Property | What it is | Level | Format |
|---|---|---|---|
| `orderPercentage` | Shipping as a fraction of the order value | **Required**: this or `weightPercentage` |  |
| `weightPercentage` | Shipping as a fraction of the weight | **Required**: this or `orderPercentage` |  |

:::

Inside `hasShippingService.shippingConditions.transitTime.duration`: the same rules as inside `hasShippingService.handlingTime.duration`.

::: details Inside `hasMemberProgram`

| Property | What it is | Level | Format |
|---|---|---|---|
| `name` | Name | **Required** |  |
| `description` | Text about the item | **Required** |  |
| `hasTiers` | The levels of the program | **Required** |  |
| `url` | Address of the page | Recommended | Absolute URL |
| `hasTiers.name` | Name | **Required** |  |
| `hasTiers.hasTierBenefit` | What members of the tier get | **Required** | One of `TierBenefitLoyaltyPoints`, `TierBenefitLoyaltyPrice` |
| `hasTiers.hasTierRequirement` | What it takes to join the tier | Recommended |  |
| `hasTiers.url` | Address of the page | Recommended | Absolute URL |
| `hasTiers.membershipPointsEarned` | Points a member earns | Recommended when `hasTierBenefit` is `TierBenefitLoyaltyPoints` |  |

:::
