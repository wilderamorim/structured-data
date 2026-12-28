Gerado das regras do perfil `review`, que seguem [esta página do Google](https://developers.google.com/search/docs/appearance/structured-data/review-snippet), conferida em 28/12/2026.

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `author` | **Obrigatória** | Quem escreveu | `Organization` ou `Person` |
| `reviewRating` | **Obrigatória** | A nota dada | `Rating` |
| `itemReviewed` | **Obrigatória** | O que foi avaliado | `Thing` |
| `itemReviewed.name` | **Obrigatória** | Nome | Texto |
| `itemReviewed.@type` | **Obrigatória** | O tipo do schema.org | Um destes: `Book`, `Course`, `CreativeWorkSeason`, `CreativeWorkSeries`, `Episode`, `Event`, `Game`, `HowTo`, `LocalBusiness`, `MediaObject`, `Movie`, `MusicPlaylist`, `MusicRecording`, `Organization`, `Product`, `Recipe`, `SoftwareApplication` |
| `datePublished` | Recomendada | Quando foi publicado | Data ISO 8601 com ano, mês e dia, como `2026-12-28` ou `2026-12-28T09:30:00-03:00` |
| `author.name` | Opcional | Nome | Menos de 100 caracteres |

::: details Dentro de `author`

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `name` | **Obrigatória** | Nome | Texto |

:::

::: details Dentro de `reviewRating`

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `ratingValue` | **Obrigatória** | A nota | Número ou texto |
| `bestRating` | Recomendada | Nota máxima da escala, 5 quando não informada | Número ou texto |
| `worstRating` | Recomendada | Nota mínima da escala, 1 quando não informada | Número ou texto |

:::
