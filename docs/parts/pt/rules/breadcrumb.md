Gerado das regras do perfil `breadcrumb`, que seguem [esta página do Google](https://developers.google.com/search/docs/appearance/structured-data/breadcrumb), conferida em 28/12/2026.

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `itemListElement` | **Obrigatória** | Os itens, em ordem | Pelo menos 2 itens |
| `itemListElement.item` | Opcional | A página ou coisa nesta posição | URL absoluta |

::: details Dentro de `itemListElement`

- Pelo menos uma destas é **obrigatória**: `name` ou `item.name`.

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `position` | **Obrigatória** | Posição na lista, começando em 1 | Número inteiro ou texto |
| `item` | **Obrigatória**, menos no último item | A página ou coisa nesta posição | `Thing` |
| `name` | **Pelo menos uma**, veja acima | Texto do item | Texto |
| `item.name` | **Pelo menos uma**, veja acima | Nome | Texto |

:::
