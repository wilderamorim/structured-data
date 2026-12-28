Generated from the rules of the `merchant-return-policy` profile, which follow [this Google page](https://developers.google.com/search/docs/appearance/structured-data/return-policy), checked on 2026-12-28.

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
| `returnPolicySeasonalOverride.returnPolicyCategory` | Whether returns are accepted and for how long | Optional | One of `MerchantReturnFiniteReturnWindow`, `MerchantReturnNotPermitted`, `MerchantReturnUnlimitedWindow` |
| `merchantReturnDays` | Days to return the product | **Required** when `returnPolicyCategory` is `MerchantReturnFiniteReturnWindow` |  |
| `restockingFee` | Fee kept from the refund | Recommended when `returnPolicyCategory` is `MerchantReturnFiniteReturnWindow` or `MerchantReturnUnlimitedWindow` |  |
| `returnShippingFeesAmount` | Shipping the customer pays | **Required** when `returnFees` is `ReturnShippingFees`<br>**Not allowed** when `returnFees` is `FreeReturn` or `ReturnFeesCustomerResponsibility` |  |
| `customerRemorseReturnShippingFeesAmount` | Shipping charged in that case | **Required** when `customerRemorseReturnFees` is `ReturnShippingFees`<br>**Not allowed** when `customerRemorseReturnFees` is `FreeReturn` or `ReturnFeesCustomerResponsibility` |  |
| `itemDefectReturnShippingFeesAmount` | Shipping charged in that case | **Required** when `itemDefectReturnFees` is `ReturnShippingFees`<br>**Not allowed** when `itemDefectReturnFees` is `FreeReturn` or `ReturnFeesCustomerResponsibility` |  |

::: details Inside `returnPolicySeasonalOverride`

| Property | What it is | Level | Format |
|---|---|---|---|
| `returnPolicyCategory` | Whether returns are accepted and for how long | **Required** |  |
| `startDate` | When it starts | Recommended | Full ISO 8601 date |
| `endDate` | When it ends | Recommended | Full ISO 8601 date |
| `merchantReturnDays` | Days to return the product | **Required** when `returnPolicyCategory` is `MerchantReturnFiniteReturnWindow` |  |

:::
