Gerado das regras do perfil `discussion-forum`, que seguem [esta página do Google](https://developers.google.com/search/docs/appearance/structured-data/discussion-forum), conferida em 28/12/2026.

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `author` | Quem escreveu | **Obrigatória** |  |
| `datePublished` | Quando foi publicado | **Obrigatória** | Data ISO 8601 completa |
| `url` | Endereço da página | Recomendada<br>**Obrigatória**: esta ou `text`, `image`, `video` | URL absoluta |
| `text` | O texto | **Obrigatória**: esta ou `image`, `video`, `url`<br>Recomendada: esta ou `image`, `video` |  |
| `image` | Endereço da imagem, ou um nó de imagem | **Obrigatória**: esta ou `text`, `video`, `url`<br>Recomendada: esta ou `text`, `video` | URL absoluta |
| `video` | Vídeo | **Obrigatória**: esta ou `text`, `image`, `url`<br>Recomendada: esta ou `text`, `image` |  |
| `dateModified` | Última alteração | Opcional | Data ISO 8601 completa |
| `commentCount` | Quantos comentários existem | Opcional | Número |
| `digitalSourceType` | Diz que foi escrito por máquina | Opcional | Um destes: `TrainedAlgorithmicMediaDigitalSource`, `AlgorithmicMediaDigitalSource` |
| `creativeWorkStatus` | Diz que o texto foi apagado | Opcional | Só `Deleted` |

::: details Dentro de `author`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `name` | Nome | **Obrigatória** |  |
| `url` | Endereço da página | Recomendada | URL absoluta |

:::

::: details Dentro de `interactionStatistic`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `interactionType` | O que é contado: curtidas, visualizações, seguidores | **Obrigatória** |  |
| `userInteractionCount` | O número | **Obrigatória** | Número |

:::

::: details Dentro de `comment`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `author` | Quem escreveu | **Obrigatória** |  |
| `datePublished` | Quando foi publicado | **Obrigatória** | Data ISO 8601 completa |
| `dateModified` | Última alteração | Opcional | Data ISO 8601 completa |
| `url` | Endereço da página | Opcional | URL absoluta |
| `commentCount` | Quantos comentários existem | Opcional | Número |
| `digitalSourceType` | Diz que foi escrito por máquina | Opcional | Um destes: `TrainedAlgorithmicMediaDigitalSource`, `AlgorithmicMediaDigitalSource` |
| `creativeWorkStatus` | Diz que o texto foi apagado | Opcional | Só `Deleted` |
| `text` | O texto | **Obrigatória**: esta ou `image`, `video` quando `creativeWorkStatus` não é informada |  |
| `image` | Endereço da imagem, ou um nó de imagem | **Obrigatória**: esta ou `text`, `video` quando `creativeWorkStatus` não é informada | URL absoluta |
| `video` | Vídeo | **Obrigatória**: esta ou `text`, `image` quando `creativeWorkStatus` não é informada |  |

:::

Dentro de `comment.author`: as mesmas regras de `author`.

Dentro de `comment.interactionStatistic`: as mesmas regras de `interactionStatistic`.

Dentro de `comment.comment`: as mesmas regras de `comment`.
