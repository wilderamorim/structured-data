Gerado das regras do perfil `dataset`, que seguem [esta página do Google](https://developers.google.com/search/docs/appearance/structured-data/dataset), conferida em 28/12/2026.

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `description` | **Obrigatória** | Texto sobre o item | De 50 a 5000 caracteres |
| `name` | **Obrigatória** | Nome | Texto |
| `creator` | Recomendada | Quem criou | `Organization` ou `Person` |
| `identifier` | Recomendada | Um código que identifica o item | `PropertyValue`, texto ou URL |
| `isAccessibleForFree` | Recomendada | Se é gratuito para ler ou usar | Verdadeiro ou falso |
| `keywords` | Recomendada | Palavras-chave | `DefinedTerm`, texto ou URL |
| `license` | Recomendada | Página com a licença | URL absoluta |

::: details Dentro de `creator`

Texto simples também é aceito. Quando é um nó:

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `name` | Recomendada | Nome | Texto |

:::

::: details Dentro de `funder`

Texto simples também é aceito. Quando é um nó:

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `name` | Recomendada | Nome | Texto |

:::

::: details Dentro de `hasPart`, quando é `Dataset`

Texto simples também é aceito. Quando é um nó:

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `name` | **Obrigatória** | Nome | Texto |
| `description` | **Obrigatória** | Texto sobre o item | De 50 a 5000 caracteres |

:::

::: details Dentro de `isPartOf`, quando é `Dataset`

Texto simples também é aceito. Quando é um nó:

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `name` | **Obrigatória** | Nome | Texto |
| `description` | **Obrigatória** | Texto sobre o item | De 50 a 5000 caracteres |

:::

::: details Dentro de `distribution`, quando é `DataDownload`

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `contentUrl` | **Obrigatória** | Endereço do próprio arquivo | URL absoluta |
| `encodingFormat` | Recomendada | Formato do arquivo, como CSV | Texto ou URL |

:::
