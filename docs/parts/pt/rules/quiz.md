Gerado das regras do perfil `quiz`, que seguem [esta página do Google](https://developers.google.com/search/docs/appearance/structured-data/education-qa), conferida em 28/12/2026.

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `hasPart` | Os cartões | **Obrigatória** |  |
| `about.name` | Nome | Recomendada |  |
| `educationalAlignment` | Assunto e nível escolar | Recomendada |  |

::: details Dentro de `hasPart`, quando é `Question`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `acceptedAnswer` | A resposta certa ou aceita | **Obrigatória** |  |
| `eduQuestionType` | Tipo de questão | **Obrigatória** | Só `Flashcard` |
| `text` | O texto | **Obrigatória** |  |
| `acceptedAnswer.text` | O texto | **Obrigatória** |  |

:::

::: details Dentro de `educationalAlignment`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `alignmentType` | Como os cartões se ligam ao assunto ou à série | Recomendada |  |
| `targetName` | Nome do assunto ou da série | Recomendada |  |

:::
