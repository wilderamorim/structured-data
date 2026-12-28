Gerado das regras do perfil `job-posting`, que seguem [esta página do Google](https://developers.google.com/search/docs/appearance/structured-data/job-posting), conferida em 28/12/2026.

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `datePosted` | **Obrigatória** | Quando a vaga foi publicada | Data ISO 8601 com ano, mês e dia, como `2026-12-28` ou `2026-12-28T09:30:00-03:00` |
| `description` | **Obrigatória** | A descrição completa da vaga, em HTML | Texto ou `TextObject` |
| `hiringOrganization` | **Obrigatória** | A empresa que contrata | `Organization` ou `Person` |
| `title` | **Obrigatória** | O cargo | Texto |
| `baseSalary` | Recomendada | Quanto o empregador paga | `MonetaryAmount`, número ou `PriceSpecification` |
| `directApply` | Recomendada | Se dá para se candidatar nesta página | Verdadeiro ou falso |
| `employmentType` | Recomendada | Integral, meio período, contrato e outros | Um destes: `FULL_TIME`, `PART_TIME`, `CONTRACTOR`, `TEMPORARY`, `INTERN`, `VOLUNTEER`, `PER_DIEM`, `OTHER` |
| `identifier` | Recomendada | O número da vaga na empresa | `PropertyValue`, texto ou URL |
| `validThrough` | Recomendada | Quando a vaga expira | Data ISO 8601 com ano, mês e dia, como `2026-12-28` ou `2026-12-28T09:30:00-03:00` |
| `jobLocationType` | Opcional | Marca a vaga totalmente remota | Só `TELECOMMUTE` |
| `jobLocation` | **Obrigatória** quando `jobLocationType` não é informada<br>**Obrigatória** quando `jobLocationType` é informada e `applicantLocationRequirements` não é um `Country` | Onde a pessoa trabalha | `Place` |
| `applicantLocationRequirements` | Recomendada quando `jobLocationType` é informada | Onde pode morar quem se candidata à vaga remota | `AdministrativeArea` |
| `experienceRequirements` | **Obrigatória** quando `experienceInPlaceOfEducation` é `true` | Experiência pedida | `OccupationalExperienceRequirements` ou texto |
| `educationRequirements` | **Obrigatória** quando `experienceInPlaceOfEducation` é `true` | Escolaridade pedida | `EducationalOccupationalCredential` ou texto |

::: details Dentro de `hiringOrganization`

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `name` | **Obrigatória** | Nome | Texto |

:::

::: details Dentro de `jobLocation`

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `address` | **Obrigatória** | Endereço postal | `PostalAddress` ou texto |

:::

::: details Dentro de `jobLocation.address`

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `addressCountry` | **Obrigatória** | País | `Country` ou texto |
| `addressLocality` | Recomendada | Cidade | Texto |
| `addressRegion` | Recomendada | Estado ou região | `AdministrativeArea` ou texto |
| `postalCode` | Recomendada | CEP | Texto |
| `streetAddress` | Recomendada | Rua e número | Texto |

:::

::: details Dentro de `applicantLocationRequirements`

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `name` | **Obrigatória** | Nome | Texto |

:::

::: details Dentro de `baseSalary`

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `currency` | Recomendada | Moeda | Texto |
| `value` | Recomendada | O valor | Verdadeiro ou falso, número, `QualitativeValue`, `StructuredValue` ou texto |

:::

::: details Dentro de `baseSalary.value`

- Pelo menos uma destas é recomendada: `value` ou `minValue`.

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `unitText` | Recomendada | Período do pagamento: hora, mês, ano | Um destes: `HOUR`, `DAY`, `WEEK`, `MONTH`, `YEAR` |
| `value` | Pelo menos uma recomendada, veja acima | O valor | Número |
| `minValue` | Pelo menos uma recomendada, veja acima | Valor mínimo | Número |
| `maxValue` | Opcional | Valor máximo | Número |

:::

::: details Dentro de `educationRequirements`

Texto simples também é aceito. Quando é um nó:

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `credentialCategory` | Opcional | Escolaridade pedida | Um destes: `high school`, `associate degree`, `bachelor degree`, `professional certificate`, `postgraduate degree` |

:::

::: details Dentro de `experienceRequirements`

Texto simples também é aceito. Quando é um nó:

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `monthsOfExperience` | Opcional | Meses de experiência | Número |

:::
