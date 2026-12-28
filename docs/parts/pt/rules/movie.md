Gerado das regras do perfil `movie`, que seguem [esta página do Google](https://developers.google.com/search/docs/appearance/structured-data/movie), conferida em 28/12/2026.

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `image` | **Obrigatória** | Endereço da imagem, ou um nó de imagem | URL absoluta |
| `name` | **Obrigatória** | Nome | Texto |
| `aggregateRating` | Recomendada | Média das avaliações da página | `AggregateRating` |
| `dateCreated` | Recomendada | Data de lançamento | Data ISO 8601 com ano, mês e dia, como `2026-12-28` ou `2026-12-28T09:30:00-03:00` |
| `director` | Recomendada | Diretor | `Person` |
| `review` | Recomendada | Avaliações exibidas na página | `Review` |

::: details Dentro de `director`

Texto simples também é aceito. Quando é um nó:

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

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `author` | **Obrigatória** | Quem escreveu | `Organization` ou `Person` |
| `reviewRating` | **Obrigatória** | A nota dada | `Rating` |
| `datePublished` | Recomendada | Quando foi publicado | Data ISO 8601 com ano, mês e dia, como `2026-12-28` ou `2026-12-28T09:30:00-03:00` |
| `author.name` | **Obrigatória** | Nome | Menos de 100 caracteres |
| `reviewRating.ratingValue` | **Obrigatória** | A nota | Número ou texto |
| `reviewRating.bestRating` | Recomendada | Nota máxima da escala, 5 quando não informada | Número ou texto |
| `reviewRating.worstRating` | Recomendada | Nota mínima da escala, 1 quando não informada | Número ou texto |

:::
