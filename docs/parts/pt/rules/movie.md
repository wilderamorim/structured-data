Gerado das regras do perfil `movie`, que seguem [esta página do Google](https://developers.google.com/search/docs/appearance/structured-data/movie), conferida em 28/12/2026.

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `image` | Endereço da imagem, ou um nó de imagem | **Obrigatória** | URL absoluta |
| `name` | Nome | **Obrigatória** |  |
| `aggregateRating` | Média das avaliações da página | Recomendada |  |
| `dateCreated` | Data de lançamento | Recomendada | Data ISO 8601 completa |
| `director` | Diretor | Recomendada |  |
| `review` | Avaliações exibidas na página | Recomendada |  |

::: details Dentro de `director`

Texto simples também é aceito. Quando é um nó:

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
| `reviewRating` | A nota dada | **Obrigatória** |  |
| `datePublished` | Quando foi publicado | Recomendada | Data ISO 8601 completa |
| `author.name` | Nome | **Obrigatória** | Menos de 100 caracteres |
| `reviewRating.ratingValue` | A nota | **Obrigatória** |  |
| `reviewRating.bestRating` | Nota máxima da escala, 5 quando não informada | Recomendada |  |
| `reviewRating.worstRating` | Nota mínima da escala, 1 quando não informada | Recomendada |  |

:::
