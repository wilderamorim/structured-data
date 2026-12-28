Gerado das regras do perfil `carousel`, que seguem [esta página do Google](https://developers.google.com/search/docs/appearance/structured-data/carousel), conferida em 28/12/2026.

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `itemListElement` | Os itens, em ordem | **Obrigatória** | Pelo menos 2 itens |

::: details Dentro de `itemListElement`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `position` | Posição na lista, começando em 1 | **Obrigatória** | Número |
| `url` | Endereço da página | **Obrigatória**: esta ou `item` | URL absoluta |
| `item` | A página ou coisa nesta posição | **Obrigatória**: esta ou `url` |  |

:::

::: details Dentro de `itemListElement.item`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `name` | Nome | **Obrigatória** |  |
| `url` | Endereço da página | **Obrigatória** | URL absoluta |

:::

::: details Dentro de `itemListElement.item`, quando é `Course`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `description` | Texto sobre o item | **Obrigatória** |  |
| `name` | Nome | **Obrigatória** |  |
| `provider` | Quem oferece o curso | Recomendada | Texto simples também é aceito |
| `provider.name` | Nome | Recomendada |  |

:::

::: details Dentro de `itemListElement.item`, quando é `Movie`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `image` | Endereço da imagem, ou um nó de imagem | **Obrigatória** | URL absoluta |
| `name` | Nome | **Obrigatória** |  |
| `aggregateRating` | Média das avaliações da página | Recomendada |  |
| `dateCreated` | Quando foi criado | Recomendada | Data ISO 8601 completa |
| `director` | Diretor | Recomendada | Texto simples também é aceito |
| `review` | Avaliações exibidas na página | Recomendada |  |
| `director.name` | Nome | Recomendada |  |
| `aggregateRating.ratingValue` | A nota | **Obrigatória** |  |
| `aggregateRating.bestRating` | Nota máxima da escala, 5 quando não informada | Recomendada |  |
| `aggregateRating.worstRating` | Nota mínima da escala, 1 quando não informada | Recomendada |  |
| `aggregateRating.ratingCount` | Quantas notas existem | **Obrigatória**: esta ou `reviewCount` |  |
| `aggregateRating.reviewCount` | Quantas avaliações escritas existem | **Obrigatória**: esta ou `ratingCount` |  |
| `review.author` | Quem escreveu | **Obrigatória** |  |
| `review.reviewRating` | A nota dada | **Obrigatória** |  |
| `review.datePublished` | Quando foi publicado | Recomendada | Data ISO 8601 completa |
| `review.author.name` | Nome | **Obrigatória** | Menos de 100 caracteres |
| `review.reviewRating.ratingValue` | A nota | **Obrigatória** |  |
| `review.reviewRating.bestRating` | Nota máxima da escala, 5 quando não informada | Recomendada |  |
| `review.reviewRating.worstRating` | Nota mínima da escala, 1 quando não informada | Recomendada |  |

:::

::: details Dentro de `itemListElement.item`, quando é `Recipe`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `image` | Endereço da imagem, ou um nó de imagem | **Obrigatória** | URL absoluta |
| `name` | Nome | **Obrigatória** |  |
| `aggregateRating` | Média das avaliações da página | Recomendada |  |
| `author` | Quem escreveu | Recomendada |  |
| `datePublished` | Quando foi publicado | Recomendada | Data ISO 8601 completa |
| `description` | Texto sobre o item | Recomendada |  |
| `keywords` | Palavras-chave | Recomendada |  |
| `nutrition.calories` | Calorias de uma porção | Recomendada |  |
| `recipeCategory` | Tipo de prato | Recomendada |  |
| `recipeCuisine` | Culinária, como brasileira | Recomendada |  |
| `recipeIngredient` | Os ingredientes | Recomendada |  |
| `recipeInstructions` | O passo a passo | Recomendada |  |
| `recipeYield` | Quantas porções rende | Recomendada<br>**Obrigatória** quando `nutrition.calories` é informada |  |
| `video` | Vídeo | Recomendada |  |
| `totalTime` | Tempo total | Recomendada: esta ou `prepTime`<br>Recomendada: esta ou `cookTime` | Duração ISO 8601, como `PT1H30M` |
| `prepTime` | Tempo de preparo antes de cozinhar | Recomendada: esta ou `totalTime`<br>Recomendada quando `cookTime` é informada | Duração ISO 8601, como `PT1H30M` |
| `cookTime` | Tempo de fogo ou forno | Recomendada: esta ou `totalTime`<br>Recomendada quando `prepTime` é informada | Duração ISO 8601, como `PT1H30M` |
| `aggregateRating.ratingValue` | A nota | **Obrigatória** |  |
| `aggregateRating.bestRating` | Nota máxima da escala, 5 quando não informada | Recomendada |  |
| `aggregateRating.worstRating` | Nota mínima da escala, 1 quando não informada | Recomendada |  |
| `aggregateRating.ratingCount` | Quantas notas existem | **Obrigatória**: esta ou `reviewCount` |  |
| `aggregateRating.reviewCount` | Quantas avaliações escritas existem | **Obrigatória**: esta ou `ratingCount` |  |
| `review.author` | Quem escreveu | **Obrigatória** |  |
| `review.reviewRating` | A nota dada | **Obrigatória** |  |
| `review.datePublished` | Quando foi publicado | Recomendada | Data ISO 8601 completa |
| `review.author.name` | Nome | **Obrigatória** | Menos de 100 caracteres |
| `review.reviewRating.ratingValue` | A nota | **Obrigatória** |  |
| `review.reviewRating.bestRating` | Nota máxima da escala, 5 quando não informada | Recomendada |  |
| `review.reviewRating.worstRating` | Nota mínima da escala, 1 quando não informada | Recomendada |  |
| `video.name` | Nome | **Obrigatória** |  |
| `video.thumbnailUrl` | Imagem que representa o vídeo | **Obrigatória** | URL absoluta |
| `video.uploadDate` | Quando o vídeo foi publicado | **Obrigatória** | Data ISO 8601 completa |
| `video.description` | Texto sobre o item | Recomendada |  |
| `video.duration` | Quanto tempo dura | Recomendada | Duração ISO 8601, como `PT1H30M` |
| `video.interactionStatistic` | Contadores, como curtidas e visualizações | Recomendada |  |
| `video.contentUrl` | Endereço do próprio arquivo | Recomendada: esta ou `embedUrl` | URL absoluta |
| `video.embedUrl` | Endereço do player | Recomendada: esta ou `contentUrl` | URL absoluta |
| `video.creator` | Quem criou | Recomendada: esta ou `author` |  |
| `video.author` | Quem escreveu | Recomendada: esta ou `creator` |  |
| `video.expires` | Quando o vídeo sai do ar | Opcional | Data ISO 8601 completa |

:::

::: details Dentro de `itemListElement.item.recipeInstructions`, quando é `HowToStep`

Texto simples também é aceito. Quando é um nó:

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `name` | Nome | Recomendada |  |
| `image` | Endereço da imagem, ou um nó de imagem | Recomendada | URL absoluta |
| `url` | Endereço da página | Recomendada | URL absoluta |
| `text` | O texto | **Obrigatória**: esta ou `itemListElement` |  |
| `itemListElement` | Os passos ou instruções, em ordem | **Obrigatória**: esta ou `text` |  |
| `itemListElement.text` | O texto | **Obrigatória** |  |

:::

::: details Dentro de `itemListElement.item.recipeInstructions.video`, quando é `VideoObject`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `name` | Nome | **Obrigatória** |  |
| `thumbnailUrl` | Imagem que representa o vídeo | **Obrigatória** | URL absoluta |
| `uploadDate` | Quando o vídeo foi publicado | **Obrigatória** | Data ISO 8601 completa |
| `description` | Texto sobre o item | Recomendada |  |
| `duration` | Quanto tempo dura | Recomendada | Duração ISO 8601, como `PT1H30M` |
| `interactionStatistic` | Contadores, como curtidas e visualizações | Recomendada |  |
| `contentUrl` | Endereço do próprio arquivo | Recomendada: esta ou `embedUrl` | URL absoluta |
| `embedUrl` | Endereço do player | Recomendada: esta ou `contentUrl` | URL absoluta |
| `creator` | Quem criou | Recomendada: esta ou `author` |  |
| `author` | Quem escreveu | Recomendada: esta ou `creator` |  |
| `expires` | Quando o vídeo sai do ar | Opcional | Data ISO 8601 completa |
| `creator.url` | Endereço da página | Recomendada | URL absoluta |
| `creator.name` | Nome | **Obrigatória**: esta ou `alternateName` |  |
| `creator.alternateName` | Outro nome pelo qual é conhecido | **Obrigatória**: esta ou `name` |  |
| `author.url` | Endereço da página | Recomendada | URL absoluta |
| `author.name` | Nome | **Obrigatória**: esta ou `alternateName` |  |
| `author.alternateName` | Outro nome pelo qual é conhecido | **Obrigatória**: esta ou `name` |  |
| `interactionStatistic.interactionType` | O que é contado: curtidas, visualizações, seguidores | Recomendada |  |
| `interactionStatistic.userInteractionCount` | O número | Recomendada | Número |
| `publication.isLiveBroadcast` | Se é, foi ou será ao vivo | **Obrigatória** |  |
| `publication.startDate` | Quando começa | **Obrigatória** | Data ISO 8601 completa |
| `publication.endDate` | Quando termina | **Obrigatória** | Data ISO 8601 completa |
| `hasPart.name` | Nome | **Obrigatória** |  |
| `hasPart.startOffset` | Segundo em que o trecho começa | **Obrigatória** | Número |
| `hasPart.url` | Endereço da página | **Obrigatória** | URL absoluta |
| `hasPart.endOffset` | Segundo em que o trecho termina | Recomendada | Número |
| `potentialAction.target` | O endereço da ação | **Obrigatória** | URL com `{seek_to_second_number}` no meio quando `target` não é um `EntryPoint` |
| `potentialAction.startOffset-input` | Descreve o segundo que o Google envia | **Obrigatória** |  |

:::

::: details Dentro de `itemListElement.item.recipeInstructions.video`, quando é `Clip`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `name` | Nome | **Obrigatória** |  |
| `startOffset` | Segundo em que o trecho começa | **Obrigatória** | Número |
| `url` | Endereço da página | **Obrigatória** | URL absoluta |
| `endOffset` | Segundo em que o trecho termina | Opcional | Número |

:::

::: details Dentro de `itemListElement.item.recipeInstructions`, quando é `HowToSection`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `name` | Nome | **Obrigatória** |  |
| `itemListElement` | Os passos ou instruções, em ordem | **Obrigatória** |  |

:::

::: details Dentro de `itemListElement.item.recipeInstructions.itemListElement`, quando é `HowToStep`

Texto simples também é aceito. Quando é um nó:

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `name` | Texto do item | Recomendada |  |
| `image` | Endereço da imagem, ou um nó de imagem | Recomendada | URL absoluta |
| `url` | Endereço da página | Recomendada | URL absoluta |
| `text` | O texto | **Obrigatória**: esta ou `itemListElement` |  |
| `itemListElement` | Os itens, em ordem | **Obrigatória**: esta ou `text` |  |
| `itemListElement.text` | O texto | **Obrigatória** |  |

:::

Dentro de `itemListElement.item.recipeInstructions.itemListElement.video`: as mesmas regras de `itemListElement.item.recipeInstructions.video`.

::: details Dentro de `itemListElement.item.recipeInstructions.itemListElement`, quando é `HowToSection`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `name` | Texto do item | **Obrigatória** |  |
| `itemListElement` | Os itens, em ordem | **Obrigatória** |  |

:::

Dentro de `itemListElement.item.recipeInstructions.itemListElement.itemListElement`: as mesmas regras de `itemListElement.item.recipeInstructions.itemListElement`.

Dentro de `itemListElement.item.video.creator`: as mesmas regras de `itemListElement.item.recipeInstructions.video.creator`.

Dentro de `itemListElement.item.video.author`: as mesmas regras de `itemListElement.item.recipeInstructions.video.author`.

Dentro de `itemListElement.item.video.interactionStatistic`: as mesmas regras de `itemListElement.item.recipeInstructions.video.interactionStatistic`.

Dentro de `itemListElement.item.video.publication`: as mesmas regras de `itemListElement.item.recipeInstructions.video.publication`.

Dentro de `itemListElement.item.video.hasPart`: as mesmas regras de `itemListElement.item.recipeInstructions.video.hasPart`.

Dentro de `itemListElement.item.video.potentialAction`: as mesmas regras de `itemListElement.item.recipeInstructions.video.potentialAction`.

::: details Dentro de `itemListElement.item`, quando é `Restaurant`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `image` | Endereço da imagem, ou um nó de imagem | **Obrigatória** | URL absoluta |
| `name` | Nome | **Obrigatória** |  |
| `address` | Endereço postal | Recomendada |  |
| `servesCuisine` | Tipo de comida | Recomendada |  |

:::
