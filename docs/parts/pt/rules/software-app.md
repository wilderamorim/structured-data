Gerado das regras do perfil `software-app`, que seguem [esta página do Google](https://developers.google.com/search/docs/appearance/structured-data/software-app), conferida em 28/12/2026.

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `name` | Nome | **Obrigatória** |  |
| `offers.price` | Preço | **Obrigatória** |  |
| `applicationCategory` | Categoria do aplicativo | Recomendada | Um destes: `GameApplication`, `SocialNetworkingApplication`, `TravelApplication`, `ShoppingApplication`, `SportsApplication`, `LifestyleApplication`, `BusinessApplication`, `DesignApplication`, `DeveloperApplication`, `DriverApplication`, `EducationalApplication`, `HealthApplication`, `FinanceApplication`, `SecurityApplication`, `BrowserApplication`, `CommunicationApplication`, `DesktopEnhancementApplication`, `EntertainmentApplication`, `MultimediaApplication`, `HomeApplication`, `UtilitiesApplication`, `ReferenceApplication` |
| `operatingSystem` | Sistemas em que o aplicativo roda | Recomendada |  |
| `aggregateRating` | Média das avaliações da página | **Obrigatória**: esta ou `review` |  |
| `review` | Avaliações exibidas na página | **Obrigatória**: esta ou `aggregateRating` |  |
| `@type` | O tipo do schema.org | Opcional | Precisa de um segundo tipo, como `MobileApplication` quando `@type` é só `VideoGame` |

::: details Dentro de `offers`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `price` | Preço | Opcional | Número |
| `priceCurrency` | Moeda do preço | Recomendada quando `price` é maior que `0` |  |

:::

::: details Dentro de `aggregateRating`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `ratingValue` | A nota | **Obrigatória** |  |
| `bestRating` | Nota máxima da escala, 5 quando não informada | Recomendada |  |
| `worstRating` | Nota mínima da escala, 1 quando não informada | Recomendada |  |
| `ratingCount` | Quantas notas existem | **Obrigatória**: esta ou `reviewCount` |  |
| `reviewCount` | Quantas avaliações escritas existem | **Obrigatória**: esta ou `ratingCount` |  |

:::

::: details Dentro de `review`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `author` | Quem escreveu | **Obrigatória** |  |
| `reviewRating` | A nota dada | **Obrigatória** |  |
| `datePublished` | Quando foi publicado | Recomendada | Data ISO 8601 completa |
| `author.name` | Nome | **Obrigatória** | Menos de 100 caracteres |
| `reviewRating.ratingValue` | A nota | **Obrigatória** |  |
| `reviewRating.bestRating` | Nota máxima da escala, 5 quando não informada | Recomendada |  |
| `reviewRating.worstRating` | Nota mínima da escala, 1 quando não informada | Recomendada |  |

:::
