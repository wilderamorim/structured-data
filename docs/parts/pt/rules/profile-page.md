Gerado das regras do perfil `profile-page`, que seguem [esta página do Google](https://developers.google.com/search/docs/appearance/structured-data/profile-page), conferida em 28/12/2026.

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `mainEntity` | A pessoa ou organização do perfil | **Obrigatória** |  |
| `dateCreated` | Quando foi criado | Recomendada | Data ISO 8601 completa |
| `dateModified` | Última alteração | Recomendada | Data ISO 8601 completa |

::: details Dentro de `mainEntity`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `agentInteractionStatistic` | O que a pessoa fez no site, como posts escritos | Recomendada |  |
| `alternateName` | Outro nome pelo qual é conhecido | Recomendada<br>**Obrigatória**: esta ou `name` |  |
| `description` | Texto sobre o item | Recomendada |  |
| `identifier` | Um código que identifica o item | Recomendada |  |
| `image` | Endereço da imagem, ou um nó de imagem | Recomendada | URL absoluta |
| `interactionStatistic` | Contadores, como curtidas e visualizações | Recomendada |  |
| `sameAs` | Outras páginas sobre a mesma coisa, como perfis | Recomendada | URL absoluta |
| `name` | Nome | **Obrigatória**: esta ou `alternateName` |  |

:::
