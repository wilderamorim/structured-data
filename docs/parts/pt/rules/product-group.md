Gerado das regras do perfil `product-group`, que seguem [esta página do Google](https://developers.google.com/search/docs/appearance/structured-data/product-variants), conferida em 28/12/2026.

- Pelo menos uma destas é recomendada: `productGroupID` ou `hasVariant.inProductGroupWithID`.

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `name` | **Obrigatória** | Nome | Texto |
| `aggregateRating` | Recomendada | Média das avaliações da página | `AggregateRating` |
| `brand` | Recomendada | Marca | `Brand` ou `Organization` |
| `description` | Recomendada | Texto sobre o item | Texto ou `TextObject` |
| `hasAdultConsideration` | Recomendada | Marca um produto adulto | `AdultOrientedEnumeration` |
| `hasVariant` | Recomendada | As variantes do produto | `Product` |
| `review` | Recomendada | Avaliações exibidas na página | `Review` |
| `variesBy` | Recomendada | O que muda entre as variantes | Um destes: `color`, `size`, `suggestedAge`, `suggestedGender`, `material`, `pattern` |
| `productGroupID` | Pelo menos uma recomendada, veja acima | Seu código para o grupo inteiro | Texto |
| `hasVariant.inProductGroupWithID` | Pelo menos uma recomendada, veja acima | Id do grupo de variantes | Texto |

::: details Dentro de `brand`

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `name` | Recomendada | Nome | Texto |

:::

::: details Dentro de `aggregateRating`

- Pelo menos uma destas é **obrigatória**: `ratingCount` ou `reviewCount`.

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `ratingValue` | **Obrigatória** | A nota | Número ou texto |
| `bestRating` | Recomendada | Nota máxima da escala, 5 quando não informada | Número ou texto |
| `worstRating` | Recomendada | Nota mínima da escala, 1 quando não informada | Número ou texto |
| `ratingCount` | **Pelo menos uma**, veja acima | Quantas notas existem | Número inteiro |
| `reviewCount` | **Pelo menos uma**, veja acima | Quantas avaliações escritas existem | Número inteiro |

:::

::: details Dentro de `review`

- Pelo menos uma destas é **obrigatória**: `reviewRating`, `positiveNotes` ou `negativeNotes`.

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `author` | **Obrigatória** | Quem escreveu | `Organization` ou `Person` |
| `datePublished` | Recomendada | Quando foi publicado | Data ISO 8601 com ano, mês e dia, como `2026-12-28` ou `2026-12-28T09:30:00-03:00` |
| `reviewRating` | **Pelo menos uma**, veja acima | A nota dada | `Rating` |
| `positiveNotes` | **Pelo menos uma**, veja acima | Pontos a favor, numa avaliação editorial | `ItemList`, `ListItem`, texto ou `WebContent` |
| `negativeNotes` | **Pelo menos uma**, veja acima | Pontos contra, numa avaliação editorial | `ItemList`, `ListItem`, texto ou `WebContent` |
| `author.name` | **Obrigatória** | Nome | Menos de 100 caracteres |
| `negativeNotes.itemListElement` | **Obrigatória** | Os itens, em ordem | Pelo menos 2 itens quando `positiveNotes` não é informada |
| `positiveNotes.itemListElement` | **Obrigatória** | Os itens, em ordem | Pelo menos 2 itens quando `negativeNotes` não é informada |
| `reviewRating.ratingValue` | **Obrigatória** | A nota | Número ou texto |
| `reviewRating.bestRating` | Recomendada | Nota máxima da escala, 5 quando não informada | Número ou texto |
| `reviewRating.worstRating` | Recomendada | Nota mínima da escala, 1 quando não informada | Número ou texto |
| `positiveNotes.itemListElement.name` | **Obrigatória** | Texto do item | Texto |
| `positiveNotes.itemListElement.position` | Recomendada | Posição na lista, começando em 1 | Número inteiro ou texto |
| `negativeNotes.itemListElement.name` | **Obrigatória** | Texto do item | Texto |
| `negativeNotes.itemListElement.position` | Recomendada | Posição na lista, começando em 1 | Número inteiro ou texto |

:::

::: details Dentro de `hasVariant`

- Pelo menos uma destas é **obrigatória**: `name` ou `url`.
- Pelo menos uma destas é recomendada: `sku`, `gtin`, `gtin8`, `gtin12`, `gtin13` ou `gtin14` quando `name` é informada.

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `name` | **Pelo menos uma**, veja acima | Nome | Texto |
| `url` | **Pelo menos uma**, veja acima | Endereço da página | URL absoluta |
| `offers` | Recomendada quando `name` é informada | Preço e disponibilidade | `Demand` ou `Offer` |
| `sku` | Pelo menos uma recomendada, veja acima | Código do produto na sua loja | Texto |
| `gtin` | Pelo menos uma recomendada, veja acima | Número do código de barras, de qualquer tamanho | Texto ou URL |
| `gtin8` | Pelo menos uma recomendada, veja acima | Código de barras de 8 dígitos | Texto |
| `gtin12` | Pelo menos uma recomendada, veja acima | Código de barras de 12 dígitos (UPC) | Texto |
| `gtin13` | Pelo menos uma recomendada, veja acima | Código de barras de 13 dígitos (EAN) | Texto |
| `gtin14` | Pelo menos uma recomendada, veja acima | Código de barras de 14 dígitos | Texto |

:::

::: details Dentro de `hasVariant.offers`, quando é `Offer`

- Pelo menos uma destas é recomendada: `priceCurrency` ou `priceSpecification.priceCurrency`.

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `availability` | Recomendada | Se pode ser comprado agora | Um destes: `BackOrder`, `Discontinued`, `InStock`, `InStoreOnly`, `LimitedAvailability`, `OnlineOnly`, `OutOfStock`, `PreOrder`, `PreSale`, `SoldOut` |
| `priceValidUntil` | Recomendada | Último dia do preço | Data ISO 8601 com ano, mês e dia, como `2026-12-28` ou `2026-12-28T09:30:00-03:00` |
| `priceCurrency` | Pelo menos uma recomendada, veja acima | Moeda do preço | Texto |
| `priceSpecification.priceCurrency` | Pelo menos uma recomendada, veja acima | Moeda do preço | Texto |
| `price` | **Obrigatória** quando nenhuma `priceSpecification` traz o preço sem `priceType` ou nível de fidelidade | Preço | Número |
| `priceSpecification.price` | Opcional | Preço | Número |

:::

::: details Dentro de `hasVariant.offers`, quando é `AggregateOffer`

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `lowPrice` | **Obrigatória** | Menor preço | Número |
| `priceCurrency` | **Obrigatória** | Moeda do preço | Texto |
| `highPrice` | Recomendada | Maior preço | Número |
| `offerCount` | Recomendada | Quantas ofertas existem | Número inteiro |

:::

Dentro de `hasVariant.review`: as mesmas regras de `review`.

Dentro de `hasVariant.aggregateRating`: as mesmas regras de `aggregateRating`.
