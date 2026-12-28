Gerado das regras do perfil `video`, que seguem [esta página do Google](https://developers.google.com/search/docs/appearance/structured-data/video), conferida em 28/12/2026.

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

::: details Dentro de `creator`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `url` | Endereço da página | Recomendada | URL absoluta |
| `name` | Nome | **Obrigatória**: esta ou `alternateName` |  |
| `alternateName` | Outro nome pelo qual é conhecido | **Obrigatória**: esta ou `name` |  |

:::

::: details Dentro de `author`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `url` | Endereço da página | Recomendada | URL absoluta |
| `name` | Nome | **Obrigatória**: esta ou `alternateName` |  |
| `alternateName` | Outro nome pelo qual é conhecido | **Obrigatória**: esta ou `name` |  |

:::

::: details Dentro de `interactionStatistic`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `interactionType` | O que é contado: curtidas, visualizações, seguidores | Recomendada |  |
| `userInteractionCount` | O número | Recomendada | Número |

:::

::: details Dentro de `publication`, quando é `BroadcastEvent`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `isLiveBroadcast` | Se é, foi ou será ao vivo | **Obrigatória** |  |
| `startDate` | Quando começa | **Obrigatória** | Data ISO 8601 completa |
| `endDate` | Quando termina | **Obrigatória** | Data ISO 8601 completa |

:::

::: details Dentro de `hasPart`, quando é `Clip`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `name` | Nome | **Obrigatória** |  |
| `startOffset` | Segundo em que o trecho começa | **Obrigatória** | Número |
| `url` | Endereço da página | **Obrigatória** | URL absoluta |
| `endOffset` | Segundo em que o trecho termina | Recomendada | Número |

:::

::: details Dentro de `potentialAction`, quando é `SeekToAction`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `target` | O endereço da ação | **Obrigatória** | URL com `{seek_to_second_number}` no meio quando `target` não é um `EntryPoint` |
| `startOffset-input` | Descreve o segundo que o Google envia | **Obrigatória** |  |

:::
