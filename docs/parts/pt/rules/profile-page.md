Gerado das regras do perfil `profile-page`, que seguem [esta página do Google](https://developers.google.com/search/docs/appearance/structured-data/profile-page), conferida em 28/12/2026.

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `mainEntity` | **Obrigatória** | A pessoa ou organização do perfil | `Thing` |
| `dateCreated` | Recomendada | Quando foi criado | Data ISO 8601 com ano, mês e dia, como `2026-12-28` ou `2026-12-28T09:30:00-03:00` |
| `dateModified` | Recomendada | Última alteração | Data ISO 8601 com ano, mês e dia, como `2026-12-28` ou `2026-12-28T09:30:00-03:00` |
| `mainEntity.@type` | Opcional | O tipo do schema.org | Um destes: `Person`, `Organization` |

::: details Dentro de `mainEntity`

- Pelo menos uma destas é **obrigatória**: `name` ou `alternateName`.

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `agentInteractionStatistic` | Recomendada | O que a pessoa fez no site, como posts escritos | `InteractionCounter` |
| `alternateName` | Recomendada<br>**Pelo menos uma**, veja acima | Outro nome pelo qual é conhecido | Texto |
| `description` | Recomendada | Texto sobre o item | Texto ou `TextObject` |
| `identifier` | Recomendada | Um código que identifica o item | `PropertyValue`, texto ou URL |
| `image` | Recomendada | Endereço da imagem, ou um nó de imagem | URL absoluta |
| `interactionStatistic` | Recomendada | Contadores, como curtidas e visualizações | `InteractionCounter` |
| `sameAs` | Recomendada | Outras páginas sobre a mesma coisa, como perfis | URL absoluta |
| `name` | **Pelo menos uma**, veja acima | Nome | Texto |

:::
