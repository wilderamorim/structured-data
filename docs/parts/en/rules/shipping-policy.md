Generated from the rules of the `shipping-policy` profile, which follow [this Google page](https://developers.google.com/search/docs/appearance/structured-data/shipping-policy), checked on 2026-12-28.

| Property | Level | What it is | Value |
|---|---|---|---|
| `shippingConditions` | **Required** | Cost and time, by destination or order value | `ShippingConditions` |
| `name` | Recommended | Name | Text |
| `description` | Recommended | Text about the item | Text or `TextObject` |
| `fulfillmentType` | Recommended | Delivery or collection point | `FulfillmentTypeEnumeration` |
| `handlingTime` | Recommended | Time to prepare the parcel | `QuantitativeValue` or `ServicePeriod` |
| `validForMemberTier` | Recommended | Member tier it is for | `MemberProgramTier` |

::: details Inside `handlingTime`

- At least one of these is **required**: `duration.value` or `duration.maxValue`.

| Property | Level | What it is | Value |
|---|---|---|---|
| `businessDays` | Recommended | Days that count for the time | `DayOfWeek` or `OpeningHoursSpecification` |
| `cutoffTime` | Recommended | Orders after this time count for the next day | Time |
| `duration` | Recommended | How long it lasts | `Duration` or `QuantitativeValue` |
| `duration.unitCode` | **Required** | Unit of the value | One of `DAY`, `d` |
| `duration.value` | **At least one**, see above | The value | Whole number, zero or more |
| `duration.maxValue` | **At least one**, see above<br>**Not allowed** when `value` is given | Highest value | Whole number, zero or more |
| `duration.minValue` | **Not allowed** when `value` is given | Lowest value | Whole number, zero or more |

:::

::: details Inside `shippingConditions`

- At least one of these is **required**: `weight.minValue` or `weight.maxValue`.
- At least one of these is **required**: `numItems.minValue` or `numItems.maxValue`.
- At least one of these is **required**: `orderValue.minValue` or `orderValue.maxValue`.
- At least one of these is **required**: `seasonalOverride.validFrom` or `seasonalOverride.validThrough`.

| Property | Level | What it is | Value |
|---|---|---|---|
| `shippingRate` | **Not allowed** when `doesNotShip` is `true` | Cost of shipping | `MonetaryAmount` or `ShippingRateSettings` |
| `transitTime` | **Not allowed** when `doesNotShip` is `true` | Time on the way | `QuantitativeValue` or `ServicePeriod` |
| `shippingDestination.addressCountry` | **Required** | Country | Two-letter country code, such as `BR` |
| `shippingDestination.postalCode` | **Not allowed** when `addressRegion` is given | Postal code | Text |
| `shippingOrigin.addressCountry` | **Required** | Country | Two-letter country code, such as `BR` |
| `shippingOrigin.postalCode` | **Not allowed** when `addressRegion` is given | Postal code | Text |
| `weight.minValue` | **At least one**, see above | Lowest value | Number |
| `weight.maxValue` | **At least one**, see above | Highest value | Number |
| `weight.unitCode` | Optional | Unit of the value | One of `LBR`, `KGM` |
| `numItems.minValue` | **At least one**, see above | Lowest value | Number |
| `numItems.maxValue` | **At least one**, see above | Highest value | Number |
| `orderValue.currency` | **Required** | Currency | Text |
| `orderValue.minValue` | **At least one**, see above | Lowest value | Number |
| `orderValue.maxValue` | **At least one**, see above | Highest value | Number |
| `transitTime.businessDays` | Recommended | Days that count for the time | `DayOfWeek` or `OpeningHoursSpecification` |
| `transitTime.duration` | Recommended | How long it lasts | `Duration` or `QuantitativeValue` |
| `seasonalOverride.validFrom` | **At least one**, see above | First day it is valid | ISO 8601 date with year, month and day, such as `2026-12-28` or `2026-12-28T09:30:00-03:00` |
| `seasonalOverride.validThrough` | **At least one**, see above | Last day it is valid | ISO 8601 date with year, month and day, such as `2026-12-28` or `2026-12-28T09:30:00-03:00` |

:::

::: details Inside `shippingConditions.shippingRate`, when it is `MonetaryAmount`

- At least one of these is **required**: `value` or `maxValue`.

| Property | Level | What it is | Value |
|---|---|---|---|
| `currency` | **Required** | Currency | Text |
| `value` | **At least one**, see above | The value | True or false, number, `QualitativeValue`, `StructuredValue` or text |
| `maxValue` | **At least one**, see above<br>**Not allowed** when `value` is given | Highest value | Number |

:::

::: details Inside `shippingConditions.shippingRate`, when it is `ShippingRateSettings`

- At least one of these is **required**: `orderPercentage` or `weightPercentage`.

| Property | Level | What it is | Value |
|---|---|---|---|
| `orderPercentage` | **At least one**, see above | Shipping as a fraction of the order value | Number from 0 to 1 |
| `weightPercentage` | **At least one**, see above | Shipping as a fraction of the weight | Number from 0 to 1 |

:::

Inside `shippingConditions.transitTime.duration`: the same rules as inside `handlingTime.duration`.
