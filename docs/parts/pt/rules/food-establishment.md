Gerado das regras do perfil `food-establishment`, que seguem [esta página do Google](https://developers.google.com/search/docs/appearance/structured-data/local-business), conferida em 28/12/2026.

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `address` | Endereço postal | **Obrigatória** |  |
| `name` | Nome | **Obrigatória** |  |
| `geo` | Coordenadas | Recomendada |  |
| `openingHoursSpecification` | Horários de funcionamento | Recomendada |  |
| `priceRange` | Faixa de preço, como $$ | Recomendada | Menos de 100 caracteres |
| `telephone` | Telefone, com país e DDD | Recomendada |  |
| `url` | Endereço da página | Recomendada | URL absoluta |
| `menu` | Endereço do cardápio | Recomendada | URL absoluta |
| `servesCuisine` | Tipo de comida | Recomendada |  |

::: details Dentro de `openingHoursSpecification`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `opens` | Horário de abertura | Recomendada | Horário, como `08:00` |
| `closes` | Horário de fechamento | Recomendada | Horário, como `08:00` |
| `validFrom` | Primeiro dia de validade | Opcional | Data ISO 8601 completa |
| `validThrough` | Último dia de validade | Opcional | Data ISO 8601 completa |
| `dayOfWeek` | Dias da semana | Recomendada quando `validFrom` não é informada | Um destes: `Monday`, `Tuesday`, `Wednesday`, `Thursday`, `Friday`, `Saturday`, `Sunday`, `PublicHolidays` |

:::

::: details Dentro de `geo`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `latitude` | Latitude | Recomendada | Número |
| `longitude` | Longitude | Recomendada | Número |

:::

::: details Dentro de `department`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `name` | Nome | **Obrigatória** |  |
| `menu` | Endereço do cardápio | Opcional | URL absoluta |
| `priceRange` | Faixa de preço, como $$ | Opcional | Menos de 100 caracteres |

:::

Dentro de `department.openingHoursSpecification`: as mesmas regras de `openingHoursSpecification`.

Dentro de `department.geo`: as mesmas regras de `geo`.

::: details Dentro de `aggregateRating`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `ratingValue` | A nota | **Obrigatória** |  |
| `bestRating` | Nota máxima da escala, 5 quando não informada | Recomendada |  |
| `worstRating` | Nota mínima da escala, 1 quando não informada | Recomendada |  |
| `ratingCount` | Quantas notas existem | **Obrigatória**: esta ou `reviewCount` |  |
| `reviewCount` | Quantas avaliações escritas existem | **Obrigatória**: esta ou `ratingCount` |  |

:::

::: details Dentro de `review`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `author` | Quem escreveu | **Obrigatória** |  |
| `reviewRating` | A nota dada | **Obrigatória** |  |
| `datePublished` | Quando foi publicado | Recomendada | Data ISO 8601 completa |
| `author.name` | Nome | **Obrigatória** | Menos de 100 caracteres |
| `reviewRating.ratingValue` | A nota | **Obrigatória** |  |
| `reviewRating.bestRating` | Nota máxima da escala, 5 quando não informada | Recomendada |  |
| `reviewRating.worstRating` | Nota mínima da escala, 1 quando não informada | Recomendada |  |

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
