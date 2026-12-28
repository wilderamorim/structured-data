Generated from the rules of the `shipping-policy` profile, which follow [this Google page](https://developers.google.com/search/docs/appearance/structured-data/shipping-policy), checked on 2026-12-28.

| Property | What it is | Level | Format |
|---|---|---|---|
| `shippingConditions` | Cost and time, by destination or order value | **Required** |  |
| `name` | Name | Recommended |  |
| `description` | Text about the item | Recommended |  |
| `fulfillmentType` | Delivery or collection point | Recommended |  |
| `handlingTime` | Time to prepare the parcel | Recommended |  |
| `validForMemberTier` | Member tier it is for | Recommended |  |

::: details Inside `handlingTime`

| Property | What it is | Level | Format |
|---|---|---|---|
| `businessDays` | Days that count for the time | Recommended |  |
| `cutoffTime` | Orders after this time count for the next day | Recommended |  |
| `duration` | How long it lasts | Recommended |  |
| `duration.unitCode` | Unit of the value | **Required** | One of `DAY`, `d` |
| `duration.value` | The value | **Required**: this or `maxValue` |  |
| `duration.maxValue` | Highest value | **Required**: this or `value`<br>**Not allowed** when `value` is given |  |
| `duration.minValue` | Lowest value | **Not allowed** when `value` is given |  |

:::

::: details Inside `shippingConditions`

| Property | What it is | Level | Format |
|---|---|---|---|
| `shippingRate` | Cost of shipping | **Not allowed** when `doesNotShip` is `true` |  |
| `transitTime` | Time on the way | **Not allowed** when `doesNotShip` is `true` |  |
| `shippingDestination.addressCountry` | Country | **Required** | Two-letter country code, such as `BR` |
| `shippingDestination.postalCode` | Postal code | **Not allowed** when `addressRegion` is given |  |
| `shippingOrigin.addressCountry` | Country | **Required** | Two-letter country code, such as `BR` |
| `shippingOrigin.postalCode` | Postal code | **Not allowed** when `addressRegion` is given |  |
| `weight.minValue` | Lowest value | **Required**: this or `maxValue` |  |
| `weight.maxValue` | Highest value | **Required**: this or `minValue` |  |
| `weight.unitCode` | Unit of the value | Optional | One of `LBR`, `KGM` |
| `numItems.minValue` | Lowest value | **Required**: this or `maxValue` |  |
| `numItems.maxValue` | Highest value | **Required**: this or `minValue` |  |
| `orderValue.currency` | Currency | **Required** |  |
| `orderValue.minValue` | Lowest value | **Required**: this or `maxValue` |  |
| `orderValue.maxValue` | Highest value | **Required**: this or `minValue` |  |
| `transitTime.businessDays` | Days that count for the time | Recommended |  |
| `transitTime.duration` | How long it lasts | Recommended |  |
| `seasonalOverride.validFrom` | First day it is valid | **Required**: this or `validThrough` | Full ISO 8601 date |
| `seasonalOverride.validThrough` | Last day it is valid | **Required**: this or `validFrom` | Full ISO 8601 date |

:::

::: details Inside `shippingConditions.shippingRate`, when it is `MonetaryAmount`

| Property | What it is | Level | Format |
|---|---|---|---|
| `currency` | Currency | **Required** |  |
| `value` | The value | **Required**: this or `maxValue` |  |
| `maxValue` | Highest value | **Required**: this or `value`<br>**Not allowed** when `value` is given |  |

:::

::: details Inside `shippingConditions.shippingRate`, when it is `ShippingRateSettings`

| Property | What it is | Level | Format |
|---|---|---|---|
| `orderPercentage` | Shipping as a fraction of the order value | **Required**: this or `weightPercentage` |  |
| `weightPercentage` | Shipping as a fraction of the weight | **Required**: this or `orderPercentage` |  |

:::

Inside `shippingConditions.transitTime.duration`: the same rules as inside `handlingTime.duration`.
