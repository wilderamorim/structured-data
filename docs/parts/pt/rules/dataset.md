Gerado das regras do perfil `dataset`, que seguem [esta página do Google](https://developers.google.com/search/docs/appearance/structured-data/dataset), conferida em 28/12/2026.

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `description` | Texto sobre o item | **Obrigatória** | De 50 a 5000 caracteres |
| `name` | Nome | **Obrigatória** |  |
| `creator` | Quem criou | Recomendada |  |
| `identifier` | Um código que identifica o item | Recomendada |  |
| `isAccessibleForFree` | Se é gratuito para ler ou usar | Recomendada |  |
| `keywords` | Palavras-chave | Recomendada |  |
| `license` | Página com a licença | Recomendada | URL absoluta |

::: details Dentro de `creator`

Texto simples também é aceito. Quando é um nó:

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `name` | Nome | Recomendada |  |

:::

::: details Dentro de `funder`

Texto simples também é aceito. Quando é um nó:

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `name` | Nome | Recomendada |  |

:::

::: details Dentro de `hasPart`, quando é `Dataset`

Texto simples também é aceito. Quando é um nó:

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `name` | Nome | **Obrigatória** |  |
| `description` | Texto sobre o item | **Obrigatória** | De 50 a 5000 caracteres |

:::

::: details Dentro de `isPartOf`, quando é `Dataset`

Texto simples também é aceito. Quando é um nó:

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `name` | Nome | **Obrigatória** |  |
| `description` | Texto sobre o item | **Obrigatória** | De 50 a 5000 caracteres |

:::

::: details Dentro de `distribution`, quando é `DataDownload`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `contentUrl` | Endereço do próprio arquivo | **Obrigatória** | URL absoluta |
| `encodingFormat` | Formato do arquivo, como CSV | Recomendada |  |

:::
