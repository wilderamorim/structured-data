Gerado das regras do perfil `faq-page`, que seguem [esta página do Google](https://developers.google.com/search/docs/appearance/structured-data/faqpage), conferida em 28/12/2026.

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `mainEntity` | **Obrigatória** | As perguntas | `Thing` |

::: details Dentro de `mainEntity`, quando é `Question`

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `name` | **Obrigatória** | A pergunta | Texto |
| `acceptedAnswer` | **Obrigatória** | A resposta certa ou aceita | `Answer` ou `ItemList` |
| `acceptedAnswer.text` | **Obrigatória** | O texto | Texto |

:::
