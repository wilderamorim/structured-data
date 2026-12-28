Gerado das regras do perfil `image-metadata`, que seguem [esta página do Google](https://developers.google.com/search/docs/appearance/structured-data/image-license-metadata), conferida em 28/12/2026.

- Pelo menos uma destas é **obrigatória**: `contentUrl` ou `url`.
- Pelo menos uma destas é **obrigatória**: `creator`, `creditText`, `copyrightNotice` ou `license`.

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `acquireLicensePage` | Recomendada | Página onde se consegue a licença | URL absoluta |
| `creator` | Recomendada<br>**Pelo menos uma**, veja acima | Quem criou | `Organization` ou `Person` |
| `creditText` | Recomendada<br>**Pelo menos uma**, veja acima | A quem dar o crédito | Texto |
| `copyrightNotice` | Recomendada<br>**Pelo menos uma**, veja acima | Texto de direitos autorais | Texto |
| `license` | Recomendada<br>**Pelo menos uma**, veja acima | Página com a licença | URL absoluta |
| `contentUrl` | **Pelo menos uma**, veja acima | Endereço do próprio arquivo | URL absoluta |
| `url` | **Pelo menos uma**, veja acima | Endereço da página | URL absoluta |

::: details Dentro de `creator`

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `name` | Recomendada | Nome | Texto |

:::
