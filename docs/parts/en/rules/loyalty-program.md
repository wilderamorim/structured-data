Generated from the rules of the `loyalty-program` profile, which follow [this Google page](https://developers.google.com/search/docs/appearance/structured-data/loyalty-program), checked on 2026-12-28.

| Property | What it is | Level | Format |
|---|---|---|---|
| `name` | Name | **Required** |  |
| `description` | Text about the item | **Required** |  |
| `hasTiers` | The levels of the program | **Required** |  |
| `url` | Address of the page | Recommended | Absolute URL |

::: details Inside `hasTiers`

| Property | What it is | Level | Format |
|---|---|---|---|
| `name` | Name | **Required** |  |
| `hasTierBenefit` | What members of the tier get | **Required** | One of `TierBenefitLoyaltyPoints`, `TierBenefitLoyaltyPrice` |
| `hasTierRequirement` | What it takes to join the tier | Recommended |  |
| `url` | Address of the page | Recommended | Absolute URL |
| `membershipPointsEarned` | Points a member earns | Recommended when `hasTierBenefit` is `TierBenefitLoyaltyPoints` |  |

:::
