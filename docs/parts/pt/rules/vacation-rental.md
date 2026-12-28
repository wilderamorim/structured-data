Gerado das regras do perfil `vacation-rental`, que seguem [esta página do Google](https://developers.google.com/search/docs/appearance/structured-data/vacation-rental), conferida em 28/12/2026.

- Pelo menos uma destas é **obrigatória**: `latitude` ou `geo.latitude`.
- Pelo menos uma destas é **obrigatória**: `longitude` ou `geo.longitude`.

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `containsPlace` | **Obrigatória** | Os quartos ou o lugar inteiro alugado | `Place` |
| `containsPlace.occupancy` | **Obrigatória** | Quantos hóspedes cabem | `QuantitativeValue` |
| `containsPlace.occupancy.value` | **Obrigatória** | O valor | Verdadeiro ou falso, número, `QualitativeValue`, `StructuredValue` ou texto |
| `identifier` | **Obrigatória** | Um código que identifica o item | `PropertyValue`, texto ou URL |
| `image` | **Obrigatória** | Endereço da imagem, ou um nó de imagem | URL absoluta<br>Pelo menos 8 itens |
| `name` | **Obrigatória** | Nome | Texto |
| `additionalType` | Recomendada | Um tipo mais específico, em texto | Texto ou URL |
| `address` | Recomendada | Endereço postal | `PostalAddress` ou texto |
| `aggregateRating` | Recomendada | Média das avaliações da página | `AggregateRating` |
| `brand` | Recomendada | Marca | `Brand` ou `Organization` |
| `checkinTime` | Recomendada | Horário mais cedo de entrada | Data com hora ou horário |
| `checkoutTime` | Recomendada | Horário limite de saída | Data com hora ou horário |
| `containsPlace.additionalType` | Recomendada | Um tipo mais específico, em texto | Um destes: `EntirePlace`, `PrivateRoom`, `SharedRoom` |
| `containsPlace.amenityFeature` | Recomendada | O que o lugar oferece, como wifi | `LocationFeatureSpecification` |
| `containsPlace.bed` | Recomendada | As camas, por tipo | `BedDetails`, `BedType` ou texto |
| `containsPlace.floorSize` | Recomendada | Área do lugar | `QuantitativeValue` |
| `containsPlace.numberOfBathroomsTotal` | Recomendada | Quantos banheiros | Número inteiro |
| `containsPlace.numberOfBedrooms` | Recomendada | Quantos quartos | Número ou `QuantitativeValue` |
| `containsPlace.numberOfRooms` | Recomendada | Quantos cômodos | Número ou `QuantitativeValue` |
| `description` | Recomendada | Texto sobre o item | Texto ou `TextObject` |
| `knowsLanguage` | Recomendada | Idiomas que o anfitrião fala | `Language` ou texto |
| `review` | Recomendada | Avaliações exibidas na página | `Review` |
| `latitude` | **Pelo menos uma**, veja acima | Latitude | Número |
| `geo.latitude` | **Pelo menos uma**, veja acima | Latitude | Número |
| `longitude` | **Pelo menos uma**, veja acima | Longitude | Número |
| `geo.longitude` | **Pelo menos uma**, veja acima | Longitude | Número |
| `containsPlace.amenityFeature.name` | Opcional | Nome | Um destes: `ac`, `airportShuttle`, `balcony`, `beachAccess`, `childFriendly`, `crib`, `elevator`, `fireplace`, `freeBreakfast`, `gymFitnessEquipment`, `heating`, `hotTub`, `instantBookable`, `ironingBoard`, `kitchen`, `microwave`, `outdoorGrill`, `ovenStove`, `patio`, `petsAllowed`, `pool`, `privateBeachAccess`, `selfCheckinCheckout`, `smokingAllowed`, `tv`, `washerDryer`, `wheelchairAccessible`, `wifi`, `internetType`, `parkingType`, `poolType`, `licenseNum` |
| `containsPlace.floorSize.unitCode` | Opcional | Unidade do valor | Um destes: `FTK`, `SQFT`, `MTK`, `SQM` |
| `review.contentReferenceTime` | **Obrigatória** quando `address.addressCountry` é `fr` | Quando começou a estadia avaliada | Data com hora |

::: details Dentro de `address`

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `addressCountry` | Recomendada | País | `Country` ou texto |
| `addressLocality` | Recomendada | Cidade | Texto |
| `addressRegion` | Recomendada | Estado ou região | `AdministrativeArea` ou texto |
| `postalCode` | Recomendada | CEP | Texto |
| `streetAddress` | Recomendada | Rua e número | Texto |

:::

::: details Dentro de `containsPlace.bed`

| Propriedade | Nível | O que é | Valor |
|---|---|---|---|
| `numberOfBeds` | Recomendada | Quantas camas desse tipo | Número |
| `typeOfBed` | Recomendada | Tipo de cama | `BedType` ou texto |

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
| `datePublished` | **Obrigatória** | Quando foi publicado | Data ISO 8601 com ano, mês e dia, como `2026-12-28` ou `2026-12-28T09:30:00-03:00` |
| `contentReferenceTime` | Opcional | Quando começou a estadia avaliada | Data ISO 8601 com ano, mês e dia, como `2026-12-28` ou `2026-12-28T09:30:00-03:00` |
| `author.name` | **Obrigatória** | Nome | Menos de 100 caracteres |
| `reviewRating.ratingValue` | **Obrigatória** | A nota | Número ou texto |
| `reviewRating.bestRating` | Recomendada | Nota máxima da escala, 5 quando não informada | Número ou texto |
| `reviewRating.worstRating` | Recomendada | Nota mínima da escala, 1 quando não informada | Número ou texto |

:::
