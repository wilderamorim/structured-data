Gerado das regras do perfil `merchant-return-policy`, que seguem [esta página do Google](https://developers.google.com/search/docs/appearance/structured-data/return-policy), conferida em 28/12/2026.

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `merchantReturnLink` | Página com a política de devolução | Opcional | URL absoluta |
| `applicableCountry` | Países em que a política vale | **Obrigatória** quando `merchantReturnLink` não é informada | Código do país com duas letras, como `BR` |
| `returnPolicyCountry` | País para onde o produto volta | Recomendada quando `returnPolicyCategory` é `MerchantReturnFiniteReturnWindow` ou `MerchantReturnUnlimitedWindow` | Código do país com duas letras, como `BR` |
| `returnPolicyCategory` | Se aceita devolução e por quanto tempo | **Obrigatória** quando `merchantReturnLink` não é informada | Um destes: `MerchantReturnFiniteReturnWindow`, `MerchantReturnNotPermitted`, `MerchantReturnUnlimitedWindow` |
| `itemCondition` | Novo, usado ou recondicionado | Recomendada quando `returnPolicyCategory` é `MerchantReturnFiniteReturnWindow` ou `MerchantReturnUnlimitedWindow` | Um destes: `DamagedCondition`, `NewCondition`, `RefurbishedCondition`, `UsedCondition` |
| `returnMethod` | Pelo correio, na loja ou em quiosque | Recomendada quando `returnPolicyCategory` é `MerchantReturnFiniteReturnWindow` ou `MerchantReturnUnlimitedWindow` | Um destes: `ReturnAtKiosk`, `ReturnByMail`, `ReturnInStore` |
| `returnFees` | Quem paga a devolução | Recomendada quando `returnPolicyCategory` é `MerchantReturnFiniteReturnWindow` ou `MerchantReturnUnlimitedWindow` | Um destes: `FreeReturn`, `ReturnFeesCustomerResponsibility`, `ReturnShippingFees` |
| `refundType` | Reembolso, crédito ou troca | Recomendada quando `returnPolicyCategory` é `MerchantReturnFiniteReturnWindow` ou `MerchantReturnUnlimitedWindow` | Um destes: `ExchangeRefund`, `FullRefund`, `StoreCreditRefund` |
| `returnLabelSource` | De onde vem a etiqueta de devolução | Recomendada quando `returnPolicyCategory` é `MerchantReturnFiniteReturnWindow` ou `MerchantReturnUnlimitedWindow` | Um destes: `ReturnLabelCustomerResponsibility`, `ReturnLabelDownloadAndPrint`, `ReturnLabelInBox` |
| `customerRemorseReturnFees` | Quem paga quando o cliente se arrepende | Recomendada quando `returnPolicyCategory` é `MerchantReturnFiniteReturnWindow` ou `MerchantReturnUnlimitedWindow` | Um destes: `FreeReturn`, `ReturnFeesCustomerResponsibility`, `ReturnShippingFees` |
| `customerRemorseReturnLabelSource` | De onde vem a etiqueta nesse caso | Recomendada quando `returnPolicyCategory` é `MerchantReturnFiniteReturnWindow` ou `MerchantReturnUnlimitedWindow` | Um destes: `ReturnLabelCustomerResponsibility`, `ReturnLabelDownloadAndPrint`, `ReturnLabelInBox` |
| `itemDefectReturnFees` | Quem paga quando o produto tem defeito | Recomendada quando `returnPolicyCategory` é `MerchantReturnFiniteReturnWindow` ou `MerchantReturnUnlimitedWindow` | Um destes: `FreeReturn`, `ReturnFeesCustomerResponsibility`, `ReturnShippingFees` |
| `itemDefectReturnLabelSource` | De onde vem a etiqueta nesse caso | Recomendada quando `returnPolicyCategory` é `MerchantReturnFiniteReturnWindow` ou `MerchantReturnUnlimitedWindow` | Um destes: `ReturnLabelCustomerResponsibility`, `ReturnLabelDownloadAndPrint`, `ReturnLabelInBox` |
| `returnPolicySeasonalOverride.returnPolicyCategory` | Se aceita devolução e por quanto tempo | Opcional | Um destes: `MerchantReturnFiniteReturnWindow`, `MerchantReturnNotPermitted`, `MerchantReturnUnlimitedWindow` |
| `merchantReturnDays` | Dias para devolver o produto | **Obrigatória** quando `returnPolicyCategory` é `MerchantReturnFiniteReturnWindow` |  |
| `restockingFee` | Taxa descontada do reembolso | Recomendada quando `returnPolicyCategory` é `MerchantReturnFiniteReturnWindow` ou `MerchantReturnUnlimitedWindow` |  |
| `returnShippingFeesAmount` | Frete que o cliente paga | **Obrigatória** quando `returnFees` é `ReturnShippingFees`<br>**Não permitida** quando `returnFees` é `FreeReturn` ou `ReturnFeesCustomerResponsibility` |  |
| `customerRemorseReturnShippingFeesAmount` | Frete cobrado nesse caso | **Obrigatória** quando `customerRemorseReturnFees` é `ReturnShippingFees`<br>**Não permitida** quando `customerRemorseReturnFees` é `FreeReturn` ou `ReturnFeesCustomerResponsibility` |  |
| `itemDefectReturnShippingFeesAmount` | Frete cobrado nesse caso | **Obrigatória** quando `itemDefectReturnFees` é `ReturnShippingFees`<br>**Não permitida** quando `itemDefectReturnFees` é `FreeReturn` ou `ReturnFeesCustomerResponsibility` |  |

::: details Dentro de `returnPolicySeasonalOverride`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `returnPolicyCategory` | Se aceita devolução e por quanto tempo | **Obrigatória** |  |
| `startDate` | Quando começa | Recomendada | Data ISO 8601 completa |
| `endDate` | Quando termina | Recomendada | Data ISO 8601 completa |
| `merchantReturnDays` | Dias para devolver o produto | **Obrigatória** quando `returnPolicyCategory` é `MerchantReturnFiniteReturnWindow` |  |

:::
