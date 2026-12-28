Gerado das regras do perfil `event`, que seguem [esta página do Google](https://developers.google.com/search/docs/appearance/structured-data/event), conferida em 28/12/2026.

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `location` | Onde acontece | **Obrigatória** |  |
| `location.address` | Endereço postal | **Obrigatória** |  |
| `name` | Nome | **Obrigatória** |  |
| `startDate` | Quando começa | **Obrigatória** | Data ISO 8601 completa |
| `description` | Texto sobre o item | Recomendada |  |
| `endDate` | Quando termina | Recomendada | Data ISO 8601 completa |
| `eventStatus` | Agendado, adiado, cancelado ou remarcado | Recomendada<br>**Obrigatória** quando `previousStartDate` é informada | Um destes: `EventCancelled`, `EventPostponed`, `EventRescheduled`, `EventScheduled`<br>Só `EventRescheduled` quando `previousStartDate` é informada |
| `image` | Endereço da imagem, ou um nó de imagem | Recomendada | URL absoluta |
| `location.name` | Nome | Recomendada |  |
| `offers` | Ingressos | Recomendada |  |
| `organizer` | Quem organiza | Recomendada |  |
| `performer` | Quem se apresenta | Recomendada |  |
| `previousStartDate` | A data antiga do evento remarcado | Opcional | Data ISO 8601 completa |

::: details Dentro de `offers`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `price` | Preço | Recomendada | Número |
| `priceCurrency` | Moeda do preço | Recomendada |  |
| `url` | Endereço da página | Recomendada | URL absoluta |
| `availability` | Se pode ser comprado agora | Recomendada: esta ou `validFrom` | Um destes: `InStock`, `SoldOut`, `PreOrder` |
| `validFrom` | Primeiro dia de validade | Recomendada: esta ou `availability` | Data ISO 8601 completa |

:::

::: details Dentro de `organizer`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `name` | Nome | Recomendada |  |
| `url` | Endereço da página | Recomendada | URL absoluta |

:::

::: details Dentro de `performer`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `name` | Nome | Recomendada |  |

:::
