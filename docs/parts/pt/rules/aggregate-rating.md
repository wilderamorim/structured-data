Gerado das regras do perfil `aggregate-rating`, que seguem [esta página do Google](https://developers.google.com/search/docs/appearance/structured-data/review-snippet), conferida em 28/12/2026.

- Pelo menos uma destas é **obrigatória**: `ratingCount` ou `reviewCount`.

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `itemReviewed` | **Obrigatória** | O que foi avaliado | `Thing` |
| `itemReviewed.name` | **Obrigatória** | Nome | Texto |
| `itemReviewed.@type` | **Obrigatória** | O tipo do schema.org | Um destes: `Book`, `Course`, `CreativeWorkSeason`, `CreativeWorkSeries`, `Episode`, `Event`, `Game`, `HowTo`, `LocalBusiness`, `MediaObject`, `Movie`, `MusicPlaylist`, `MusicRecording`, `Organization`, `Product`, `Recipe`, `SoftwareApplication` |
| `ratingValue` | **Obrigatória** | A nota | Número ou texto |
| `bestRating` | Recomendada | Nota máxima da escala, 5 quando não informada | Número ou texto |
| `worstRating` | Recomendada | Nota mínima da escala, 1 quando não informada | Número ou texto |
| `ratingCount` | **Pelo menos uma**, veja acima | Quantas notas existem | Número inteiro |
| `reviewCount` | **Pelo menos uma**, veja acima | Quantas avaliações escritas existem | Número inteiro |
