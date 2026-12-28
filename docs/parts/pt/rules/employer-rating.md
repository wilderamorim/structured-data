Gerado das regras do perfil `employer-rating`, que seguem [esta página do Google](https://developers.google.com/search/docs/appearance/structured-data/employer-rating), conferida em 28/12/2026.

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `itemReviewed` | O que foi avaliado | **Obrigatória** |  |
| `ratingValue` | A nota | **Obrigatória** |  |
| `bestRating` | Nota máxima da escala, 5 quando não informada | Recomendada | Número |
| `worstRating` | Nota mínima da escala, 1 quando não informada | Recomendada | Número |
| `ratingCount` | Quantas notas existem | **Obrigatória**: esta ou `reviewCount` | Número |
| `reviewCount` | Quantas avaliações escritas existem | **Obrigatória**: esta ou `ratingCount` | Número |

::: details Dentro de `itemReviewed`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `name` | Nome | **Obrigatória** |  |

:::
