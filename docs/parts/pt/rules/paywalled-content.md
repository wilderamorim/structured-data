Gerado das regras do perfil `paywalled-content`, que seguem [esta página do Google](https://developers.google.com/search/docs/appearance/structured-data/paywalled-content), conferida em 28/12/2026.

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `isAccessibleForFree` | Se é gratuito para ler ou usar | **Obrigatória** |  |
| `hasPart` | Os trechos atrás do paywall | Recomendada |  |

::: details Dentro de `hasPart`, quando é `WebPageElement`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `@type` | O tipo do schema.org | Recomendada |  |
| `isAccessibleForFree` | Se é gratuito para ler ou usar | Recomendada |  |
| `cssSelector` | Seletor CSS do trecho da página | Recomendada | Seletor de classe, como `.paywall` |

:::
