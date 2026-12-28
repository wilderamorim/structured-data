Gerado das regras do perfil `shipping-policy`, que seguem [esta página do Google](https://developers.google.com/search/docs/appearance/structured-data/shipping-policy), conferida em 28/12/2026.

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `shippingConditions` | **Obrigatória** | Custo e prazo, por destino ou valor do pedido | `ShippingConditions` |
| `name` | Recomendada | Nome | Texto |
| `description` | Recomendada | Texto sobre o item | Texto ou `TextObject` |
| `fulfillmentType` | Recomendada | Entrega ou ponto de retirada | `FulfillmentTypeEnumeration` |
| `handlingTime` | Recomendada | Tempo para preparar o pacote | `QuantitativeValue` ou `ServicePeriod` |
| `validForMemberTier` | Recomendada | Nível de fidelidade a que se aplica | `MemberProgramTier` |

::: details Dentro de `handlingTime`

- Pelo menos uma destas é **obrigatória**: `duration.value` ou `duration.maxValue`.

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `businessDays` | Recomendada | Dias que contam no prazo | `DayOfWeek` ou `OpeningHoursSpecification` |
| `cutoffTime` | Recomendada | Pedidos depois desse horário contam para o dia seguinte | Horário |
| `duration` | Recomendada | Quanto tempo dura | `Duration` ou `QuantitativeValue` |
| `duration.unitCode` | **Obrigatória** | Unidade do valor | Um destes: `DAY`, `d` |
| `duration.value` | **Pelo menos uma**, veja acima | O valor | Número inteiro, zero ou mais |
| `duration.maxValue` | **Pelo menos uma**, veja acima<br>**Não permitida** quando `value` é informada | Valor máximo | Número inteiro, zero ou mais |
| `duration.minValue` | **Não permitida** quando `value` é informada | Valor mínimo | Número inteiro, zero ou mais |

:::

::: details Dentro de `shippingConditions`

- Pelo menos uma destas é **obrigatória**: `weight.minValue` ou `weight.maxValue`.
- Pelo menos uma destas é **obrigatória**: `numItems.minValue` ou `numItems.maxValue`.
- Pelo menos uma destas é **obrigatória**: `orderValue.minValue` ou `orderValue.maxValue`.
- Pelo menos uma destas é **obrigatória**: `seasonalOverride.validFrom` ou `seasonalOverride.validThrough`.

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `shippingRate` | **Não permitida** quando `doesNotShip` é `true` | Custo do frete | `MonetaryAmount` ou `ShippingRateSettings` |
| `transitTime` | **Não permitida** quando `doesNotShip` é `true` | Tempo de transporte | `QuantitativeValue` ou `ServicePeriod` |
| `shippingDestination.addressCountry` | **Obrigatória** | País | Código do país com duas letras, como `BR` |
| `shippingDestination.postalCode` | **Não permitida** quando `addressRegion` é informada | CEP | Texto |
| `shippingOrigin.addressCountry` | **Obrigatória** | País | Código do país com duas letras, como `BR` |
| `shippingOrigin.postalCode` | **Não permitida** quando `addressRegion` é informada | CEP | Texto |
| `weight.minValue` | **Pelo menos uma**, veja acima | Valor mínimo | Número |
| `weight.maxValue` | **Pelo menos uma**, veja acima | Valor máximo | Número |
| `weight.unitCode` | Opcional | Unidade do valor | Um destes: `LBR`, `KGM` |
| `numItems.minValue` | **Pelo menos uma**, veja acima | Valor mínimo | Número |
| `numItems.maxValue` | **Pelo menos uma**, veja acima | Valor máximo | Número |
| `orderValue.currency` | **Obrigatória** | Moeda | Texto |
| `orderValue.minValue` | **Pelo menos uma**, veja acima | Valor mínimo | Número |
| `orderValue.maxValue` | **Pelo menos uma**, veja acima | Valor máximo | Número |
| `transitTime.businessDays` | Recomendada | Dias que contam no prazo | `DayOfWeek` ou `OpeningHoursSpecification` |
| `transitTime.duration` | Recomendada | Quanto tempo dura | `Duration` ou `QuantitativeValue` |
| `seasonalOverride.validFrom` | **Pelo menos uma**, veja acima | Primeiro dia de validade | Data ISO 8601 com ano, mês e dia, como `2026-12-28` ou `2026-12-28T09:30:00-03:00` |
| `seasonalOverride.validThrough` | **Pelo menos uma**, veja acima | Último dia de validade | Data ISO 8601 com ano, mês e dia, como `2026-12-28` ou `2026-12-28T09:30:00-03:00` |

:::

::: details Dentro de `shippingConditions.shippingRate`, quando é `MonetaryAmount`

- Pelo menos uma destas é **obrigatória**: `value` ou `maxValue`.

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `currency` | **Obrigatória** | Moeda | Texto |
| `value` | **Pelo menos uma**, veja acima | O valor | Verdadeiro ou falso, número, `QualitativeValue`, `StructuredValue` ou texto |
| `maxValue` | **Pelo menos uma**, veja acima<br>**Não permitida** quando `value` é informada | Valor máximo | Número |

:::

::: details Dentro de `shippingConditions.shippingRate`, quando é `ShippingRateSettings`

- Pelo menos uma destas é **obrigatória**: `orderPercentage` ou `weightPercentage`.

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `orderPercentage` | **Pelo menos uma**, veja acima | Frete como fração do valor do pedido | Número de 0 a 1 |
| `weightPercentage` | **Pelo menos uma**, veja acima | Frete como fração do peso | Número de 0 a 1 |

:::

Dentro de `shippingConditions.transitTime.duration`: as mesmas regras de `handlingTime.duration`.
