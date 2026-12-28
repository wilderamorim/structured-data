Gerado das regras do perfil `qa-page`, que seguem [esta página do Google](https://developers.google.com/search/docs/appearance/structured-data/qapage), conferida em 28/12/2026.

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `mainEntity` | A pergunta | **Obrigatória** |  |

::: details Dentro de `mainEntity`, quando é `Question`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `name` | A pergunta, resumida | **Obrigatória** |  |
| `answerCount` | Quantas respostas existem | **Obrigatória** | Número |
| `author` | Quem escreveu | Recomendada | Texto simples também é aceito |
| `datePublished` | Quando foi publicado | Recomendada | Data ISO 8601 completa |
| `text` | O texto | Recomendada |  |
| `upvoteCount` | Votos a favor | Recomendada | Número |
| `dateModified` | Última alteração | Opcional | Data ISO 8601 completa |
| `commentCount` | Quantos comentários existem | Opcional | Número |
| `digitalSourceType` | Diz que foi escrito por máquina | Opcional | Um destes: `TrainedAlgorithmicMediaDigitalSource`, `AlgorithmicMediaDigitalSource` |
| `acceptedAnswer` | A resposta certa ou aceita | **Obrigatória**: esta ou `suggestedAnswer` quando `answerCount` é maior que `0` |  |
| `suggestedAnswer` | As outras respostas | **Obrigatória**: esta ou `acceptedAnswer` quando `answerCount` é maior que `0` |  |
| `author.name` | Nome | Recomendada |  |
| `author.url` | Endereço da página | Recomendada | URL absoluta |
| `comment.text` | O texto | **Obrigatória** |  |
| `comment.author` | Quem escreveu | Recomendada | Texto simples também é aceito |
| `comment.datePublished` | Quando foi publicado | Recomendada | Data ISO 8601 completa |
| `comment.dateModified` | Última alteração | Opcional | Data ISO 8601 completa |
| `comment.digitalSourceType` | Diz que foi escrito por máquina | Opcional | Um destes: `TrainedAlgorithmicMediaDigitalSource`, `AlgorithmicMediaDigitalSource` |
| `comment.author.name` | Nome | Recomendada |  |
| `comment.author.url` | Endereço da página | Recomendada | URL absoluta |
| `acceptedAnswer.text` | O texto | **Obrigatória** |  |
| `acceptedAnswer.author` | Quem escreveu | Recomendada | Texto simples também é aceito |
| `acceptedAnswer.datePublished` | Quando foi publicado | Recomendada | Data ISO 8601 completa |
| `acceptedAnswer.url` | Endereço da página | Recomendada | URL absoluta |
| `acceptedAnswer.dateModified` | Última alteração | Opcional | Data ISO 8601 completa |
| `acceptedAnswer.upvoteCount` | Votos a favor | Opcional | Número |
| `acceptedAnswer.commentCount` | Quantos comentários existem | Opcional | Número |
| `acceptedAnswer.digitalSourceType` | Diz que foi escrito por máquina | Opcional | Um destes: `TrainedAlgorithmicMediaDigitalSource`, `AlgorithmicMediaDigitalSource` |
| `acceptedAnswer.author.name` | Nome | Recomendada |  |
| `acceptedAnswer.author.url` | Endereço da página | Recomendada | URL absoluta |
| `suggestedAnswer.text` | O texto | **Obrigatória** |  |
| `suggestedAnswer.author` | Quem escreveu | Recomendada | Texto simples também é aceito |
| `suggestedAnswer.datePublished` | Quando foi publicado | Recomendada | Data ISO 8601 completa |
| `suggestedAnswer.url` | Endereço da página | Recomendada | URL absoluta |
| `suggestedAnswer.dateModified` | Última alteração | Opcional | Data ISO 8601 completa |
| `suggestedAnswer.upvoteCount` | Votos a favor | Opcional | Número |
| `suggestedAnswer.commentCount` | Quantos comentários existem | Opcional | Número |
| `suggestedAnswer.digitalSourceType` | Diz que foi escrito por máquina | Opcional | Um destes: `TrainedAlgorithmicMediaDigitalSource`, `AlgorithmicMediaDigitalSource` |
| `suggestedAnswer.author.name` | Nome | Recomendada |  |
| `suggestedAnswer.author.url` | Endereço da página | Recomendada | URL absoluta |

:::

Dentro de `mainEntity.comment.comment`: as mesmas regras de `mainEntity.comment`.

Dentro de `mainEntity.acceptedAnswer.comment`: as mesmas regras de `mainEntity.comment`.

Dentro de `mainEntity.suggestedAnswer.comment`: as mesmas regras de `mainEntity.comment`.
