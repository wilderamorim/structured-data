Gerado das regras do perfil `quiz`, que seguem [esta página do Google](https://developers.google.com/search/docs/appearance/structured-data/education-qa), conferida em 28/12/2026.

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `hasPart` | **Obrigatória** | Os cartões | `CreativeWork` |
| `about.name` | Recomendada | Nome | Texto |
| `educationalAlignment` | Recomendada | Assunto e nível escolar | `AlignmentObject` |

::: details Dentro de `hasPart`, quando é `Question`

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `acceptedAnswer` | **Obrigatória** | A resposta certa ou aceita | Só um quando `eduQuestionType` é `flashcard` |
| `eduQuestionType` | **Obrigatória** | Tipo de questão | Só `Flashcard` |
| `text` | **Obrigatória** | O texto | Texto |
| `acceptedAnswer.@type` | Opcional | O tipo do schema.org | Só `Answer` |
| `acceptedAnswer.text` | **Obrigatória** | O texto | Texto |

:::

::: details Dentro de `educationalAlignment`

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `alignmentType` | Recomendada | Como os cartões se ligam ao assunto ou à série | Texto |
| `targetName` | Recomendada | Nome do assunto ou da série | Texto |

:::
