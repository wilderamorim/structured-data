Gerado das regras do perfil `organization`, que seguem [esta página do Google](https://developers.google.com/search/docs/appearance/structured-data/organization), conferida em 28/12/2026.

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `address` | Endereço postal | Recomendada |  |
| `alternateName` | Outro nome pelo qual é conhecido | Recomendada |  |
| `contactPoint` | Um canal de contato da empresa | Recomendada |  |
| `description` | Texto sobre o item | Recomendada |  |
| `email` | E-mail | Recomendada |  |
| `foundingDate` | Quando a empresa foi fundada | Recomendada | Data ISO 8601 |
| `globalLocationNumber` | Número de localização da GS1 (GLN) | Recomendada |  |
| `hasMemberProgram` | Programa de fidelidade | Recomendada |  |
| `hasMerchantReturnPolicy` | Política de devolução | Recomendada |  |
| `hasShippingService` | Política de frete | Recomendada |  |
| `legalName` | Razão social | Recomendada |  |
| `logo` | Logotipo | Recomendada | URL absoluta |
| `naics` | Código NAICS da atividade | Recomendada |  |
| `name` | Nome | Recomendada |  |
| `numberOfEmployees` | Quantas pessoas trabalham lá | Recomendada |  |
| `sameAs` | Outras páginas sobre a mesma coisa, como perfis | Recomendada | URL absoluta |
| `taxID` | Identificador fiscal, como o CNPJ | Recomendada |  |
| `telephone` | Telefone, com país e DDD | Recomendada |  |
| `url` | Endereço da página | Recomendada | URL absoluta |
| `vatID` | Número de VAT | Recomendada |  |
| `iso6523Code` | Identificador da empresa no formato ISO 6523 | Recomendada: esta ou `duns`, `leiCode` |  |
| `duns` | Número D-U-N-S | Recomendada: esta ou `iso6523Code`, `leiCode` |  |
| `leiCode` | Código LEI | Recomendada: esta ou `iso6523Code`, `duns` |  |

::: details Dentro de `address`

Texto simples também é aceito. Quando é um nó:

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `addressCountry` | País | Recomendada |  |
| `addressLocality` | Cidade | Recomendada |  |
| `addressRegion` | Estado ou região | Recomendada |  |
| `postalCode` | CEP | Recomendada |  |
| `streetAddress` | Rua e número | Recomendada |  |

:::

::: details Dentro de `contactPoint`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `email` | E-mail | Recomendada |  |
| `telephone` | Telefone, com país e DDD | Recomendada |  |

:::

::: details Dentro de `hasMerchantReturnPolicy`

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
| `returnPolicySeasonalOverride.returnPolicyCategory` | Se aceita devolução e por quanto tempo | **Obrigatória** | Um destes: `MerchantReturnFiniteReturnWindow`, `MerchantReturnNotPermitted`, `MerchantReturnUnlimitedWindow` |
| `merchantReturnDays` | Dias para devolver o produto | **Obrigatória** quando `returnPolicyCategory` é `MerchantReturnFiniteReturnWindow` |  |
| `restockingFee` | Taxa descontada do reembolso | Recomendada quando `returnPolicyCategory` é `MerchantReturnFiniteReturnWindow` ou `MerchantReturnUnlimitedWindow` |  |
| `returnShippingFeesAmount` | Frete que o cliente paga | **Obrigatória** quando `returnFees` é `ReturnShippingFees`<br>**Não permitida** quando `returnFees` é `FreeReturn` ou `ReturnFeesCustomerResponsibility` |  |
| `customerRemorseReturnShippingFeesAmount` | Frete cobrado nesse caso | **Obrigatória** quando `customerRemorseReturnFees` é `ReturnShippingFees`<br>**Não permitida** quando `customerRemorseReturnFees` é `FreeReturn` ou `ReturnFeesCustomerResponsibility` |  |
| `itemDefectReturnShippingFeesAmount` | Frete cobrado nesse caso | **Obrigatória** quando `itemDefectReturnFees` é `ReturnShippingFees`<br>**Não permitida** quando `itemDefectReturnFees` é `FreeReturn` ou `ReturnFeesCustomerResponsibility` |  |
| `returnPolicySeasonalOverride.startDate` | Quando começa | Recomendada | Data ISO 8601 completa |
| `returnPolicySeasonalOverride.endDate` | Quando termina | Recomendada | Data ISO 8601 completa |
| `returnPolicySeasonalOverride.merchantReturnDays` | Dias para devolver o produto | **Obrigatória** quando `returnPolicyCategory` é `MerchantReturnFiniteReturnWindow` |  |

:::

::: details Dentro de `hasShippingService`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `shippingConditions` | Custo e prazo, por destino ou valor do pedido | **Obrigatória** |  |
| `name` | Nome | Recomendada |  |
| `description` | Texto sobre o item | Recomendada |  |
| `fulfillmentType` | Entrega ou ponto de retirada | Recomendada |  |
| `handlingTime` | Tempo para preparar o pacote | Recomendada |  |
| `validForMemberTier` | Nível de fidelidade a que se aplica | Recomendada |  |
| `handlingTime.businessDays` | Dias que contam no prazo | Recomendada |  |
| `handlingTime.cutoffTime` | Pedidos depois desse horário contam para o dia seguinte | Recomendada |  |
| `handlingTime.duration` | Quanto tempo dura | Recomendada |  |
| `handlingTime.duration.unitCode` | Unidade do valor | **Obrigatória** | Um destes: `DAY`, `d` |
| `handlingTime.duration.value` | O valor | **Obrigatória**: esta ou `maxValue` |  |
| `handlingTime.duration.maxValue` | Valor máximo | **Obrigatória**: esta ou `value`<br>**Não permitida** quando `value` é informada |  |
| `handlingTime.duration.minValue` | Valor mínimo | **Não permitida** quando `value` é informada |  |
| `shippingConditions.shippingRate` | Custo do frete | **Não permitida** quando `doesNotShip` é `true` |  |
| `shippingConditions.transitTime` | Tempo de transporte | **Não permitida** quando `doesNotShip` é `true` |  |
| `shippingConditions.shippingDestination.addressCountry` | País | **Obrigatória** | Código do país com duas letras, como `BR` |
| `shippingConditions.shippingDestination.postalCode` | CEP | **Não permitida** quando `addressRegion` é informada |  |
| `shippingConditions.shippingOrigin.addressCountry` | País | **Obrigatória** | Código do país com duas letras, como `BR` |
| `shippingConditions.shippingOrigin.postalCode` | CEP | **Não permitida** quando `addressRegion` é informada |  |
| `shippingConditions.weight.minValue` | Valor mínimo | **Obrigatória**: esta ou `maxValue` |  |
| `shippingConditions.weight.maxValue` | Valor máximo | **Obrigatória**: esta ou `minValue` |  |
| `shippingConditions.weight.unitCode` | Unidade do valor | Opcional | Um destes: `LBR`, `KGM` |
| `shippingConditions.numItems.minValue` | Valor mínimo | **Obrigatória**: esta ou `maxValue` |  |
| `shippingConditions.numItems.maxValue` | Valor máximo | **Obrigatória**: esta ou `minValue` |  |
| `shippingConditions.orderValue.currency` | Moeda | **Obrigatória** |  |
| `shippingConditions.orderValue.minValue` | Valor mínimo | **Obrigatória**: esta ou `maxValue` |  |
| `shippingConditions.orderValue.maxValue` | Valor máximo | **Obrigatória**: esta ou `minValue` |  |
| `shippingConditions.transitTime.businessDays` | Dias que contam no prazo | Recomendada |  |
| `shippingConditions.transitTime.duration` | Quanto tempo dura | Recomendada |  |
| `shippingConditions.seasonalOverride.validFrom` | Primeiro dia de validade | **Obrigatória**: esta ou `validThrough` | Data ISO 8601 completa |
| `shippingConditions.seasonalOverride.validThrough` | Último dia de validade | **Obrigatória**: esta ou `validFrom` | Data ISO 8601 completa |

:::

::: details Dentro de `hasShippingService.shippingConditions.shippingRate`, quando é `MonetaryAmount`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `currency` | Moeda | **Obrigatória** |  |
| `value` | O valor | **Obrigatória**: esta ou `maxValue` |  |
| `maxValue` | Valor máximo | **Obrigatória**: esta ou `value`<br>**Não permitida** quando `value` é informada |  |

:::

::: details Dentro de `hasShippingService.shippingConditions.shippingRate`, quando é `ShippingRateSettings`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `orderPercentage` | Frete como fração do valor do pedido | **Obrigatória**: esta ou `weightPercentage` |  |
| `weightPercentage` | Frete como fração do peso | **Obrigatória**: esta ou `orderPercentage` |  |

:::

Dentro de `hasShippingService.shippingConditions.transitTime.duration`: as mesmas regras de `hasShippingService.handlingTime.duration`.

::: details Dentro de `hasMemberProgram`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `name` | Nome | **Obrigatória** |  |
| `description` | Texto sobre o item | **Obrigatória** |  |
| `hasTiers` | Os níveis do programa | **Obrigatória** |  |
| `url` | Endereço da página | Recomendada | URL absoluta |
| `hasTiers.name` | Nome | **Obrigatória** |  |
| `hasTiers.hasTierBenefit` | O que o nível dá aos membros | **Obrigatória** | Um destes: `TierBenefitLoyaltyPoints`, `TierBenefitLoyaltyPrice` |
| `hasTiers.hasTierRequirement` | O que é preciso para entrar no nível | Recomendada |  |
| `hasTiers.url` | Endereço da página | Recomendada | URL absoluta |
| `hasTiers.membershipPointsEarned` | Pontos que o membro ganha | Recomendada quando `hasTierBenefit` é `TierBenefitLoyaltyPoints` |  |

:::
