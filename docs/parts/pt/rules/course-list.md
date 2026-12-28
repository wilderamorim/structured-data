Gerado das regras do perfil `course-list`, que seguem [esta página do Google](https://developers.google.com/search/docs/appearance/structured-data/course), conferida em 28/12/2026.

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `itemListElement` | **Obrigatória** | Os itens, em ordem | Pelo menos 3 itens |
| `itemListElement.url` | Opcional | Endereço da página | URL absoluta<br>Sem valores repetidos |
| `itemListElement.item.url` | Opcional | Endereço da página | URL absoluta<br>Sem valores repetidos |

::: details Dentro de `itemListElement`

- Pelo menos uma destas é **obrigatória**: `url` ou `item`.

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `position` | **Obrigatória** | Posição na lista, começando em 1 | Número inteiro, zero ou mais<br>Maior que 0 |
| `url` | **Pelo menos uma**, veja acima | Endereço da página | URL absoluta |
| `item` | **Pelo menos uma**, veja acima | A página ou coisa nesta posição | `Thing` |
| `item.@type` | Opcional | O tipo do schema.org | Só `Course` |

:::

::: details Dentro de `itemListElement.item`

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `name` | **Obrigatória** | Nome | Texto |
| `url` | **Obrigatória** | Endereço da página | URL absoluta |

:::

::: details Dentro de `itemListElement.item`, quando é `Course`

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `description` | **Obrigatória** | Texto sobre o item | Texto ou `TextObject` |
| `name` | **Obrigatória** | Nome | Texto |
| `provider` | Recomendada | Quem oferece o curso | Texto simples também é aceito |
| `provider.name` | Recomendada | Nome | Texto |

:::
