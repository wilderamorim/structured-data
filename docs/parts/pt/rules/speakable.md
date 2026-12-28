Gerado das regras do perfil `speakable`, que seguem [esta página do Google](https://developers.google.com/search/docs/appearance/structured-data/speakable), conferida em 28/12/2026.

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `speakable` | **Obrigatória** | Os trechos para leitura em voz alta | `SpeakableSpecification` ou URL |

::: details Dentro de `speakable`, quando é `SpeakableSpecification`

- Pelo menos uma destas é **obrigatória**: `cssSelector` ou `xPath`.

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `cssSelector` | **Pelo menos uma**, veja acima | Seletor CSS do trecho da página | `CssSelectorType` |
| `xPath` | **Pelo menos uma**, veja acima<br>**Não permitida** quando `cssSelector` é informada | XPath do trecho da página | Texto |

:::
