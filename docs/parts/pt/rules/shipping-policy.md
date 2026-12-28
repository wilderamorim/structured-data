Gerado das regras do perfil `shipping-policy`, que seguem [esta página do Google](https://developers.google.com/search/docs/appearance/structured-data/shipping-policy), conferida em 28/12/2026.

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `shippingConditions` | Custo e prazo, por destino ou valor do pedido | **Obrigatória** |  |
| `name` | Nome | Recomendada |  |
| `description` | Texto sobre o item | Recomendada |  |
| `fulfillmentType` | Entrega ou ponto de retirada | Recomendada |  |
| `handlingTime` | Tempo para preparar o pacote | Recomendada |  |
| `validForMemberTier` | Nível de fidelidade a que se aplica | Recomendada |  |

::: details Dentro de `handlingTime`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `businessDays` | Dias que contam no prazo | Recomendada |  |
| `cutoffTime` | Pedidos depois desse horário contam para o dia seguinte | Recomendada |  |
| `duration` | Quanto tempo dura | Recomendada |  |
| `duration.unitCode` | Unidade do valor | **Obrigatória** | Um destes: `DAY`, `d` |
| `duration.value` | O valor | **Obrigatória**: esta ou `maxValue` |  |
| `duration.maxValue` | Valor máximo | **Obrigatória**: esta ou `value`<br>**Não permitida** quando `value` é informada |  |
| `duration.minValue` | Valor mínimo | **Não permitida** quando `value` é informada |  |

:::

::: details Dentro de `shippingConditions`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `shippingRate` | Custo do frete | **Não permitida** quando `doesNotShip` é `true` |  |
| `transitTime` | Tempo de transporte | **Não permitida** quando `doesNotShip` é `true` |  |
| `shippingDestination.addressCountry` | País | **Obrigatória** | Código do país com duas letras, como `BR` |
| `shippingDestination.postalCode` | CEP | **Não permitida** quando `addressRegion` é informada |  |
| `shippingOrigin.addressCountry` | País | **Obrigatória** | Código do país com duas letras, como `BR` |
| `shippingOrigin.postalCode` | CEP | **Não permitida** quando `addressRegion` é informada |  |
| `weight.minValue` | Valor mínimo | **Obrigatória**: esta ou `maxValue` |  |
| `weight.maxValue` | Valor máximo | **Obrigatória**: esta ou `minValue` |  |
| `weight.unitCode` | Unidade do valor | Opcional | Um destes: `LBR`, `KGM` |
| `numItems.minValue` | Valor mínimo | **Obrigatória**: esta ou `maxValue` |  |
| `numItems.maxValue` | Valor máximo | **Obrigatória**: esta ou `minValue` |  |
| `orderValue.currency` | Moeda | **Obrigatória** |  |
| `orderValue.minValue` | Valor mínimo | **Obrigatória**: esta ou `maxValue` |  |
| `orderValue.maxValue` | Valor máximo | **Obrigatória**: esta ou `minValue` |  |
| `transitTime.businessDays` | Dias que contam no prazo | Recomendada |  |
| `transitTime.duration` | Quanto tempo dura | Recomendada |  |
| `seasonalOverride.validFrom` | Primeiro dia de validade | **Obrigatória**: esta ou `validThrough` | Data ISO 8601 completa |
| `seasonalOverride.validThrough` | Último dia de validade | **Obrigatória**: esta ou `validFrom` | Data ISO 8601 completa |

:::

::: details Dentro de `shippingConditions.shippingRate`, quando é `MonetaryAmount`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `currency` | Moeda | **Obrigatória** |  |
| `value` | O valor | **Obrigatória**: esta ou `maxValue` |  |
| `maxValue` | Valor máximo | **Obrigatória**: esta ou `value`<br>**Não permitida** quando `value` é informada |  |

:::

::: details Dentro de `shippingConditions.shippingRate`, quando é `ShippingRateSettings`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `orderPercentage` | Frete como fração do valor do pedido | **Obrigatória**: esta ou `weightPercentage` |  |
| `weightPercentage` | Frete como fração do peso | **Obrigatória**: esta ou `orderPercentage` |  |

:::

Dentro de `shippingConditions.transitTime.duration`: as mesmas regras de `handlingTime.duration`.
