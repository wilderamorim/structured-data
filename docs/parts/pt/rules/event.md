Gerado das regras do perfil `event`, que seguem [esta página do Google](https://developers.google.com/search/docs/appearance/structured-data/event), conferida em 28/12/2026.

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `location` | **Obrigatória** | Onde acontece | `Place`, `PostalAddress`, texto ou `VirtualLocation` |
| `location.address` | **Obrigatória** | Endereço postal | `PostalAddress` ou texto |
| `name` | **Obrigatória** | Nome | Texto |
| `startDate` | **Obrigatória** | Quando começa | Data ISO 8601 com ano, mês e dia, como `2026-12-28` ou `2026-12-28T09:30:00-03:00` |
| `description` | Recomendada | Texto sobre o item | Texto ou `TextObject` |
| `endDate` | Recomendada | Quando termina | Data ISO 8601 com ano, mês e dia, como `2026-12-28` ou `2026-12-28T09:30:00-03:00` |
| `eventStatus` | Recomendada<br>**Obrigatória** quando `previousStartDate` é informada | Agendado, adiado, cancelado ou remarcado | Um destes: `EventCancelled`, `EventPostponed`, `EventRescheduled`, `EventScheduled`<br>Só `EventRescheduled` quando `previousStartDate` é informada |
| `image` | Recomendada | Endereço da imagem, ou um nó de imagem | URL absoluta |
| `location.name` | Recomendada | Nome | Texto |
| `offers` | Recomendada | Ingressos | `Demand` ou `Offer` |
| `organizer` | Recomendada | Quem organiza | `Organization` ou `Person` |
| `performer` | Recomendada | Quem se apresenta | `Organization` ou `Person` |
| `previousStartDate` | Opcional | A data antiga do evento remarcado | Data ISO 8601 com ano, mês e dia, como `2026-12-28` ou `2026-12-28T09:30:00-03:00` |

::: details Dentro de `offers`

- Pelo menos uma destas é recomendada: `availability` ou `validFrom`.

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `price` | Recomendada | Preço | Número |
| `priceCurrency` | Recomendada | Moeda do preço | Texto |
| `url` | Recomendada | Endereço da página | URL absoluta |
| `availability` | Pelo menos uma recomendada, veja acima | Se pode ser comprado agora | Um destes: `InStock`, `SoldOut`, `PreOrder` |
| `validFrom` | Pelo menos uma recomendada, veja acima | Primeiro dia de validade | Data ISO 8601 com ano, mês e dia, como `2026-12-28` ou `2026-12-28T09:30:00-03:00` |

:::

::: details Dentro de `organizer`

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `name` | Recomendada | Nome | Texto |
| `url` | Recomendada | Endereço da página | URL absoluta |

:::

::: details Dentro de `performer`

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `name` | Recomendada | Nome | Texto |

:::
