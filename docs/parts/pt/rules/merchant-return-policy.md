Gerado das regras do perfil `merchant-return-policy`, que seguem [esta página do Google](https://developers.google.com/search/docs/appearance/structured-data/return-policy), conferida em 28/12/2026.

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `merchantReturnLink` | Opcional | Página com a política de devolução | URL absoluta |
| `applicableCountry` | **Obrigatória** quando `merchantReturnLink` não é informada | Países em que a política vale | Código do país com duas letras, como `BR` |
| `returnPolicyCountry` | Recomendada quando `returnPolicyCategory` é `MerchantReturnFiniteReturnWindow` ou `MerchantReturnUnlimitedWindow` | País para onde o produto volta | Código do país com duas letras, como `BR` |
| `returnPolicyCategory` | **Obrigatória** quando `merchantReturnLink` não é informada | Se aceita devolução e por quanto tempo | Um destes: `MerchantReturnFiniteReturnWindow`, `MerchantReturnNotPermitted`, `MerchantReturnUnlimitedWindow` |
| `itemCondition` | Recomendada quando `returnPolicyCategory` é `MerchantReturnFiniteReturnWindow` ou `MerchantReturnUnlimitedWindow` | Novo, usado ou recondicionado | Um destes: `DamagedCondition`, `NewCondition`, `RefurbishedCondition`, `UsedCondition` |
| `returnMethod` | Recomendada quando `returnPolicyCategory` é `MerchantReturnFiniteReturnWindow` ou `MerchantReturnUnlimitedWindow` | Pelo correio, na loja ou em quiosque | Um destes: `ReturnAtKiosk`, `ReturnByMail`, `ReturnInStore` |
| `returnFees` | Recomendada quando `returnPolicyCategory` é `MerchantReturnFiniteReturnWindow` ou `MerchantReturnUnlimitedWindow` | Quem paga a devolução | Um destes: `FreeReturn`, `ReturnFeesCustomerResponsibility`, `ReturnShippingFees` |
| `refundType` | Recomendada quando `returnPolicyCategory` é `MerchantReturnFiniteReturnWindow` ou `MerchantReturnUnlimitedWindow` | Reembolso, crédito ou troca | Um destes: `ExchangeRefund`, `FullRefund`, `StoreCreditRefund` |
| `returnLabelSource` | Recomendada quando `returnPolicyCategory` é `MerchantReturnFiniteReturnWindow` ou `MerchantReturnUnlimitedWindow` | De onde vem a etiqueta de devolução | Um destes: `ReturnLabelCustomerResponsibility`, `ReturnLabelDownloadAndPrint`, `ReturnLabelInBox` |
| `customerRemorseReturnFees` | Recomendada quando `returnPolicyCategory` é `MerchantReturnFiniteReturnWindow` ou `MerchantReturnUnlimitedWindow` | Quem paga quando o cliente se arrepende | Um destes: `FreeReturn`, `ReturnFeesCustomerResponsibility`, `ReturnShippingFees` |
| `customerRemorseReturnLabelSource` | Recomendada quando `returnPolicyCategory` é `MerchantReturnFiniteReturnWindow` ou `MerchantReturnUnlimitedWindow` | De onde vem a etiqueta nesse caso | Um destes: `ReturnLabelCustomerResponsibility`, `ReturnLabelDownloadAndPrint`, `ReturnLabelInBox` |
| `itemDefectReturnFees` | Recomendada quando `returnPolicyCategory` é `MerchantReturnFiniteReturnWindow` ou `MerchantReturnUnlimitedWindow` | Quem paga quando o produto tem defeito | Um destes: `FreeReturn`, `ReturnFeesCustomerResponsibility`, `ReturnShippingFees` |
| `itemDefectReturnLabelSource` | Recomendada quando `returnPolicyCategory` é `MerchantReturnFiniteReturnWindow` ou `MerchantReturnUnlimitedWindow` | De onde vem a etiqueta nesse caso | Um destes: `ReturnLabelCustomerResponsibility`, `ReturnLabelDownloadAndPrint`, `ReturnLabelInBox` |
| `returnPolicySeasonalOverride.returnPolicyCategory` | Opcional | Se aceita devolução e por quanto tempo | Um destes: `MerchantReturnFiniteReturnWindow`, `MerchantReturnNotPermitted`, `MerchantReturnUnlimitedWindow` |
| `merchantReturnDays` | **Obrigatória** quando `returnPolicyCategory` é `MerchantReturnFiniteReturnWindow` | Dias para devolver o produto | Data, data com hora ou número inteiro |
| `restockingFee` | Recomendada quando `returnPolicyCategory` é `MerchantReturnFiniteReturnWindow` ou `MerchantReturnUnlimitedWindow` | Taxa descontada do reembolso | `MonetaryAmount` ou número |
| `returnShippingFeesAmount` | **Obrigatória** quando `returnFees` é `ReturnShippingFees`<br>**Não permitida** quando `returnFees` é `FreeReturn` ou `ReturnFeesCustomerResponsibility` | Frete que o cliente paga | `MonetaryAmount` |
| `customerRemorseReturnShippingFeesAmount` | **Obrigatória** quando `customerRemorseReturnFees` é `ReturnShippingFees`<br>**Não permitida** quando `customerRemorseReturnFees` é `FreeReturn` ou `ReturnFeesCustomerResponsibility` | Frete cobrado nesse caso | `MonetaryAmount` |
| `itemDefectReturnShippingFeesAmount` | **Obrigatória** quando `itemDefectReturnFees` é `ReturnShippingFees`<br>**Não permitida** quando `itemDefectReturnFees` é `FreeReturn` ou `ReturnFeesCustomerResponsibility` | Frete cobrado nesse caso | `MonetaryAmount` |

::: details Dentro de `returnPolicySeasonalOverride`

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `returnPolicyCategory` | **Obrigatória** | Se aceita devolução e por quanto tempo | `MerchantReturnEnumeration` |
| `startDate` | Recomendada | Quando começa | Data ISO 8601 com ano, mês e dia, como `2026-12-28` ou `2026-12-28T09:30:00-03:00` |
| `endDate` | Recomendada | Quando termina | Data ISO 8601 com ano, mês e dia, como `2026-12-28` ou `2026-12-28T09:30:00-03:00` |
| `merchantReturnDays` | **Obrigatória** quando `returnPolicyCategory` é `MerchantReturnFiniteReturnWindow` | Dias para devolver o produto | Data, data com hora ou número inteiro |

:::
