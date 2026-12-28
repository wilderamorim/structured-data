Gerado das regras do perfil `job-posting`, que seguem [esta página do Google](https://developers.google.com/search/docs/appearance/structured-data/job-posting), conferida em 28/12/2026.

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `datePosted` | Quando a vaga foi publicada | **Obrigatória** | Data ISO 8601 completa |
| `description` | A descrição completa da vaga, em HTML | **Obrigatória** |  |
| `hiringOrganization` | A empresa que contrata | **Obrigatória** |  |
| `title` | O cargo | **Obrigatória** |  |
| `baseSalary` | Quanto o empregador paga | Recomendada |  |
| `directApply` | Se dá para se candidatar nesta página | Recomendada |  |
| `employmentType` | Integral, meio período, contrato e outros | Recomendada | Um destes: `FULL_TIME`, `PART_TIME`, `CONTRACTOR`, `TEMPORARY`, `INTERN`, `VOLUNTEER`, `PER_DIEM`, `OTHER` |
| `identifier` | O número da vaga na empresa | Recomendada |  |
| `validThrough` | Quando a vaga expira | Recomendada | Data ISO 8601 completa |
| `jobLocationType` | Marca a vaga totalmente remota | Opcional | Só `TELECOMMUTE` |
| `jobLocation` | Onde a pessoa trabalha | **Obrigatória** quando `jobLocationType` não é informada<br>**Obrigatória** quando `jobLocationType` é informada e `applicantLocationRequirements` não é um `Country` |  |
| `applicantLocationRequirements` | Onde pode morar quem se candidata à vaga remota | Recomendada quando `jobLocationType` é informada |  |
| `experienceRequirements` | Experiência pedida | **Obrigatória** quando `experienceInPlaceOfEducation` é `true` |  |
| `educationRequirements` | Escolaridade pedida | **Obrigatória** quando `experienceInPlaceOfEducation` é `true` |  |

::: details Dentro de `hiringOrganization`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `name` | Nome | **Obrigatória** |  |

:::

::: details Dentro de `jobLocation`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `address` | Endereço postal | **Obrigatória** |  |

:::

::: details Dentro de `jobLocation.address`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `addressCountry` | País | **Obrigatória** |  |
| `addressLocality` | Cidade | Recomendada |  |
| `addressRegion` | Estado ou região | Recomendada |  |
| `postalCode` | CEP | Recomendada |  |
| `streetAddress` | Rua e número | Recomendada |  |

:::

::: details Dentro de `applicantLocationRequirements`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `name` | Nome | **Obrigatória** |  |

:::

::: details Dentro de `baseSalary`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `currency` | Moeda | Recomendada |  |
| `value` | O valor | Recomendada |  |

:::

::: details Dentro de `baseSalary.value`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `unitText` | Período do pagamento: hora, mês, ano | Recomendada | Um destes: `HOUR`, `DAY`, `WEEK`, `MONTH`, `YEAR` |
| `value` | O valor | Recomendada: esta ou `minValue` | Número |
| `minValue` | Valor mínimo | Recomendada: esta ou `value` | Número |
| `maxValue` | Valor máximo | Opcional | Número |

:::

::: details Dentro de `educationRequirements`

Texto simples também é aceito. Quando é um nó:

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `credentialCategory` | Escolaridade pedida | Opcional | Um destes: `high school`, `associate degree`, `bachelor degree`, `professional certificate`, `postgraduate degree` |

:::

::: details Dentro de `experienceRequirements`

Texto simples também é aceito. Quando é um nó:

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `monthsOfExperience` | Meses de experiência | Opcional | Número |

:::
