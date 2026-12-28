Gerado das regras do perfil `article`, que seguem [esta página do Google](https://developers.google.com/search/docs/appearance/structured-data/article), conferida em 28/12/2026.

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `author` | Recomendada | Quem escreveu | `Organization` ou `Person` |
| `dateModified` | Recomendada | Última alteração | Data ISO 8601 com ano, mês e dia, como `2026-12-28` ou `2026-12-28T09:30:00-03:00` |
| `datePublished` | Recomendada | Quando foi publicado | Data ISO 8601 com ano, mês e dia, como `2026-12-28` ou `2026-12-28T09:30:00-03:00` |
| `headline` | Recomendada | Título do texto | Texto |
| `image` | Recomendada | Endereço da imagem, ou um nó de imagem | URL absoluta |
| `author.sameAs` | Opcional | Outras páginas sobre a mesma coisa, como perfis | URL absoluta |

::: details Dentro de `author`

- Pelo menos uma destas é recomendada: `url` ou `sameAs`.

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `name` | Recomendada | Nome | Texto |
| `url` | Pelo menos uma recomendada, veja acima | Endereço da página | URL absoluta |
| `sameAs` | Pelo menos uma recomendada, veja acima | Outras páginas sobre a mesma coisa, como perfis | URL absoluta |

:::
