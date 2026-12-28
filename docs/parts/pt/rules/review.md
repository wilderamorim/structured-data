Gerado das regras do perfil `review`, que seguem [esta página do Google](https://developers.google.com/search/docs/appearance/structured-data/review-snippet), conferida em 28/12/2026.

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `author` | Quem escreveu | **Obrigatória** |  |
| `reviewRating` | A nota dada | **Obrigatória** |  |
| `itemReviewed` | O que foi avaliado | **Obrigatória** |  |
| `itemReviewed.name` | Nome | **Obrigatória** |  |
| `itemReviewed.@type` | O tipo do schema.org | **Obrigatória** |  |
| `datePublished` | Quando foi publicado | Recomendada | Data ISO 8601 completa |
| `author.name` | Nome | Opcional | Menos de 100 caracteres |

::: details Dentro de `author`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `name` | Nome | **Obrigatória** |  |

:::

::: details Dentro de `reviewRating`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `ratingValue` | A nota | **Obrigatória** |  |
| `bestRating` | Nota máxima da escala, 5 quando não informada | Recomendada |  |
| `worstRating` | Nota mínima da escala, 1 quando não informada | Recomendada |  |

:::
