Gerado das regras do perfil `organization`, que seguem [esta página do Google](https://developers.google.com/search/docs/appearance/structured-data/organization), conferida em 28/12/2026.

- Pelo menos uma destas é recomendada: `iso6523Code`, `duns` ou `leiCode`.

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `address` | Recomendada | Endereço postal | `PostalAddress` ou texto |
| `alternateName` | Recomendada | Outro nome pelo qual é conhecido | Texto |
| `contactPoint` | Recomendada | Um canal de contato da empresa | `ContactPoint` |
| `description` | Recomendada | Texto sobre o item | Texto ou `TextObject` |
| `email` | Recomendada | E-mail | Texto |
| `foundingDate` | Recomendada | Quando a empresa foi fundada | Data ISO 8601, como `2026-12-28` |
| `globalLocationNumber` | Recomendada | Número de localização da GS1 (GLN) | Texto |
| `hasMemberProgram` | Recomendada | Programa de fidelidade | `MemberProgram` |
| `hasMerchantReturnPolicy` | Recomendada | Política de devolução | `MerchantReturnPolicy` |
| `hasShippingService` | Recomendada | Política de frete | `ShippingService` |
| `legalName` | Recomendada | Razão social | Texto |
| `logo` | Recomendada | Logotipo | URL absoluta |
| `naics` | Recomendada | Código NAICS da atividade | Texto |
| `name` | Recomendada | Nome | Texto |
| `numberOfEmployees` | Recomendada | Quantas pessoas trabalham lá | `QuantitativeValue` |
| `sameAs` | Recomendada | Outras páginas sobre a mesma coisa, como perfis | URL absoluta |
| `taxID` | Recomendada | Identificador fiscal, como o CNPJ | Texto |
| `telephone` | Recomendada | Telefone, com país e DDD | Texto |
| `url` | Recomendada | Endereço da página | URL absoluta |
| `vatID` | Recomendada | Número de VAT | Texto |
| `iso6523Code` | Pelo menos uma recomendada, veja acima | Identificador da empresa no formato ISO 6523 | Texto |
| `duns` | Pelo menos uma recomendada, veja acima | Número D-U-N-S | Texto |
| `leiCode` | Pelo menos uma recomendada, veja acima | Código LEI | Texto |

::: details Dentro de `address`

Texto simples também é aceito. Quando é um nó:

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `addressCountry` | Recomendada | País | `Country` ou texto |
| `addressLocality` | Recomendada | Cidade | Texto |
| `addressRegion` | Recomendada | Estado ou região | `AdministrativeArea` ou texto |
| `postalCode` | Recomendada | CEP | Texto |
| `streetAddress` | Recomendada | Rua e número | Texto |

:::

::: details Dentro de `contactPoint`

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `email` | Recomendada | E-mail | Texto |
| `telephone` | Recomendada | Telefone, com país e DDD | Texto |

:::

::: details Dentro de `hasMerchantReturnPolicy`

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `merchantReturnLink` | Opcional | Página com a política de devolução | URL absoluta |
| `applicableCountry` | **Obrigatória** quando `merchantReturnLink` não é informada | Países em que a política vale | Código do país com duas letras, como `BR` |
| `returnPolicyCountry` | Recomendada quando `returnPolicyCategory` é `MerchantReturnFiniteReturnWindow` ou `merchantreturnfinitereturnwindow` ou `MerchantReturnUnlimitedWindow` ou `merchantreturnunlimitedwindow` | País para onde o produto volta | Código do país com duas letras, como `BR` |
| `returnPolicyCategory` | **Obrigatória** quando `merchantReturnLink` não é informada | Se aceita devolução e por quanto tempo | Um destes: `MerchantReturnFiniteReturnWindow`, `MerchantReturnNotPermitted`, `MerchantReturnUnlimitedWindow` |
| `itemCondition` | Recomendada quando `returnPolicyCategory` é `MerchantReturnFiniteReturnWindow` ou `merchantreturnfinitereturnwindow` ou `MerchantReturnUnlimitedWindow` ou `merchantreturnunlimitedwindow` | Novo, usado ou recondicionado | Um destes: `DamagedCondition`, `NewCondition`, `RefurbishedCondition`, `UsedCondition` |
| `returnMethod` | Recomendada quando `returnPolicyCategory` é `MerchantReturnFiniteReturnWindow` ou `merchantreturnfinitereturnwindow` ou `MerchantReturnUnlimitedWindow` ou `merchantreturnunlimitedwindow` | Pelo correio, na loja ou em quiosque | Um destes: `ReturnAtKiosk`, `ReturnByMail`, `ReturnInStore` |
| `returnFees` | Recomendada quando `returnPolicyCategory` é `MerchantReturnFiniteReturnWindow` ou `merchantreturnfinitereturnwindow` ou `MerchantReturnUnlimitedWindow` ou `merchantreturnunlimitedwindow` | Quem paga a devolução | Um destes: `FreeReturn`, `ReturnFeesCustomerResponsibility`, `ReturnShippingFees` |
| `refundType` | Recomendada quando `returnPolicyCategory` é `MerchantReturnFiniteReturnWindow` ou `merchantreturnfinitereturnwindow` ou `MerchantReturnUnlimitedWindow` ou `merchantreturnunlimitedwindow` | Reembolso, crédito ou troca | Um destes: `ExchangeRefund`, `FullRefund`, `StoreCreditRefund` |
| `returnLabelSource` | Recomendada quando `returnPolicyCategory` é `MerchantReturnFiniteReturnWindow` ou `merchantreturnfinitereturnwindow` ou `MerchantReturnUnlimitedWindow` ou `merchantreturnunlimitedwindow` | De onde vem a etiqueta de devolução | Um destes: `ReturnLabelCustomerResponsibility`, `ReturnLabelDownloadAndPrint`, `ReturnLabelInBox` |
| `customerRemorseReturnFees` | Recomendada quando `returnPolicyCategory` é `MerchantReturnFiniteReturnWindow` ou `merchantreturnfinitereturnwindow` ou `MerchantReturnUnlimitedWindow` ou `merchantreturnunlimitedwindow` | Quem paga quando o cliente se arrepende | Um destes: `FreeReturn`, `ReturnFeesCustomerResponsibility`, `ReturnShippingFees` |
| `customerRemorseReturnLabelSource` | Recomendada quando `returnPolicyCategory` é `MerchantReturnFiniteReturnWindow` ou `merchantreturnfinitereturnwindow` ou `MerchantReturnUnlimitedWindow` ou `merchantreturnunlimitedwindow` | De onde vem a etiqueta nesse caso | Um destes: `ReturnLabelCustomerResponsibility`, `ReturnLabelDownloadAndPrint`, `ReturnLabelInBox` |
| `itemDefectReturnFees` | Recomendada quando `returnPolicyCategory` é `MerchantReturnFiniteReturnWindow` ou `merchantreturnfinitereturnwindow` ou `MerchantReturnUnlimitedWindow` ou `merchantreturnunlimitedwindow` | Quem paga quando o produto tem defeito | Um destes: `FreeReturn`, `ReturnFeesCustomerResponsibility`, `ReturnShippingFees` |
| `itemDefectReturnLabelSource` | Recomendada quando `returnPolicyCategory` é `MerchantReturnFiniteReturnWindow` ou `merchantreturnfinitereturnwindow` ou `MerchantReturnUnlimitedWindow` ou `merchantreturnunlimitedwindow` | De onde vem a etiqueta nesse caso | Um destes: `ReturnLabelCustomerResponsibility`, `ReturnLabelDownloadAndPrint`, `ReturnLabelInBox` |
| `returnPolicySeasonalOverride.returnPolicyCategory` | **Obrigatória** | Se aceita devolução e por quanto tempo | Um destes: `MerchantReturnFiniteReturnWindow`, `MerchantReturnNotPermitted`, `MerchantReturnUnlimitedWindow` |
| `merchantReturnDays` | **Obrigatória** quando `returnPolicyCategory` é `MerchantReturnFiniteReturnWindow` ou `merchantreturnfinitereturnwindow` | Dias para devolver o produto | Data, data com hora ou número inteiro |
| `restockingFee` | Recomendada quando `returnPolicyCategory` é `MerchantReturnFiniteReturnWindow` ou `merchantreturnfinitereturnwindow` ou `MerchantReturnUnlimitedWindow` ou `merchantreturnunlimitedwindow` | Taxa descontada do reembolso | `MonetaryAmount` ou número |
| `returnShippingFeesAmount` | **Obrigatória** quando `returnFees` é `ReturnShippingFees` ou `returnshippingfees`<br>**Não permitida** quando `returnFees` não é informada<br>**Não permitida** quando `returnFees` é `FreeReturn` ou `freereturn` ou `ReturnFeesCustomerResponsibility` ou `returnfeescustomerresponsibility` | Frete que o cliente paga | `MonetaryAmount` |
| `customerRemorseReturnShippingFeesAmount` | **Obrigatória** quando `customerRemorseReturnFees` é `ReturnShippingFees` ou `returnshippingfees`<br>**Não permitida** quando `customerRemorseReturnFees` não é informada<br>**Não permitida** quando `customerRemorseReturnFees` é `FreeReturn` ou `freereturn` ou `ReturnFeesCustomerResponsibility` ou `returnfeescustomerresponsibility` | Frete cobrado nesse caso | `MonetaryAmount` |
| `itemDefectReturnShippingFeesAmount` | **Obrigatória** quando `itemDefectReturnFees` é `ReturnShippingFees` ou `returnshippingfees`<br>**Não permitida** quando `itemDefectReturnFees` não é informada<br>**Não permitida** quando `itemDefectReturnFees` é `FreeReturn` ou `freereturn` ou `ReturnFeesCustomerResponsibility` ou `returnfeescustomerresponsibility` | Frete cobrado nesse caso | `MonetaryAmount` |
| `returnPolicySeasonalOverride.startDate` | Recomendada | Quando começa | Data ISO 8601 com ano, mês e dia, como `2026-12-28` ou `2026-12-28T09:30:00-03:00` |
| `returnPolicySeasonalOverride.endDate` | Recomendada | Quando termina | Data ISO 8601 com ano, mês e dia, como `2026-12-28` ou `2026-12-28T09:30:00-03:00` |
| `returnPolicySeasonalOverride.merchantReturnDays` | **Obrigatória** quando `returnPolicyCategory` é `MerchantReturnFiniteReturnWindow` ou `merchantreturnfinitereturnwindow` | Dias para devolver o produto | Data, data com hora ou número inteiro |

:::

::: details Dentro de `hasShippingService`

- Pelo menos uma destas é **obrigatória**: `handlingTime.duration.value` ou `handlingTime.duration.maxValue`.
- Pelo menos uma destas é **obrigatória**: `shippingConditions.weight.minValue` ou `shippingConditions.weight.maxValue`.
- Pelo menos uma destas é **obrigatória**: `shippingConditions.numItems.minValue` ou `shippingConditions.numItems.maxValue`.
- Pelo menos uma destas é **obrigatória**: `shippingConditions.orderValue.minValue` ou `shippingConditions.orderValue.maxValue`.
- Pelo menos uma destas é **obrigatória**: `shippingConditions.seasonalOverride.validFrom` ou `shippingConditions.seasonalOverride.validThrough`.

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `shippingConditions` | **Obrigatória** | Custo e prazo, por destino ou valor do pedido | `ShippingConditions` |
| `name` | Recomendada | Nome | Texto |
| `description` | Recomendada | Texto sobre o item | Texto ou `TextObject` |
| `fulfillmentType` | Recomendada | Entrega ou ponto de retirada | `FulfillmentTypeEnumeration` |
| `handlingTime` | Recomendada | Tempo para preparar o pacote | `QuantitativeValue` ou `ServicePeriod` |
| `validForMemberTier` | Recomendada | Nível de fidelidade a que se aplica | `MemberProgramTier` |
| `handlingTime.businessDays` | Recomendada | Dias que contam no prazo | `DayOfWeek` ou `OpeningHoursSpecification` |
| `handlingTime.cutoffTime` | Recomendada | Pedidos depois desse horário contam para o dia seguinte | Horário |
| `handlingTime.duration` | Recomendada | Quanto tempo dura | `Duration` ou `QuantitativeValue` |
| `handlingTime.duration.unitCode` | **Obrigatória** | Unidade do valor | Um destes: `DAY`, `d` |
| `handlingTime.duration.value` | **Pelo menos uma**, veja acima | O valor | Número inteiro, zero ou mais |
| `handlingTime.duration.maxValue` | **Pelo menos uma**, veja acima<br>**Não permitida** quando `value` é informada | Valor máximo | Número inteiro, zero ou mais |
| `handlingTime.duration.minValue` | **Não permitida** quando `value` é informada | Valor mínimo | Número inteiro, zero ou mais |
| `shippingConditions.shippingRate` | **Não permitida** quando `doesNotShip` é `true` | Custo do frete | `MonetaryAmount` ou `ShippingRateSettings` |
| `shippingConditions.transitTime` | **Não permitida** quando `doesNotShip` é `true` | Tempo de transporte | `QuantitativeValue` ou `ServicePeriod` |
| `shippingConditions.shippingDestination.addressCountry` | **Obrigatória** | País | Código do país com duas letras, como `BR` |
| `shippingConditions.shippingDestination.postalCode` | **Não permitida** quando `addressRegion` é informada | CEP | Texto |
| `shippingConditions.shippingOrigin.addressCountry` | **Obrigatória** | País | Código do país com duas letras, como `BR` |
| `shippingConditions.shippingOrigin.postalCode` | **Não permitida** quando `addressRegion` é informada | CEP | Texto |
| `shippingConditions.weight.minValue` | **Pelo menos uma**, veja acima | Valor mínimo | Número |
| `shippingConditions.weight.maxValue` | **Pelo menos uma**, veja acima | Valor máximo | Número |
| `shippingConditions.weight.unitCode` | Opcional | Unidade do valor | Um destes: `LBR`, `KGM` |
| `shippingConditions.numItems.minValue` | **Pelo menos uma**, veja acima | Valor mínimo | Número |
| `shippingConditions.numItems.maxValue` | **Pelo menos uma**, veja acima | Valor máximo | Número |
| `shippingConditions.orderValue.currency` | **Obrigatória** | Moeda | Texto |
| `shippingConditions.orderValue.minValue` | **Pelo menos uma**, veja acima | Valor mínimo | Número |
| `shippingConditions.orderValue.maxValue` | **Pelo menos uma**, veja acima | Valor máximo | Número |
| `shippingConditions.transitTime.businessDays` | Recomendada | Dias que contam no prazo | `DayOfWeek` ou `OpeningHoursSpecification` |
| `shippingConditions.transitTime.duration` | Recomendada | Quanto tempo dura | `Duration` ou `QuantitativeValue` |
| `shippingConditions.seasonalOverride.validFrom` | **Pelo menos uma**, veja acima | Primeiro dia de validade | Data ISO 8601 com ano, mês e dia, como `2026-12-28` ou `2026-12-28T09:30:00-03:00` |
| `shippingConditions.seasonalOverride.validThrough` | **Pelo menos uma**, veja acima | Último dia de validade | Data ISO 8601 com ano, mês e dia, como `2026-12-28` ou `2026-12-28T09:30:00-03:00` |

:::

::: details Dentro de `hasShippingService.shippingConditions.shippingRate`, quando é `MonetaryAmount`

- Pelo menos uma destas é **obrigatória**: `value` ou `maxValue`.

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `currency` | **Obrigatória** | Moeda | Texto |
| `value` | **Pelo menos uma**, veja acima | O valor | Verdadeiro ou falso, número, `QualitativeValue`, `StructuredValue` ou texto |
| `maxValue` | **Pelo menos uma**, veja acima<br>**Não permitida** quando `value` é informada | Valor máximo | Número |

:::

::: details Dentro de `hasShippingService.shippingConditions.shippingRate`, quando é `ShippingRateSettings`

- Pelo menos uma destas é **obrigatória**: `orderPercentage` ou `weightPercentage`.

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `orderPercentage` | **Pelo menos uma**, veja acima | Frete como fração do valor do pedido | Número de 0 a 1 |
| `weightPercentage` | **Pelo menos uma**, veja acima | Frete como fração do peso | Número de 0 a 1 |

:::

Dentro de `hasShippingService.shippingConditions.transitTime.duration`: as mesmas regras de `hasShippingService.handlingTime.duration`.

::: details Dentro de `hasMemberProgram`

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `name` | **Obrigatória** | Nome | Texto |
| `description` | **Obrigatória** | Texto sobre o item | Texto ou `TextObject` |
| `hasTiers` | **Obrigatória** | Os níveis do programa | `MemberProgramTier` |
| `url` | Recomendada | Endereço da página | URL absoluta |
| `hasTiers.name` | **Obrigatória** | Nome | Texto |
| `hasTiers.hasTierBenefit` | **Obrigatória** | O que o nível dá aos membros | Um destes: `TierBenefitLoyaltyPoints`, `TierBenefitLoyaltyPrice` |
| `hasTiers.hasTierRequirement` | Recomendada | O que é preciso para entrar no nível | `CreditCard`, `MonetaryAmount`, texto ou `UnitPriceSpecification` |
| `hasTiers.url` | Recomendada | Endereço da página | URL absoluta |
| `hasTiers.membershipPointsEarned` | Recomendada quando `hasTierBenefit` é `TierBenefitLoyaltyPoints` ou `tierbenefitloyaltypoints` | Pontos que o membro ganha | Número ou `QuantitativeValue` |

:::
