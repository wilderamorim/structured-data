Gerado das regras do perfil `math-solver`, que seguem [esta página do Google](https://developers.google.com/search/docs/appearance/structured-data/math-solvers), conferida em 28/12/2026.

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `learningResourceType` | **Obrigatória** | Valor fixo para calculadoras de matemática | Só `Math solver` |
| `potentialAction` | **Obrigatória** | O que dá para fazer a partir daqui | `Action` |
| `url` | **Obrigatória** | Endereço da página | URL absoluta |
| `usageInfo` | **Obrigatória** | Página com a política de privacidade | URL absoluta |
| `inLanguage` | Recomendada | Idioma | `Language` ou texto |

::: details Dentro de `potentialAction`, quando é `SolveMathAction`

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `target` | **Obrigatória** | O endereço da ação | URL com `{math_expression_string}` no meio quando `target` não é um `EntryPoint` |
| `mathExpression-input` | **Obrigatória** | Descreve a expressão que o Google envia | Texto |
| `eduQuestionType` | Recomendada | Tipo de questão | Texto |

:::
