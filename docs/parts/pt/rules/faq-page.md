Gerado das regras do perfil `faq-page`, que seguem [esta página do Google](https://developers.google.com/search/docs/appearance/structured-data/faqpage), conferida em 28/12/2026.

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `mainEntity` | As perguntas | **Obrigatória** |  |

::: details Dentro de `mainEntity`, quando é `Question`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `name` | A pergunta | **Obrigatória** |  |
| `acceptedAnswer` | A resposta certa ou aceita | **Obrigatória** |  |
| `acceptedAnswer.text` | O texto | **Obrigatória** |  |

:::
