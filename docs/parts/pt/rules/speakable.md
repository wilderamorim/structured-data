Gerado das regras do perfil `speakable`, que seguem [esta página do Google](https://developers.google.com/search/docs/appearance/structured-data/speakable), conferida em 28/12/2026.

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `speakable` | Os trechos para leitura em voz alta | **Obrigatória** |  |

::: details Dentro de `speakable`, quando é `SpeakableSpecification`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `cssSelector` | Seletor CSS do trecho da página | **Obrigatória**: esta ou `xPath` |  |
| `xPath` | XPath do trecho da página | **Obrigatória**: esta ou `cssSelector`<br>**Não permitida** quando `cssSelector` é informada |  |

:::
