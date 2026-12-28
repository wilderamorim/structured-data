Gerado das regras do perfil `video`, que seguem [esta página do Google](https://developers.google.com/search/docs/appearance/structured-data/video), conferida em 28/12/2026.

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

::: details Dentro de `creator`

- Pelo menos uma destas é **obrigatória**: `name` ou `alternateName`.

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `url` | Recomendada | Endereço da página | URL absoluta |
| `name` | **Pelo menos uma**, veja acima | Nome | Texto |
| `alternateName` | **Pelo menos uma**, veja acima | Outro nome pelo qual é conhecido | Texto |

:::

::: details Dentro de `author`

- Pelo menos uma destas é **obrigatória**: `name` ou `alternateName`.

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `url` | Recomendada | Endereço da página | URL absoluta |
| `name` | **Pelo menos uma**, veja acima | Nome | Texto |
| `alternateName` | **Pelo menos uma**, veja acima | Outro nome pelo qual é conhecido | Texto |

:::

::: details Dentro de `interactionStatistic`

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `interactionType` | Recomendada | O que é contado: curtidas, visualizações, seguidores | `Action` |
| `userInteractionCount` | Recomendada | O número | Número |

:::

::: details Dentro de `publication`, quando é `BroadcastEvent`

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `isLiveBroadcast` | **Obrigatória** | Se é, foi ou será ao vivo | Verdadeiro ou falso |
| `startDate` | **Obrigatória** | Quando começa | Data ISO 8601 com ano, mês e dia, como `2026-12-28` ou `2026-12-28T09:30:00-03:00` |
| `endDate` | Recomendada | Quando termina | Data ISO 8601 com ano, mês e dia, como `2026-12-28` ou `2026-12-28T09:30:00-03:00` |

:::

::: details Dentro de `hasPart`, quando é `Clip`

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `name` | **Obrigatória** | Nome | Texto |
| `startOffset` | **Obrigatória** | Segundo em que o trecho começa | Número |
| `url` | **Obrigatória** | Endereço da página | URL absoluta |
| `endOffset` | Recomendada | Segundo em que o trecho termina | Número |

:::

::: details Dentro de `potentialAction`, quando é `SeekToAction`

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `target` | **Obrigatória** | O endereço da ação | URL com `{seek_to_second_number}` no meio quando `target` não é um `EntryPoint` |
| `startOffset-input` | **Obrigatória** | Descreve o segundo que o Google envia | Só `required name=seek_to_second_number` |
| `target.urlTemplate` | Opcional | Endereço que a ação abre | URL com `{seek_to_second_number}` no meio quando `target` é um `EntryPoint` |

:::
