Gerado das regras do perfil `employer-rating`, que seguem [esta página do Google](https://developers.google.com/search/docs/appearance/structured-data/employer-rating), conferida em 28/12/2026.

- Pelo menos uma destas é **obrigatória**: `ratingCount` ou `reviewCount`.

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `itemReviewed` | **Obrigatória** | O que foi avaliado | `Thing` |
| `ratingValue` | **Obrigatória** | A nota | Número ou texto |
| `bestRating` | Recomendada | Nota máxima da escala, 5 quando não informada | Número |
| `worstRating` | Recomendada | Nota mínima da escala, 1 quando não informada | Número |
| `ratingCount` | **Pelo menos uma**, veja acima | Quantas notas existem | Número |
| `reviewCount` | **Pelo menos uma**, veja acima | Quantas avaliações escritas existem | Número |
| `itemReviewed.@type` | Opcional | O tipo do schema.org | Só `Organization` |

::: details Dentro de `itemReviewed`

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `name` | **Obrigatória** | Nome | Texto |

:::
