Gerado das regras do perfil `book-feed`, que seguem [esta página do Google](https://developers.google.com/search/docs/appearance/structured-data/book), conferida em 28/12/2026.

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `dataFeedElement` | Os livros ou bibliotecas do feed | **Obrigatória** |  |
| `dateModified` | Última alteração | **Obrigatória** | Data ISO 8601 completa |

::: details Dentro de `dataFeedElement`, quando é `Book`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `@id` | Identificador permanente do item, uma URL no seu domínio | **Obrigatória** |  |
| `author` | Quem escreveu | **Obrigatória** |  |
| `name` | Nome | **Obrigatória** |  |
| `url` | Endereço da página | **Obrigatória** | URL absoluta |
| `workExample` | As edições do livro | **Obrigatória** |  |
| `sameAs` | Outras páginas sobre a mesma coisa, como perfis | Recomendada | URL absoluta |
| `author.@type` | O tipo do schema.org | **Obrigatória** |  |
| `author.name` | Nome | **Obrigatória** |  |
| `author.sameAs` | Outras páginas sobre a mesma coisa, como perfis | Recomendada | URL absoluta |
| `workExample.@id` | Identificador permanente do item, uma URL no seu domínio | **Obrigatória** |  |
| `workExample.bookFormat` | Brochura, e-book e outros | **Obrigatória** | Um destes: `AudiobookFormat`, `EBook`, `Hardcover`, `Paperback` |
| `workExample.inLanguage` | Idioma | **Obrigatória** | Código do idioma com duas letras, como `pt` |
| `workExample.potentialAction` | O que dá para fazer a partir daqui | **Obrigatória** |  |
| `workExample.isbn` | ISBN | **Obrigatória**: esta ou `identifier` | ISBN de 13 dígitos |
| `workExample.identifier` | Um código que identifica o item | **Obrigatória**: esta ou `isbn` |  |
| `workExample.url` | Endereço da página | Opcional | URL absoluta |
| `workExample.sameAs` | Outras páginas sobre a mesma coisa, como perfis | Opcional | URL absoluta |
| `workExample.identifier.propertyID` | Tipo do identificador | **Obrigatória** | Um destes: `OCLC_NUMBER`, `LCCN`, `JP_E-CODE` |
| `workExample.identifier.value` | O valor | **Obrigatória** |  |

:::

Dentro de `dataFeedElement.workExample.author`: as mesmas regras de `dataFeedElement.author`.

::: details Dentro de `dataFeedElement.workExample.potentialAction`, quando é `ReadAction`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `target` | O endereço da ação | **Obrigatória** |  |
| `expectsAcceptanceOf` | A oferta por trás da ação | **Obrigatória** |  |
| `target.urlTemplate` | Endereço que a ação abre | **Obrigatória** | URL absoluta |
| `target.actionPlatform` | Plataformas em que o endereço funciona | **Obrigatória** | Um destes: `DesktopWebPlatform`, `AndroidPlatform`, `IOSPlatform` |
| `expectsAcceptanceOf.category` | Como o leitor consegue o livro | **Obrigatória** | Um destes: `nologinrequired`, `free`, `subscription`, `rental`, `purchase` |
| `expectsAcceptanceOf.eligibleRegion` | Países em que a oferta vale | **Obrigatória** |  |
| `expectsAcceptanceOf.availabilityStarts` | Quando passa a estar disponível | Recomendada | Data ISO 8601 |
| `expectsAcceptanceOf.availabilityEnds` | Quando deixa de estar disponível | Recomendada | Data ISO 8601 |
| `expectsAcceptanceOf.price` | Preço | **Obrigatória** quando `category` é `purchase` ou `rental` | Número |
| `expectsAcceptanceOf.priceCurrency` | Moeda do preço | Recomendada quando `category` é `purchase` ou `rental` |  |
| `expectsAcceptanceOf.eligibleRegion.name` | Nome | **Obrigatória** |  |

:::

::: details Dentro de `dataFeedElement.workExample.potentialAction`, quando é `BorrowAction`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `target` | O endereço da ação | **Obrigatória** |  |
| `lender` | A biblioteca que empresta | **Obrigatória** |  |
| `target.urlTemplate` | Endereço que a ação abre | **Obrigatória** | URL absoluta |
| `target.actionPlatform` | Plataformas em que o endereço funciona | **Obrigatória** | Um destes: `DesktopWebPlatform`, `AndroidPlatform`, `IOSPlatform` |
| `lender.@id` | Identificador permanente do item, uma URL no seu domínio | **Obrigatória** |  |

:::

::: details Dentro de `dataFeedElement`, quando é `LibrarySystem`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `@id` | Identificador permanente do item, uma URL no seu domínio | **Obrigatória** |  |
| `additionalProperty` | O tipo de biblioteca | **Obrigatória** |  |
| `member` | As unidades do sistema de bibliotecas | **Obrigatória** |  |
| `name` | Nome | **Obrigatória** |  |
| `url` | Endereço da página | **Obrigatória** | URL absoluta |
| `additionalProperty.name` | Nome | **Obrigatória** | Só `librarytype` |
| `additionalProperty.value` | O valor | **Obrigatória** | Um destes: `public`, `academic`, `corporate`, `government`, `school`, `special` |
| `member.@id` | Identificador permanente do item, uma URL no seu domínio | **Obrigatória** |  |
| `member.name` | Nome | **Obrigatória** |  |
| `member.location` | Endereço da unidade | **Obrigatória** |  |
| `member.location.addressCountry` | País | **Obrigatória** |  |
| `member.location.streetAddress` | Rua e número | Recomendada |  |
| `member.location.addressLocality` | Cidade | Recomendada |  |
| `member.location.addressRegion` | Estado ou região | Recomendada |  |
| `member.location.postalCode` | CEP | Recomendada |  |

:::
