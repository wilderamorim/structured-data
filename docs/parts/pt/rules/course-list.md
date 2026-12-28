Gerado das regras do perfil `course-list`, que seguem [esta página do Google](https://developers.google.com/search/docs/appearance/structured-data/course), conferida em 28/12/2026.

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `itemListElement` | Os itens, em ordem | **Obrigatória** | Pelo menos 3 itens |

::: details Dentro de `itemListElement`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `position` | Posição na lista, começando em 1 | **Obrigatória** | Número |
| `url` | Endereço da página | **Obrigatória**: esta ou `item` | URL absoluta |
| `item` | A página ou coisa nesta posição | **Obrigatória**: esta ou `url` |  |
| `item.@type` | O tipo do schema.org | Opcional | Só `Course` quando `item` não é um `Course` |

:::

::: details Dentro de `itemListElement.item`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `name` | Nome | **Obrigatória** |  |
| `url` | Endereço da página | **Obrigatória** | URL absoluta |

:::

::: details Dentro de `itemListElement.item`, quando é `Course`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `description` | Texto sobre o item | **Obrigatória** |  |
| `name` | Nome | **Obrigatória** |  |
| `provider` | Quem oferece o curso | Recomendada | Texto simples também é aceito |
| `provider.name` | Nome | Recomendada |  |

:::
