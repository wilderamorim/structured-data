Generated from the rules of the `organization` profile, which follow [this Google page](https://developers.google.com/search/docs/appearance/structured-data/organization), checked on 2026-12-28.

| Property | What it is | Level | Format |
|---|---|---|---|
| `address` | Postal address | Recommended |  |
| `alternateName` | Another name it is known by | Recommended |  |
| `contactPoint` | A way to reach the company | Recommended |  |
| `description` | Text about the item | Recommended |  |
| `email` | E-mail address | Recommended |  |
| `foundingDate` | When the company was founded | Recommended | ISO 8601 date |
| `globalLocationNumber` | GS1 location number (GLN) | Recommended |  |
| `hasMemberProgram` | Loyalty program | Recommended |  |
| `hasMerchantReturnPolicy` | Return policy | Recommended |  |
| `hasShippingService` | Shipping policy | Recommended |  |
| `legalName` | Registered name | Recommended |  |
| `logo` | Logo | Recommended | Absolute URL |
| `naics` | NAICS code of the activity | Recommended |  |
| `name` | Name | Recommended |  |
| `numberOfEmployees` | How many people work there | Recommended |  |
| `sameAs` | Other pages about the same thing, such as profiles | Recommended | Absolute URL |
| `taxID` | Tax id, such as the CNPJ | Recommended |  |
| `telephone` | Phone, with country and area code | Recommended |  |
| `url` | Address of the page | Recommended | Absolute URL |
| `vatID` | VAT number | Recommended |  |
| `iso6523Code` | Company identifier in the ISO 6523 format | Recommended: this or `duns`, `leiCode` |  |
| `duns` | D-U-N-S number | Recommended: this or `iso6523Code`, `leiCode` |  |
| `leiCode` | LEI code | Recommended: this or `iso6523Code`, `duns` |  |

::: details Inside `address`

Plain text is accepted too. When it is a node:

| Property | What it is | Level | Format |
|---|---|---|---|
| `addressCountry` | Country | Recommended |  |
| `addressLocality` | City | Recommended |  |
| `addressRegion` | State or region | Recommended |  |
| `postalCode` | Postal code | Recommended |  |
| `streetAddress` | Street and number | Recommended |  |

:::

::: details Inside `contactPoint`

| Property | What it is | Level | Format |
|---|---|---|---|
| `email` | E-mail address | Recommended |  |
| `telephone` | Phone, with country and area code | Recommended |  |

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
