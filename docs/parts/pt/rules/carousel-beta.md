Gerado das regras do perfil `carousel-beta`, que seguem [esta página do Google](https://developers.google.com/search/docs/appearance/structured-data/carousels-beta), conferida em 28/12/2026.

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `itemListElement` | Os itens, em ordem | **Obrigatória** | Pelo menos 3 itens |

::: details Dentro de `itemListElement`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `item` | A página ou coisa nesta posição | **Obrigatória** |  |
| `position` | Posição na lista, começando em 1 | **Obrigatória** | Número |

:::

::: details Dentro de `itemListElement.item`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `image` | Endereço da imagem, ou um nó de imagem | **Obrigatória** | URL absoluta |
| `name` | Nome | **Obrigatória** |  |
| `url` | Endereço da página | **Obrigatória** | URL absoluta |
| `aggregateRating.ratingValue` | A nota | Recomendada |  |
| `aggregateRating.ratingCount` | Quantas notas existem | Recomendada: esta ou `aggregateRating.reviewCount` |  |
| `aggregateRating.reviewCount` | Quantas avaliações escritas existem | Recomendada: esta ou `aggregateRating.ratingCount` |  |

:::

::: details Dentro de `itemListElement.item`, quando é `LocalBusiness`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `priceRange` | Faixa de preço, como $$ | Recomendada |  |

:::

::: details Dentro de `itemListElement.item`, quando é `Restaurant`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `priceRange` | Faixa de preço, como $$ | Recomendada |  |
| `servesCuisine` | Tipo de comida | Recomendada |  |

:::

::: details Dentro de `itemListElement.item`, quando é `Product`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `offers` | Preço e disponibilidade | Recomendada |  |

:::

::: details Dentro de `itemListElement.item.offers`, quando é `Offer`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `price` | Preço | Recomendada | Número |
| `priceCurrency` | Moeda do preço | Recomendada |  |

:::

::: details Dentro de `itemListElement.item.offers`, quando é `AggregateOffer`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `lowPrice` | Menor preço | Recomendada | Número |
| `highPrice` | Maior preço | Recomendada | Número |
| `priceCurrency` | Moeda do preço | Recomendada |  |

:::

::: details Dentro de `itemListElement.item`, quando é `Event`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `offers` | Preço e disponibilidade | Recomendada |  |

:::

::: details Dentro de `itemListElement.item.offers`, quando é `Offer`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `price` | Preço | Recomendada | Número |
| `priceCurrency` | Moeda do preço | Recomendada |  |

:::

::: details Dentro de `itemListElement.item.offers`, quando é `AggregateOffer`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `lowPrice` | Menor preço | Recomendada | Número |
| `highPrice` | Maior preço | Recomendada | Número |
| `priceCurrency` | Moeda do preço | Recomendada |  |

:::
