Gerado das regras do perfil `product-snippet`, que seguem [esta página do Google](https://developers.google.com/search/docs/appearance/structured-data/product-snippet), conferida em 28/12/2026.

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `name` | Nome | **Obrigatória** |  |
| `aggregateRating` | Média das avaliações da página | Recomendada<br>**Obrigatória**: esta ou `review`, `offers` |  |
| `offers` | Preço e disponibilidade | Recomendada<br>**Obrigatória**: esta ou `review`, `aggregateRating` |  |
| `review` | Avaliações exibidas na página | Recomendada<br>**Obrigatória**: esta ou `aggregateRating`, `offers` |  |

::: details Dentro de `offers`, quando é `Offer`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `availability` | Se pode ser comprado agora | Recomendada | Um destes: `BackOrder`, `Discontinued`, `InStock`, `InStoreOnly`, `LimitedAvailability`, `OnlineOnly`, `OutOfStock`, `PreOrder`, `PreSale`, `SoldOut` |
| `priceValidUntil` | Último dia do preço | Recomendada | Data ISO 8601 completa |
| `priceCurrency` | Moeda do preço | Recomendada: esta ou `priceSpecification.priceCurrency` |  |
| `priceSpecification.priceCurrency` | Moeda do preço | Recomendada: esta ou `priceCurrency` |  |
| `price` | Preço | **Obrigatória** quando nenhuma `priceSpecification` traz o preço sem `priceType` ou nível de fidelidade | Número |
| `priceSpecification.price` | Preço | Opcional | Número |

:::

::: details Dentro de `offers`, quando é `AggregateOffer`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `lowPrice` | Menor preço | **Obrigatória** | Número |
| `priceCurrency` | Moeda do preço | **Obrigatória** |  |
| `highPrice` | Maior preço | Recomendada | Número |
| `offerCount` | Quantas ofertas existem | Recomendada |  |

:::

::: details Dentro de `review`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `author` | Quem escreveu | **Obrigatória** |  |
| `datePublished` | Quando foi publicado | Recomendada | Data ISO 8601 completa |
| `reviewRating` | A nota dada | **Obrigatória**: esta ou `positiveNotes`, `negativeNotes` |  |
| `positiveNotes` | Pontos a favor, numa avaliação editorial | **Obrigatória**: esta ou `reviewRating`, `negativeNotes` |  |
| `negativeNotes` | Pontos contra, numa avaliação editorial | **Obrigatória**: esta ou `reviewRating`, `positiveNotes` |  |
| `author.name` | Nome | **Obrigatória** | Menos de 100 caracteres |
| `negativeNotes.itemListElement` | Os itens, em ordem | **Obrigatória** | Pelo menos 2 itens quando `positiveNotes` não é informada |
| `positiveNotes.itemListElement` | Os itens, em ordem | **Obrigatória** | Pelo menos 2 itens quando `negativeNotes` não é informada |
| `reviewRating.ratingValue` | A nota | **Obrigatória** |  |
| `reviewRating.bestRating` | Nota máxima da escala, 5 quando não informada | Recomendada |  |
| `reviewRating.worstRating` | Nota mínima da escala, 1 quando não informada | Recomendada |  |
| `positiveNotes.itemListElement.name` | Texto do item | **Obrigatória** |  |
| `positiveNotes.itemListElement.position` | Posição na lista, começando em 1 | Recomendada |  |
| `negativeNotes.itemListElement.name` | Texto do item | **Obrigatória** |  |
| `negativeNotes.itemListElement.position` | Posição na lista, começando em 1 | Recomendada |  |

:::

::: details Dentro de `aggregateRating`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `ratingValue` | A nota | **Obrigatória** |  |
| `bestRating` | Nota máxima da escala, 5 quando não informada | Recomendada |  |
| `worstRating` | Nota mínima da escala, 1 quando não informada | Recomendada |  |
| `ratingCount` | Quantas notas existem | **Obrigatória**: esta ou `reviewCount` |  |
| `reviewCount` | Quantas avaliações escritas existem | **Obrigatória**: esta ou `ratingCount` |  |

:::
