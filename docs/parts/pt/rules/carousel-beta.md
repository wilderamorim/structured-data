Gerado das regras do perfil `carousel-beta`, que seguem [esta página do Google](https://developers.google.com/search/docs/appearance/structured-data/carousels-beta), conferida em 28/12/2026.

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `itemListElement` | **Obrigatória** | Os itens, em ordem | Pelo menos 3 itens |
| `itemListElement.item.url` | Opcional | Endereço da página | URL absoluta<br>Sem valores repetidos |

::: details Dentro de `itemListElement`

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `item` | **Obrigatória** | A página ou coisa nesta posição | `Thing` |
| `position` | **Obrigatória** | Posição na lista, começando em 1 | Número inteiro, zero ou mais<br>Maior que 0 |
| `item.@type` | Opcional | O tipo do schema.org | Um destes: `LocalBusiness`, `Product`, `Event` |

:::

::: details Dentro de `itemListElement.item`

- Pelo menos uma destas é recomendada: `aggregateRating.ratingCount` ou `aggregateRating.reviewCount`.

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `image` | **Obrigatória** | Endereço da imagem, ou um nó de imagem | URL absoluta |
| `name` | **Obrigatória** | Nome | Texto |
| `url` | **Obrigatória** | Endereço da página | URL absoluta |
| `aggregateRating.ratingValue` | Recomendada | A nota | Número ou texto |
| `aggregateRating.ratingCount` | Pelo menos uma recomendada, veja acima | Quantas notas existem | Número inteiro |
| `aggregateRating.reviewCount` | Pelo menos uma recomendada, veja acima | Quantas avaliações escritas existem | Número inteiro |

:::

::: details Dentro de `itemListElement.item`, quando é `LocalBusiness`

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `priceRange` | Recomendada | Faixa de preço, como $$ | Texto |

:::

::: details Dentro de `itemListElement.item`, quando é `Restaurant`

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `priceRange` | Recomendada | Faixa de preço, como $$ | Texto |
| `servesCuisine` | Recomendada | Tipo de comida | Texto |

:::

::: details Dentro de `itemListElement.item`, quando é `Product`

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `offers` | Recomendada | Preço e disponibilidade | `Demand` ou `Offer` |

:::

::: details Dentro de `itemListElement.item.offers`, quando é `Offer`

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `price` | Recomendada | Preço | Número |
| `priceCurrency` | Recomendada | Moeda do preço | Texto |

:::

::: details Dentro de `itemListElement.item.offers`, quando é `AggregateOffer`

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `lowPrice` | Recomendada | Menor preço | Número |
| `highPrice` | Recomendada | Maior preço | Número |
| `priceCurrency` | Recomendada | Moeda do preço | Texto |

:::

::: details Dentro de `itemListElement.item`, quando é `Event`

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `offers` | Recomendada | Preço e disponibilidade | `Demand` ou `Offer` |

:::

::: details Dentro de `itemListElement.item.offers`, quando é `Offer`

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `price` | Recomendada | Preço | Número |
| `priceCurrency` | Recomendada | Moeda do preço | Texto |

:::

::: details Dentro de `itemListElement.item.offers`, quando é `AggregateOffer`

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `lowPrice` | Recomendada | Menor preço | Número |
| `highPrice` | Recomendada | Maior preço | Número |
| `priceCurrency` | Recomendada | Moeda do preço | Texto |

:::
