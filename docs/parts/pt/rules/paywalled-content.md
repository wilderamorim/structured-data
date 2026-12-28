Gerado das regras do perfil `paywalled-content`, que seguem [esta página do Google](https://developers.google.com/search/docs/appearance/structured-data/paywalled-content), conferida em 28/12/2026.

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `isAccessibleForFree` | **Obrigatória** | Se é gratuito para ler ou usar | Verdadeiro ou falso |
| `hasPart` | Recomendada | Os trechos atrás do paywall | `CreativeWork` |

::: details Dentro de `hasPart`, quando é `WebPageElement`

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `@type` | Recomendada | O tipo do schema.org | Nome de um tipo do schema.org |
| `isAccessibleForFree` | Recomendada | Se é gratuito para ler ou usar | Verdadeiro ou falso |
| `cssSelector` | Recomendada | Seletor CSS do trecho da página | Seletor de classe, como `.paywall` |

:::
