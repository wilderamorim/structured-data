Gerado das regras do perfil `vacation-rental`, que seguem [esta página do Google](https://developers.google.com/search/docs/appearance/structured-data/vacation-rental), conferida em 28/12/2026.

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `containsPlace` | Os quartos ou o lugar inteiro alugado | **Obrigatória** |  |
| `containsPlace.occupancy` | Quantos hóspedes cabem | **Obrigatória** |  |
| `containsPlace.occupancy.value` | O valor | **Obrigatória** |  |
| `identifier` | Um código que identifica o item | **Obrigatória** |  |
| `image` | Endereço da imagem, ou um nó de imagem | **Obrigatória** | URL absoluta<br>Pelo menos 8 itens |
| `name` | Nome | **Obrigatória** |  |
| `additionalType` | Um tipo mais específico, em texto | Recomendada |  |
| `address` | Endereço postal | Recomendada |  |
| `aggregateRating` | Média das avaliações da página | Recomendada |  |
| `brand` | Marca | Recomendada |  |
| `checkinTime` | Horário mais cedo de entrada | Recomendada |  |
| `checkoutTime` | Horário limite de saída | Recomendada |  |
| `containsPlace.additionalType` | Um tipo mais específico, em texto | Recomendada | Um destes: `EntirePlace`, `PrivateRoom`, `SharedRoom` |
| `containsPlace.amenityFeature` | O que o lugar oferece, como wifi | Recomendada |  |
| `containsPlace.bed` | As camas, por tipo | Recomendada |  |
| `containsPlace.floorSize` | Área do lugar | Recomendada |  |
| `containsPlace.numberOfBathroomsTotal` | Quantos banheiros | Recomendada |  |
| `containsPlace.numberOfBedrooms` | Quantos quartos | Recomendada |  |
| `containsPlace.numberOfRooms` | Quantos cômodos | Recomendada |  |
| `description` | Texto sobre o item | Recomendada |  |
| `knowsLanguage` | Idiomas que o anfitrião fala | Recomendada |  |
| `review` | Avaliações exibidas na página | Recomendada |  |
| `latitude` | Latitude | **Obrigatória**: esta ou `geo.latitude` | Número |
| `geo.latitude` | Latitude | **Obrigatória**: esta ou `latitude` | Número |
| `longitude` | Longitude | **Obrigatória**: esta ou `geo.longitude` | Número |
| `geo.longitude` | Longitude | **Obrigatória**: esta ou `longitude` | Número |
| `containsPlace.amenityFeature.name` | Nome | Opcional | Um destes: `ac`, `airportShuttle`, `balcony`, `beachAccess`, `childFriendly`, `crib`, `elevator`, `fireplace`, `freeBreakfast`, `gymFitnessEquipment`, `heating`, `hotTub`, `instantBookable`, `ironingBoard`, `kitchen`, `microwave`, `outdoorGrill`, `ovenStove`, `patio`, `petsAllowed`, `pool`, `privateBeachAccess`, `selfCheckinCheckout`, `smokingAllowed`, `tv`, `washerDryer`, `wheelchairAccessible`, `wifi`, `internetType`, `parkingType`, `poolType`, `licenseNum` |
| `containsPlace.floorSize.unitCode` | Unidade do valor | Opcional | Um destes: `FTK`, `SQFT`, `MTK`, `SQM` |
| `review.contentReferenceTime` | Quando começou a estadia avaliada | **Obrigatória** quando `address.addressCountry` é `FR` |  |

::: details Dentro de `address`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `addressCountry` | País | Recomendada |  |
| `addressLocality` | Cidade | Recomendada |  |
| `addressRegion` | Estado ou região | Recomendada |  |
| `postalCode` | CEP | Recomendada |  |
| `streetAddress` | Rua e número | Recomendada |  |

:::

::: details Dentro de `containsPlace.bed`

| Propriedade | O que é | Nível | Formato |
|---|---|---|---|
| `numberOfBeds` | Quantas camas desse tipo | Recomendada | Número |
| `typeOfBed` | Tipo de cama | Recomendada |  |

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
| `datePublished` | Quando foi publicado | **Obrigatória** | Data ISO 8601 completa |
| `contentReferenceTime` | Quando começou a estadia avaliada | Opcional | Data ISO 8601 completa |
| `author.name` | Nome | **Obrigatória** | Menos de 100 caracteres |
| `reviewRating.ratingValue` | A nota | **Obrigatória** |  |
| `reviewRating.bestRating` | Nota máxima da escala, 5 quando não informada | Recomendada |  |
| `reviewRating.worstRating` | Nota mínima da escala, 1 quando não informada | Recomendada |  |

:::
