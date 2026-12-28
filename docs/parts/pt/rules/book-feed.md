Gerado das regras do perfil `book-feed`, que seguem [esta página do Google](https://developers.google.com/search/docs/appearance/structured-data/book), conferida em 28/12/2026.

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `dataFeedElement` | **Obrigatória** | Os livros ou bibliotecas do feed | `DataFeedItem`, texto ou `Thing` |
| `dateModified` | **Obrigatória** | Última alteração | Data ISO 8601 com ano, mês e dia, como `2026-12-28` ou `2026-12-28T09:30:00-03:00` |

::: details Dentro de `dataFeedElement`, quando é `Book`

- Pelo menos uma destas é **obrigatória**: `workExample.isbn` ou `workExample.identifier`.

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `@id` | **Obrigatória** | Identificador permanente do item, uma URL no seu domínio | URL |
| `author` | **Obrigatória** | Quem escreveu | `Organization` ou `Person` |
| `name` | **Obrigatória** | Nome | Texto |
| `url` | **Obrigatória** | Endereço da página | URL absoluta |
| `workExample` | **Obrigatória** | As edições do livro | `CreativeWork` |
| `sameAs` | Recomendada | Outras páginas sobre a mesma coisa, como perfis | URL absoluta |
| `author.@type` | **Obrigatória** | O tipo do schema.org | Nome de um tipo do schema.org |
| `author.name` | **Obrigatória** | Nome | Texto |
| `author.sameAs` | Recomendada | Outras páginas sobre a mesma coisa, como perfis | URL absoluta |
| `workExample.@id` | **Obrigatória** | Identificador permanente do item, uma URL no seu domínio | URL |
| `workExample.bookFormat` | **Obrigatória** | Brochura, e-book e outros | Um destes: `AudiobookFormat`, `EBook`, `Hardcover`, `Paperback` |
| `workExample.inLanguage` | **Obrigatória** | Idioma | Código do idioma com duas letras, como `pt` |
| `workExample.potentialAction` | **Obrigatória** | O que dá para fazer a partir daqui | `Action` |
| `workExample.isbn` | **Pelo menos uma**, veja acima | ISBN | ISBN de 13 dígitos |
| `workExample.identifier` | **Pelo menos uma**, veja acima | Um código que identifica o item | `PropertyValue`, texto ou URL |
| `workExample.url` | Opcional | Endereço da página | URL absoluta |
| `workExample.sameAs` | Opcional | Outras páginas sobre a mesma coisa, como perfis | URL absoluta |
| `workExample.identifier.propertyID` | **Obrigatória** | Tipo do identificador | Um destes: `OCLC_NUMBER`, `LCCN`, `JP_E-CODE` |
| `workExample.identifier.value` | **Obrigatória** | O valor | Verdadeiro ou falso, número, `QualitativeValue`, `StructuredValue` ou texto |

:::

Dentro de `dataFeedElement.workExample.author`: as mesmas regras de `dataFeedElement.author`.

::: details Dentro de `dataFeedElement.workExample.potentialAction`, quando é `ReadAction`

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `target` | **Obrigatória** | O endereço da ação | `EntryPoint` ou URL |
| `expectsAcceptanceOf` | **Obrigatória** | A oferta por trás da ação | `Offer` |
| `target.urlTemplate` | **Obrigatória** | Endereço que a ação abre | URL absoluta |
| `target.actionPlatform` | **Obrigatória** | Plataformas em que o endereço funciona | Um destes: `DesktopWebPlatform`, `AndroidPlatform`, `IOSPlatform` |
| `expectsAcceptanceOf.category` | **Obrigatória** | Como o leitor consegue o livro | Um destes: `nologinrequired`, `free`, `subscription`, `rental`, `purchase` |
| `expectsAcceptanceOf.eligibleRegion` | **Obrigatória** | Países em que a oferta vale | `GeoShape`, `Place` ou texto |
| `expectsAcceptanceOf.availabilityStarts` | Recomendada | Quando passa a estar disponível | Data ISO 8601, como `2026-12-28` |
| `expectsAcceptanceOf.availabilityEnds` | Recomendada | Quando deixa de estar disponível | Data ISO 8601, como `2026-12-28` |
| `expectsAcceptanceOf.price` | **Obrigatória** quando `category` é `purchase` ou `rental` | Preço | Número |
| `expectsAcceptanceOf.priceCurrency` | Recomendada quando `category` é `purchase` ou `rental` | Moeda do preço | Texto |
| `expectsAcceptanceOf.eligibleRegion.name` | **Obrigatória** | Nome | Texto |

:::

::: details Dentro de `dataFeedElement.workExample.potentialAction`, quando é `BorrowAction`

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `target` | **Obrigatória** | O endereço da ação | `EntryPoint` ou URL |
| `lender` | **Obrigatória** | A biblioteca que empresta | `Organization` ou `Person` |
| `target.urlTemplate` | **Obrigatória** | Endereço que a ação abre | URL absoluta |
| `target.actionPlatform` | **Obrigatória** | Plataformas em que o endereço funciona | Um destes: `DesktopWebPlatform`, `AndroidPlatform`, `IOSPlatform` |
| `lender.@id` | **Obrigatória** | Identificador permanente do item, uma URL no seu domínio | URL |

:::

::: details Dentro de `dataFeedElement`, quando é `LibrarySystem`

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `@id` | **Obrigatória** | Identificador permanente do item, uma URL no seu domínio | URL |
| `additionalProperty` | **Obrigatória** | O tipo de biblioteca | `PropertyValue` |
| `member` | **Obrigatória** | As unidades do sistema de bibliotecas | `Organization` ou `Person` |
| `name` | **Obrigatória** | Nome | Texto |
| `url` | **Obrigatória** | Endereço da página | URL absoluta |
| `additionalProperty.name` | **Obrigatória** | Nome | Só `librarytype` |
| `additionalProperty.value` | **Obrigatória** | O valor | Um destes: `public`, `academic`, `corporate`, `government`, `school`, `special` |
| `member.@id` | **Obrigatória** | Identificador permanente do item, uma URL no seu domínio | URL |
| `member.name` | **Obrigatória** | Nome | Texto |
| `member.location` | **Obrigatória** | Endereço da unidade | `Place`, `PostalAddress`, texto ou `VirtualLocation` |
| `member.location.addressCountry` | **Obrigatória** | País | `Country` ou texto |
| `member.location.streetAddress` | Recomendada | Rua e número | Texto |
| `member.location.addressLocality` | Recomendada | Cidade | Texto |
| `member.location.addressRegion` | Recomendada | Estado ou região | `AdministrativeArea` ou texto |
| `member.location.postalCode` | Recomendada | CEP | Texto |

:::
