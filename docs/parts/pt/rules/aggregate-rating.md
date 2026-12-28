Gerado das regras do perfil `aggregate-rating`, que seguem [esta página do Google](https://developers.google.com/search/docs/appearance/structured-data/review-snippet), conferida em 28/12/2026.

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `itemReviewed` | O que foi avaliado | **Obrigatória** |  |
| `itemReviewed.name` | Nome | **Obrigatória** |  |
| `itemReviewed.@type` | O tipo do schema.org | **Obrigatória** |  |
| `ratingValue` | A nota | **Obrigatória** |  |
| `bestRating` | Nota máxima da escala, 5 quando não informada | Recomendada |  |
| `worstRating` | Nota mínima da escala, 1 quando não informada | Recomendada |  |
| `ratingCount` | Quantas notas existem | **Obrigatória**: esta ou `reviewCount` |  |
| `reviewCount` | Quantas avaliações escritas existem | **Obrigatória**: esta ou `ratingCount` |  |
