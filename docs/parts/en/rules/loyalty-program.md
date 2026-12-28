Generated from the rules of the `loyalty-program` profile, which follow [this Google page](https://developers.google.com/search/docs/appearance/structured-data/loyalty-program), checked on 2026-12-28.

| Property | Level | What it is | Value |
|---|---|---|---|
| `name` | **Required** | Name | Text |
| `description` | **Required** | Text about the item | Text or `TextObject` |
| `hasTiers` | **Required** | The levels of the program | `MemberProgramTier` |
| `url` | Recommended | Address of the page | Absolute URL |

::: details Inside `hasTiers`

| Property | Level | What it is | Value |
|---|---|---|---|
| `name` | **Required** | Name | Text |
| `hasTierBenefit` | **Required** | What members of the tier get | One of `TierBenefitLoyaltyPoints`, `TierBenefitLoyaltyPrice` |
| `hasTierRequirement` | Recommended | What it takes to join the tier | `CreditCard`, `MonetaryAmount`, text or `UnitPriceSpecification` |
| `url` | Recommended | Address of the page | Absolute URL |
| `membershipPointsEarned` | Recommended when `hasTierBenefit` is `TierBenefitLoyaltyPoints` or `tierbenefitloyaltypoints` | Points a member earns | Number or `QuantitativeValue` |

:::
