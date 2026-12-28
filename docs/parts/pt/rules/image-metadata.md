Gerado das regras do perfil `image-metadata`, que seguem [esta página do Google](https://developers.google.com/search/docs/appearance/structured-data/image-license-metadata), conferida em 28/12/2026.

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `acquireLicensePage` | Página onde se consegue a licença | Recomendada | URL absoluta |
| `creator` | Quem criou | Recomendada<br>**Obrigatória**: esta ou `creditText`, `copyrightNotice`, `license` |  |
| `creditText` | A quem dar o crédito | Recomendada<br>**Obrigatória**: esta ou `creator`, `copyrightNotice`, `license` |  |
| `copyrightNotice` | Texto de direitos autorais | Recomendada<br>**Obrigatória**: esta ou `creator`, `creditText`, `license` |  |
| `license` | Página com a licença | Recomendada<br>**Obrigatória**: esta ou `creator`, `creditText`, `copyrightNotice` | URL absoluta |
| `contentUrl` | Endereço do próprio arquivo | **Obrigatória**: esta ou `url` | URL absoluta |
| `url` | Endereço da página | **Obrigatória**: esta ou `contentUrl` | URL absoluta |

::: details Dentro de `creator`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `name` | Nome | Recomendada |  |

:::
