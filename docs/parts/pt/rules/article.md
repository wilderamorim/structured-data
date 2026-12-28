Gerado das regras do perfil `article`, que seguem [esta página do Google](https://developers.google.com/search/docs/appearance/structured-data/article), conferida em 28/12/2026.

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `author` | Quem escreveu | Recomendada |  |
| `dateModified` | Última alteração | Recomendada | Data ISO 8601 completa |
| `datePublished` | Quando foi publicado | Recomendada | Data ISO 8601 completa |
| `headline` | Título do texto | Recomendada |  |
| `image` | Endereço da imagem, ou um nó de imagem | Recomendada | URL absoluta |
| `author.sameAs` | Outras páginas sobre a mesma coisa, como perfis | Opcional | URL absoluta |

::: details Dentro de `author`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `name` | Nome | Recomendada |  |
| `url` | Endereço da página | Recomendada: esta ou `sameAs` | URL absoluta |
| `sameAs` | Outras páginas sobre a mesma coisa, como perfis | Recomendada: esta ou `url` | URL absoluta |

:::
