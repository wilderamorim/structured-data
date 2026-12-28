Gerado das regras do perfil `breadcrumb`, que seguem [esta página do Google](https://developers.google.com/search/docs/appearance/structured-data/breadcrumb), conferida em 28/12/2026.

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `itemListElement` | Os itens, em ordem | **Obrigatória** | Pelo menos 2 itens |
| `itemListElement.item` | A página ou coisa nesta posição | Opcional | URL absoluta |

::: details Dentro de `itemListElement`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `position` | Posição na lista, começando em 1 | **Obrigatória** |  |
| `item` | A página ou coisa nesta posição | **Obrigatória**, menos no último item |  |
| `name` | Texto do item | **Obrigatória**: esta ou `item.name` |  |
| `item.name` | Nome | **Obrigatória**: esta ou `name` |  |

:::
