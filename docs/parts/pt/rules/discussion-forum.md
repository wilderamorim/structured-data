Gerado das regras do perfil `discussion-forum`, que seguem [esta página do Google](https://developers.google.com/search/docs/appearance/structured-data/discussion-forum), conferida em 28/12/2026.

- Pelo menos uma destas é **obrigatória**: `text`, `image`, `video` ou `url`.
- Pelo menos uma destas é recomendada: `text`, `image` ou `video`.

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `author` | **Obrigatória** | Quem escreveu | `Organization` ou `Person` |
| `datePublished` | **Obrigatória** | Quando foi publicado | Data ISO 8601 com ano, mês e dia, como `2026-12-28` ou `2026-12-28T09:30:00-03:00` |
| `url` | Recomendada<br>**Pelo menos uma**, veja acima | Endereço da página | URL absoluta |
| `text` | **Pelo menos uma**, veja acima<br>Pelo menos uma recomendada, veja acima | O texto | Texto |
| `image` | **Pelo menos uma**, veja acima<br>Pelo menos uma recomendada, veja acima | Endereço da imagem, ou um nó de imagem | URL absoluta |
| `video` | **Pelo menos uma**, veja acima<br>Pelo menos uma recomendada, veja acima | Vídeo | `Clip` ou `VideoObject` |
| `dateModified` | Opcional | Última alteração | Data ISO 8601 com ano, mês e dia, como `2026-12-28` ou `2026-12-28T09:30:00-03:00` |
| `commentCount` | Opcional | Quantos comentários existem | Número |
| `digitalSourceType` | Opcional | Diz que foi escrito por máquina | Um destes: `TrainedAlgorithmicMediaDigitalSource`, `AlgorithmicMediaDigitalSource` |
| `creativeWorkStatus` | Opcional | Diz que o texto foi apagado | Só `Deleted` |

::: details Dentro de `author`

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `name` | **Obrigatória** | Nome | Texto |
| `url` | Recomendada | Endereço da página | URL absoluta |

:::

::: details Dentro de `interactionStatistic`

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `interactionType` | **Obrigatória** | O que é contado: curtidas, visualizações, seguidores | `Action` |
| `userInteractionCount` | **Obrigatória** | O número | Número |

:::

::: details Dentro de `comment`

- Pelo menos uma destas é **obrigatória**: `text`, `image` ou `video` quando `creativeWorkStatus` não é `Deleted`.

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `author` | **Obrigatória** | Quem escreveu | `Organization` ou `Person` |
| `datePublished` | **Obrigatória** | Quando foi publicado | Data ISO 8601 com ano, mês e dia, como `2026-12-28` ou `2026-12-28T09:30:00-03:00` |
| `dateModified` | Opcional | Última alteração | Data ISO 8601 com ano, mês e dia, como `2026-12-28` ou `2026-12-28T09:30:00-03:00` |
| `url` | Opcional | Endereço da página | URL absoluta |
| `commentCount` | Opcional | Quantos comentários existem | Número |
| `digitalSourceType` | Opcional | Diz que foi escrito por máquina | Um destes: `TrainedAlgorithmicMediaDigitalSource`, `AlgorithmicMediaDigitalSource` |
| `creativeWorkStatus` | Opcional | Diz que o texto foi apagado | Só `Deleted` |
| `text` | **Pelo menos uma**, veja acima | O texto | Texto |
| `image` | **Pelo menos uma**, veja acima | Endereço da imagem, ou um nó de imagem | URL absoluta |
| `video` | **Pelo menos uma**, veja acima | Vídeo | `Clip` ou `VideoObject` |

:::

Dentro de `comment.author`: as mesmas regras de `author`.

Dentro de `comment.interactionStatistic`: as mesmas regras de `interactionStatistic`.

Dentro de `comment.comment`: as mesmas regras de `comment`.
