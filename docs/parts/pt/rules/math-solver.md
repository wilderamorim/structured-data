Gerado das regras do perfil `math-solver`, que seguem [esta página do Google](https://developers.google.com/search/docs/appearance/structured-data/math-solvers), conferida em 28/12/2026.

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `learningResourceType` | Valor fixo para calculadoras de matemática | **Obrigatória** | Só `Math solver` |
| `potentialAction` | O que dá para fazer a partir daqui | **Obrigatória** |  |
| `url` | Endereço da página | **Obrigatória** | URL absoluta |
| `usageInfo` | Página com a política de privacidade | **Obrigatória** | URL absoluta |
| `inLanguage` | Idioma | Recomendada |  |

::: details Dentro de `potentialAction`, quando é `SolveMathAction`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `target` | O endereço da ação | **Obrigatória** | URL com `{math_expression_string}` no meio quando `target` não é um `EntryPoint` |
| `mathExpression-input` | Descreve a expressão que o Google envia | **Obrigatória** |  |
| `eduQuestionType` | Tipo de questão | Recomendada |  |

:::
