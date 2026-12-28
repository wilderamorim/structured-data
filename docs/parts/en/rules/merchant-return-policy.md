Generated from the rules of the `merchant-return-policy` profile, which follow [this Google page](https://developers.google.com/search/docs/appearance/structured-data/return-policy), checked on 2026-12-28.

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
| `returnPolicySeasonalOverride.returnPolicyCategory` | Optional | Whether returns are accepted and for how long | One of `MerchantReturnFiniteReturnWindow`, `MerchantReturnNotPermitted`, `MerchantReturnUnlimitedWindow` |
| `merchantReturnDays` | **Required** when `returnPolicyCategory` is `MerchantReturnFiniteReturnWindow` or `merchantreturnfinitereturnwindow` | Days to return the product | Date, date with time or whole number |
| `restockingFee` | Recommended when `returnPolicyCategory` is `MerchantReturnFiniteReturnWindow` or `merchantreturnfinitereturnwindow` or `MerchantReturnUnlimitedWindow` or `merchantreturnunlimitedwindow` | Fee kept from the refund | `MonetaryAmount` or number |
| `returnShippingFeesAmount` | **Required** when `returnFees` is `ReturnShippingFees` or `returnshippingfees`<br>**Not allowed** when `returnFees` is missing<br>**Not allowed** when `returnFees` is `FreeReturn` or `freereturn` or `ReturnFeesCustomerResponsibility` or `returnfeescustomerresponsibility` | Shipping the customer pays | `MonetaryAmount` |
| `customerRemorseReturnShippingFeesAmount` | **Required** when `customerRemorseReturnFees` is `ReturnShippingFees` or `returnshippingfees`<br>**Not allowed** when `customerRemorseReturnFees` is missing<br>**Not allowed** when `customerRemorseReturnFees` is `FreeReturn` or `freereturn` or `ReturnFeesCustomerResponsibility` or `returnfeescustomerresponsibility` | Shipping charged in that case | `MonetaryAmount` |
| `itemDefectReturnShippingFeesAmount` | **Required** when `itemDefectReturnFees` is `ReturnShippingFees` or `returnshippingfees`<br>**Not allowed** when `itemDefectReturnFees` is missing<br>**Not allowed** when `itemDefectReturnFees` is `FreeReturn` or `freereturn` or `ReturnFeesCustomerResponsibility` or `returnfeescustomerresponsibility` | Shipping charged in that case | `MonetaryAmount` |

::: details Inside `returnPolicySeasonalOverride`

| Property | Level | What it is | Value |
|---|---|---|---|
| `returnPolicyCategory` | **Required** | Whether returns are accepted and for how long | `MerchantReturnEnumeration` |
| `startDate` | Recommended | When it starts | ISO 8601 date with year, month and day, such as `2026-12-28` or `2026-12-28T09:30:00-03:00` |
| `endDate` | Recommended | When it ends | ISO 8601 date with year, month and day, such as `2026-12-28` or `2026-12-28T09:30:00-03:00` |
| `merchantReturnDays` | **Required** when `returnPolicyCategory` is `MerchantReturnFiniteReturnWindow` or `merchantreturnfinitereturnwindow` | Days to return the product | Date, date with time or whole number |

:::
