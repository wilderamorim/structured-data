Gerado das regras do perfil `course`, que seguem [esta página do Google](https://developers.google.com/search/docs/appearance/structured-data/course), conferida em 28/12/2026.

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `description` | **Obrigatória** | Texto sobre o item | Texto ou `TextObject` |
| `name` | **Obrigatória** | Nome | Texto |
| `provider` | Recomendada | Quem oferece o curso | `Organization` ou `Person` |

::: details Dentro de `provider`

Texto simples também é aceito. Quando é um nó:

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `name` | Recomendada | Nome | Texto |

:::
