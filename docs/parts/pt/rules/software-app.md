Gerado das regras do perfil `software-app`, que seguem [esta página do Google](https://developers.google.com/search/docs/appearance/structured-data/software-app), conferida em 28/12/2026.

- Pelo menos uma destas é **obrigatória**: `aggregateRating` ou `review`.

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `name` | **Obrigatória** | Nome | Texto |
| `offers.price` | **Obrigatória** | Preço | Número ou texto |
| `applicationCategory` | Recomendada | Categoria do aplicativo | Um destes: `GameApplication`, `SocialNetworkingApplication`, `TravelApplication`, `ShoppingApplication`, `SportsApplication`, `LifestyleApplication`, `BusinessApplication`, `DesignApplication`, `DeveloperApplication`, `DriverApplication`, `EducationalApplication`, `HealthApplication`, `FinanceApplication`, `SecurityApplication`, `BrowserApplication`, `CommunicationApplication`, `DesktopEnhancementApplication`, `EntertainmentApplication`, `MultimediaApplication`, `HomeApplication`, `UtilitiesApplication`, `ReferenceApplication` |
| `operatingSystem` | Recomendada | Sistemas em que o aplicativo roda | `OperatingSystem` ou texto |
| `aggregateRating` | **Pelo menos uma**, veja acima | Média das avaliações da página | `AggregateRating` |
| `review` | **Pelo menos uma**, veja acima | Avaliações exibidas na página | `Review` |
| `@type` | Opcional | O tipo do schema.org | Precisa de um segundo tipo, como `MobileApplication` quando `@type` é só `VideoGame` |

::: details Dentro de `offers`

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `price` | Opcional | Preço | Número |
| `priceCurrency` | Recomendada quando `price` é maior que `0` | Moeda do preço | Texto |

:::

::: details Dentro de `aggregateRating`

- Pelo menos uma destas é **obrigatória**: `ratingCount` ou `reviewCount`.

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `ratingValue` | **Obrigatória** | A nota | Número ou texto |
| `bestRating` | Recomendada | Nota máxima da escala, 5 quando não informada | Número ou texto |
| `worstRating` | Recomendada | Nota mínima da escala, 1 quando não informada | Número ou texto |
| `ratingCount` | **Pelo menos uma**, veja acima | Quantas notas existem | Número inteiro |
| `reviewCount` | **Pelo menos uma**, veja acima | Quantas avaliações escritas existem | Número inteiro |

:::

::: details Dentro de `review`

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `author` | **Obrigatória** | Quem escreveu | `Organization` ou `Person` |
| `reviewRating` | **Obrigatória** | A nota dada | `Rating` |
| `datePublished` | Recomendada | Quando foi publicado | Data ISO 8601 com ano, mês e dia, como `2026-12-28` ou `2026-12-28T09:30:00-03:00` |
| `author.name` | **Obrigatória** | Nome | Menos de 100 caracteres |
| `reviewRating.ratingValue` | **Obrigatória** | A nota | Número ou texto |
| `reviewRating.bestRating` | Recomendada | Nota máxima da escala, 5 quando não informada | Número ou texto |
| `reviewRating.worstRating` | Recomendada | Nota mínima da escala, 1 quando não informada | Número ou texto |

:::
