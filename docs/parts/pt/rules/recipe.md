Gerado das regras do perfil `recipe`, que seguem [esta página do Google](https://developers.google.com/search/docs/appearance/structured-data/recipe), conferida em 28/12/2026.

- Pelo menos uma destas é recomendada: `totalTime` ou `prepTime`.
- Pelo menos uma destas é recomendada: `totalTime` ou `cookTime`.

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `image` | **Obrigatória** | Endereço da imagem, ou um nó de imagem | URL absoluta |
| `name` | **Obrigatória** | Nome | Texto |
| `aggregateRating` | Recomendada | Média das avaliações da página | `AggregateRating` |
| `author` | Recomendada | Quem escreveu | `Organization` ou `Person` |
| `datePublished` | Recomendada | Quando foi publicado | Data ISO 8601 com ano, mês e dia, como `2026-12-28` ou `2026-12-28T09:30:00-03:00` |
| `description` | Recomendada | Texto sobre o item | Texto ou `TextObject` |
| `keywords` | Recomendada | Palavras-chave | `DefinedTerm`, texto ou URL |
| `nutrition.calories` | Recomendada | Calorias de uma porção | `Energy` |
| `recipeCategory` | Recomendada | Tipo de prato | Texto |
| `recipeCuisine` | Recomendada | Culinária, como brasileira | Texto |
| `recipeIngredient` | Recomendada | Os ingredientes | `ItemList`, `PropertyValue` ou texto |
| `recipeInstructions` | Recomendada | O passo a passo | `CreativeWork`, `ItemList` ou texto |
| `recipeYield` | Recomendada<br>**Obrigatória** quando `nutrition.calories` é informada | Quantas porções rende | `QuantitativeValue` ou texto |
| `video` | Recomendada | Vídeo | `Clip` ou `VideoObject` |
| `totalTime` | Pelo menos uma recomendada, veja acima | Tempo total | Duração ISO 8601, como `PT1H30M` |
| `prepTime` | Pelo menos uma recomendada, veja acima<br>Recomendada quando `cookTime` é informada | Tempo de preparo antes de cozinhar | Duração ISO 8601, como `PT1H30M` |
| `cookTime` | Pelo menos uma recomendada, veja acima<br>Recomendada quando `prepTime` é informada | Tempo de fogo ou forno | Duração ISO 8601, como `PT1H30M` |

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

::: details Dentro de `recipeInstructions`, quando é `HowToStep`

Texto simples também é aceito. Quando é um nó:

- Pelo menos uma destas é **obrigatória**: `text` ou `itemListElement`.

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `name` | Recomendada | Nome | Texto |
| `image` | Recomendada | Endereço da imagem, ou um nó de imagem | URL absoluta |
| `url` | Recomendada | Endereço da página | URL absoluta |
| `text` | **Pelo menos uma**, veja acima | O texto | Texto |
| `itemListElement` | **Pelo menos uma**, veja acima | Os passos ou instruções, em ordem | `ListItem`, texto ou `Thing` |
| `itemListElement.text` | **Obrigatória** | O texto | Texto |

:::

::: details Dentro de `recipeInstructions.video`, quando é `VideoObject`

- Pelo menos uma destas é recomendada: `contentUrl` ou `embedUrl`.
- Pelo menos uma destas é recomendada: `creator` ou `author`.
- Pelo menos uma destas é **obrigatória**: `creator.name` ou `creator.alternateName`.
- Pelo menos uma destas é **obrigatória**: `author.name` ou `author.alternateName`.

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `name` | **Obrigatória** | Nome | Texto |
| `thumbnailUrl` | **Obrigatória** | Imagem que representa o vídeo | URL absoluta |
| `uploadDate` | **Obrigatória** | Quando o vídeo foi publicado | Data ISO 8601 com ano, mês e dia, como `2026-12-28` ou `2026-12-28T09:30:00-03:00` |
| `description` | Recomendada | Texto sobre o item | Texto ou `TextObject` |
| `duration` | Recomendada | Quanto tempo dura | Duração ISO 8601, como `PT1H30M` |
| `interactionStatistic` | Recomendada | Contadores, como curtidas e visualizações | `InteractionCounter` |
| `contentUrl` | Pelo menos uma recomendada, veja acima | Endereço do próprio arquivo | URL absoluta |
| `embedUrl` | Pelo menos uma recomendada, veja acima | Endereço do player | URL absoluta |
| `creator` | Pelo menos uma recomendada, veja acima | Quem criou | `Organization` ou `Person` |
| `author` | Pelo menos uma recomendada, veja acima | Quem escreveu | `Organization` ou `Person` |
| `expires` | Opcional | Quando o vídeo sai do ar | Data ISO 8601 com ano, mês e dia, como `2026-12-28` ou `2026-12-28T09:30:00-03:00` |
| `creator.url` | Recomendada | Endereço da página | URL absoluta |
| `creator.name` | **Pelo menos uma**, veja acima | Nome | Texto |
| `creator.alternateName` | **Pelo menos uma**, veja acima | Outro nome pelo qual é conhecido | Texto |
| `author.url` | Recomendada | Endereço da página | URL absoluta |
| `author.name` | **Pelo menos uma**, veja acima | Nome | Texto |
| `author.alternateName` | **Pelo menos uma**, veja acima | Outro nome pelo qual é conhecido | Texto |
| `interactionStatistic.interactionType` | Recomendada | O que é contado: curtidas, visualizações, seguidores | `Action` |
| `interactionStatistic.userInteractionCount` | Recomendada | O número | Número |
| `publication.isLiveBroadcast` | **Obrigatória** | Se é, foi ou será ao vivo | Verdadeiro ou falso |
| `publication.startDate` | **Obrigatória** | Quando começa | Data ISO 8601 com ano, mês e dia, como `2026-12-28` ou `2026-12-28T09:30:00-03:00` |
| `publication.endDate` | Recomendada | Quando termina | Data ISO 8601 com ano, mês e dia, como `2026-12-28` ou `2026-12-28T09:30:00-03:00` |
| `hasPart.name` | **Obrigatória** | Nome | Texto |
| `hasPart.startOffset` | **Obrigatória** | Segundo em que o trecho começa | Número |
| `hasPart.url` | **Obrigatória** | Endereço da página | URL absoluta |
| `hasPart.endOffset` | Recomendada | Segundo em que o trecho termina | Número |
| `potentialAction.target` | **Obrigatória** | O endereço da ação | URL com `{seek_to_second_number}` no meio quando `target` não é um `EntryPoint` |
| `potentialAction.startOffset-input` | **Obrigatória** | Descreve o segundo que o Google envia | Só `required name=seek_to_second_number` |
| `potentialAction.target.urlTemplate` | Opcional | Endereço que a ação abre | URL com `{seek_to_second_number}` no meio quando `target` é um `EntryPoint` |

:::

::: details Dentro de `recipeInstructions.video`, quando é `Clip`

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `name` | **Obrigatória** | Nome | Texto |
| `startOffset` | **Obrigatória** | Segundo em que o trecho começa | Número |
| `url` | **Obrigatória** | Endereço da página | URL absoluta |
| `endOffset` | Opcional | Segundo em que o trecho termina | Número |

:::

::: details Dentro de `recipeInstructions`, quando é `HowToSection`

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `name` | **Obrigatória** | Nome | Texto |
| `itemListElement` | **Obrigatória** | Os passos ou instruções, em ordem | `ListItem`, texto ou `Thing` |

:::

::: details Dentro de `recipeInstructions.itemListElement`, quando é `HowToStep`

Texto simples também é aceito. Quando é um nó:

- Pelo menos uma destas é **obrigatória**: `text` ou `itemListElement`.

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `name` | Recomendada | Texto do item | Texto |
| `image` | Recomendada | Endereço da imagem, ou um nó de imagem | URL absoluta |
| `url` | Recomendada | Endereço da página | URL absoluta |
| `text` | **Pelo menos uma**, veja acima | O texto | Texto |
| `itemListElement` | **Pelo menos uma**, veja acima | Os itens, em ordem | `ListItem`, texto ou `Thing` |
| `itemListElement.text` | **Obrigatória** | O texto | Texto |

:::

Dentro de `recipeInstructions.itemListElement.video`: as mesmas regras de `recipeInstructions.video`.

::: details Dentro de `recipeInstructions.itemListElement`, quando é `HowToSection`

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `name` | **Obrigatória** | Texto do item | Texto |
| `itemListElement` | **Obrigatória** | Os itens, em ordem | `ListItem`, texto ou `Thing` |

:::

Dentro de `recipeInstructions.itemListElement.itemListElement`: as mesmas regras de `recipeInstructions.itemListElement`.

::: details Dentro de `video`

- Pelo menos uma destas é recomendada: `contentUrl` ou `embedUrl`.
- Pelo menos uma destas é recomendada: `creator` ou `author`.

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `name` | **Obrigatória** | Nome | Texto |
| `thumbnailUrl` | **Obrigatória** | Imagem que representa o vídeo | URL absoluta |
| `uploadDate` | **Obrigatória** | Quando o vídeo foi publicado | Data ISO 8601 com ano, mês e dia, como `2026-12-28` ou `2026-12-28T09:30:00-03:00` |
| `description` | Recomendada | Texto sobre o item | Texto ou `TextObject` |
| `duration` | Recomendada | Quanto tempo dura | Duração ISO 8601, como `PT1H30M` |
| `interactionStatistic` | Recomendada | Contadores, como curtidas e visualizações | `InteractionCounter` |
| `contentUrl` | Pelo menos uma recomendada, veja acima | Endereço do próprio arquivo | URL absoluta |
| `embedUrl` | Pelo menos uma recomendada, veja acima | Endereço do player | URL absoluta |
| `creator` | Pelo menos uma recomendada, veja acima | Quem criou | `Organization` ou `Person` |
| `author` | Pelo menos uma recomendada, veja acima | Quem escreveu | `Organization` ou `Person` |
| `expires` | Opcional | Quando o vídeo sai do ar | Data ISO 8601 com ano, mês e dia, como `2026-12-28` ou `2026-12-28T09:30:00-03:00` |

:::

Dentro de `video.creator`: as mesmas regras de `recipeInstructions.video.creator`.

Dentro de `video.author`: as mesmas regras de `recipeInstructions.video.author`.

Dentro de `video.interactionStatistic`: as mesmas regras de `recipeInstructions.video.interactionStatistic`.

Dentro de `video.publication`: as mesmas regras de `recipeInstructions.video.publication`.

Dentro de `video.hasPart`: as mesmas regras de `recipeInstructions.video.hasPart`.

Dentro de `video.potentialAction`: as mesmas regras de `recipeInstructions.video.potentialAction`.
