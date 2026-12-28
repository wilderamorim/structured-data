Gerado das regras do perfil `qa-page`, que seguem [esta página do Google](https://developers.google.com/search/docs/appearance/structured-data/qapage), conferida em 28/12/2026.

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `mainEntity` | **Obrigatória** | A pergunta | `Thing` |

::: details Dentro de `mainEntity`, quando é `Question`

- Pelo menos uma destas é **obrigatória**: `acceptedAnswer` ou `suggestedAnswer` quando `answerCount` é maior que `0`.

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `name` | **Obrigatória** | A pergunta, resumida | Texto |
| `answerCount` | **Obrigatória** | Quantas respostas existem | Número inteiro, zero ou mais |
| `author` | Recomendada | Quem escreveu | Texto simples também é aceito |
| `datePublished` | Recomendada | Quando foi publicado | Data ISO 8601 com ano, mês e dia, como `2026-12-28` ou `2026-12-28T09:30:00-03:00` |
| `text` | Recomendada | O texto | Texto |
| `upvoteCount` | Recomendada | Votos a favor | Número |
| `dateModified` | Opcional | Última alteração | Data ISO 8601 com ano, mês e dia, como `2026-12-28` ou `2026-12-28T09:30:00-03:00` |
| `commentCount` | Opcional | Quantos comentários existem | Número |
| `digitalSourceType` | Opcional | Diz que foi escrito por máquina | Um destes: `TrainedAlgorithmicMediaDigitalSource`, `AlgorithmicMediaDigitalSource` |
| `acceptedAnswer` | **Pelo menos uma**, veja acima | A resposta certa ou aceita | `Answer` ou `ItemList` |
| `suggestedAnswer` | **Pelo menos uma**, veja acima | As outras respostas | `Answer` ou `ItemList` |
| `author.name` | Recomendada | Nome | Texto |
| `author.url` | Recomendada | Endereço da página | URL absoluta |
| `comment.text` | **Obrigatória** | O texto | Texto |
| `comment.author` | Recomendada | Quem escreveu | Texto simples também é aceito |
| `comment.datePublished` | Recomendada | Quando foi publicado | Data ISO 8601 com ano, mês e dia, como `2026-12-28` ou `2026-12-28T09:30:00-03:00` |
| `comment.dateModified` | Opcional | Última alteração | Data ISO 8601 com ano, mês e dia, como `2026-12-28` ou `2026-12-28T09:30:00-03:00` |
| `comment.digitalSourceType` | Opcional | Diz que foi escrito por máquina | Um destes: `TrainedAlgorithmicMediaDigitalSource`, `AlgorithmicMediaDigitalSource` |
| `comment.author.name` | Recomendada | Nome | Texto |
| `comment.author.url` | Recomendada | Endereço da página | URL absoluta |
| `acceptedAnswer.text` | **Obrigatória** | O texto | Texto |
| `acceptedAnswer.author` | Recomendada | Quem escreveu | Texto simples também é aceito |
| `acceptedAnswer.datePublished` | Recomendada | Quando foi publicado | Data ISO 8601 com ano, mês e dia, como `2026-12-28` ou `2026-12-28T09:30:00-03:00` |
| `acceptedAnswer.url` | Recomendada | Endereço da página | URL absoluta |
| `acceptedAnswer.dateModified` | Opcional | Última alteração | Data ISO 8601 com ano, mês e dia, como `2026-12-28` ou `2026-12-28T09:30:00-03:00` |
| `acceptedAnswer.upvoteCount` | Opcional | Votos a favor | Número |
| `acceptedAnswer.commentCount` | Opcional | Quantos comentários existem | Número |
| `acceptedAnswer.digitalSourceType` | Opcional | Diz que foi escrito por máquina | Um destes: `TrainedAlgorithmicMediaDigitalSource`, `AlgorithmicMediaDigitalSource` |
| `acceptedAnswer.author.name` | Recomendada | Nome | Texto |
| `acceptedAnswer.author.url` | Recomendada | Endereço da página | URL absoluta |
| `suggestedAnswer.text` | **Obrigatória** | O texto | Texto |
| `suggestedAnswer.author` | Recomendada | Quem escreveu | Texto simples também é aceito |
| `suggestedAnswer.datePublished` | Recomendada | Quando foi publicado | Data ISO 8601 com ano, mês e dia, como `2026-12-28` ou `2026-12-28T09:30:00-03:00` |
| `suggestedAnswer.url` | Recomendada | Endereço da página | URL absoluta |
| `suggestedAnswer.dateModified` | Opcional | Última alteração | Data ISO 8601 com ano, mês e dia, como `2026-12-28` ou `2026-12-28T09:30:00-03:00` |
| `suggestedAnswer.upvoteCount` | Opcional | Votos a favor | Número |
| `suggestedAnswer.commentCount` | Opcional | Quantos comentários existem | Número |
| `suggestedAnswer.digitalSourceType` | Opcional | Diz que foi escrito por máquina | Um destes: `TrainedAlgorithmicMediaDigitalSource`, `AlgorithmicMediaDigitalSource` |
| `suggestedAnswer.author.name` | Recomendada | Nome | Texto |
| `suggestedAnswer.author.url` | Recomendada | Endereço da página | URL absoluta |

:::

Dentro de `mainEntity.comment.comment`: as mesmas regras de `mainEntity.comment`.

Dentro de `mainEntity.acceptedAnswer.comment`: as mesmas regras de `mainEntity.comment`.

Dentro de `mainEntity.suggestedAnswer.comment`: as mesmas regras de `mainEntity.comment`.
