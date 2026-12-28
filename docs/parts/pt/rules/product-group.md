Gerado das regras do perfil `product-group`, que seguem [esta página do Google](https://developers.google.com/search/docs/appearance/structured-data/product-variants), conferida em 28/12/2026.

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `name` | Nome | **Obrigatória** |  |
| `aggregateRating` | Média das avaliações da página | Recomendada |  |
| `brand` | Marca | Recomendada |  |
| `description` | Texto sobre o item | Recomendada |  |
| `hasAdultConsideration` | Marca um produto adulto | Recomendada |  |
| `hasVariant` | As variantes do produto | Recomendada |  |
| `review` | Avaliações exibidas na página | Recomendada |  |
| `variesBy` | O que muda entre as variantes | Recomendada | Um destes: `color`, `size`, `suggestedAge`, `suggestedGender`, `material`, `pattern` |
| `productGroupID` | Seu código para o grupo inteiro | Recomendada: esta ou `hasVariant.inProductGroupWithID` |  |
| `hasVariant.inProductGroupWithID` | Id do grupo de variantes | Recomendada: esta ou `productGroupID` |  |

::: details Dentro de `brand`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `name` | Nome | Recomendada |  |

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

::: details Dentro de `hasVariant`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `name` | Nome | **Obrigatória**: esta ou `url` |  |
| `url` | Endereço da página | **Obrigatória**: esta ou `name` | URL absoluta |
| `offers` | Preço e disponibilidade | Recomendada quando `name` é informada |  |
| `sku` | Código do produto na sua loja | Recomendada: esta ou `gtin`, `gtin8`, `gtin12`, `gtin13`, `gtin14` quando `name` é informada |  |
| `gtin` | Número do código de barras, de qualquer tamanho | Recomendada: esta ou `sku`, `gtin8`, `gtin12`, `gtin13`, `gtin14` quando `name` é informada |  |
| `gtin8` | Código de barras de 8 dígitos | Recomendada: esta ou `sku`, `gtin`, `gtin12`, `gtin13`, `gtin14` quando `name` é informada |  |
| `gtin12` | Código de barras de 12 dígitos (UPC) | Recomendada: esta ou `sku`, `gtin`, `gtin8`, `gtin13`, `gtin14` quando `name` é informada |  |
| `gtin13` | Código de barras de 13 dígitos (EAN) | Recomendada: esta ou `sku`, `gtin`, `gtin8`, `gtin12`, `gtin14` quando `name` é informada |  |
| `gtin14` | Código de barras de 14 dígitos | Recomendada: esta ou `sku`, `gtin`, `gtin8`, `gtin12`, `gtin13` quando `name` é informada |  |

:::

::: details Dentro de `hasVariant.offers`, quando é `Offer`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `availability` | Se pode ser comprado agora | Recomendada | Um destes: `BackOrder`, `Discontinued`, `InStock`, `InStoreOnly`, `LimitedAvailability`, `OnlineOnly`, `OutOfStock`, `PreOrder`, `PreSale`, `SoldOut` |
| `priceValidUntil` | Último dia do preço | Recomendada | Data ISO 8601 completa |
| `priceCurrency` | Moeda do preço | Recomendada: esta ou `priceSpecification.priceCurrency` |  |
| `priceSpecification.priceCurrency` | Moeda do preço | Recomendada: esta ou `priceCurrency` |  |
| `price` | Preço | **Obrigatória** quando nenhuma `priceSpecification` traz o preço sem `priceType` ou nível de fidelidade | Número |
| `priceSpecification.price` | Preço | Opcional | Número |

:::

::: details Dentro de `hasVariant.offers`, quando é `AggregateOffer`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `lowPrice` | Menor preço | **Obrigatória** | Número |
| `priceCurrency` | Moeda do preço | **Obrigatória** |  |
| `highPrice` | Maior preço | Recomendada | Número |
| `offerCount` | Quantas ofertas existem | Recomendada |  |

:::

Dentro de `hasVariant.review`: as mesmas regras de `review`.

Dentro de `hasVariant.aggregateRating`: as mesmas regras de `aggregateRating`.
