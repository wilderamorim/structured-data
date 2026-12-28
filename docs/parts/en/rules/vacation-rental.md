Generated from the rules of the `vacation-rental` profile, which follow [this Google page](https://developers.google.com/search/docs/appearance/structured-data/vacation-rental), checked on 2026-12-28.

| Property | What it is | Level | Format |
|---|---|---|---|
| `containsPlace` | The rooms or the whole place rented | **Required** |  |
| `containsPlace.occupancy` | How many guests fit | **Required** |  |
| `containsPlace.occupancy.value` | The value | **Required** |  |
| `identifier` | A code that identifies it | **Required** |  |
| `image` | Image address, or an image node | **Required** | Absolute URL<br>At least 8 items |
| `name` | Name | **Required** |  |
| `additionalType` | A more specific kind, in text | Recommended |  |
| `address` | Postal address | Recommended |  |
| `aggregateRating` | Average of the ratings on the page | Recommended |  |
| `brand` | Brand | Recommended |  |
| `checkinTime` | Earliest check-in | Recommended |  |
| `checkoutTime` | Latest check-out | Recommended |  |
| `containsPlace.additionalType` | A more specific kind, in text | Recommended | One of `EntirePlace`, `PrivateRoom`, `SharedRoom` |
| `containsPlace.amenityFeature` | What the place has, such as wifi | Recommended |  |
| `containsPlace.bed` | The beds, by kind | Recommended |  |
| `containsPlace.floorSize` | Area of the place | Recommended |  |
| `containsPlace.numberOfBathroomsTotal` | How many bathrooms | Recommended |  |
| `containsPlace.numberOfBedrooms` | How many bedrooms | Recommended |  |
| `containsPlace.numberOfRooms` | How many rooms | Recommended |  |
| `description` | Text about the item | Recommended |  |
| `knowsLanguage` | Languages the host speaks | Recommended |  |
| `review` | Reviews shown on the page | Recommended |  |
| `latitude` | Latitude | **Required**: this or `geo.latitude` | Number |
| `geo.latitude` | Latitude | **Required**: this or `latitude` | Number |
| `longitude` | Longitude | **Required**: this or `geo.longitude` | Number |
| `geo.longitude` | Longitude | **Required**: this or `longitude` | Number |
| `containsPlace.amenityFeature.name` | Name | Optional | One of `ac`, `airportShuttle`, `balcony`, `beachAccess`, `childFriendly`, `crib`, `elevator`, `fireplace`, `freeBreakfast`, `gymFitnessEquipment`, `heating`, `hotTub`, `instantBookable`, `ironingBoard`, `kitchen`, `microwave`, `outdoorGrill`, `ovenStove`, `patio`, `petsAllowed`, `pool`, `privateBeachAccess`, `selfCheckinCheckout`, `smokingAllowed`, `tv`, `washerDryer`, `wheelchairAccessible`, `wifi`, `internetType`, `parkingType`, `poolType`, `licenseNum` |
| `containsPlace.floorSize.unitCode` | Unit of the value | Optional | One of `FTK`, `SQFT`, `MTK`, `SQM` |
| `review.contentReferenceTime` | When the reviewed stay started | **Required** when `address.addressCountry` is `FR` |  |

::: details Inside `address`

| Property | What it is | Level | Format |
|---|---|---|---|
| `addressCountry` | Country | Recommended |  |
| `addressLocality` | City | Recommended |  |
| `addressRegion` | State or region | Recommended |  |
| `postalCode` | Postal code | Recommended |  |
| `streetAddress` | Street and number | Recommended |  |

:::

::: details Inside `containsPlace.bed`

| Property | What it is | Level | Format |
|---|---|---|---|
| `numberOfBeds` | How many beds of this kind | Recommended | Number |
| `typeOfBed` | Kind of bed | Recommended |  |

:::

::: details Inside `aggregateRating`

| Property | What it is | Level | Format |
|---|---|---|---|
| `ratingValue` | The rating | **Required** |  |
| `bestRating` | Top of the rating scale, 5 when left out | Recommended |  |
| `worstRating` | Bottom of the rating scale, 1 when left out | Recommended |  |
| `ratingCount` | How many ratings there are | **Required**: this or `reviewCount` |  |
| `reviewCount` | How many written reviews there are | **Required**: this or `ratingCount` |  |

:::

::: details Inside `review`

| Property | What it is | Level | Format |
|---|---|---|---|
| `author` | Who wrote it | **Required** |  |
| `reviewRating` | The rating given | **Required** |  |
| `datePublished` | When it was published | **Required** | Full ISO 8601 date |
| `contentReferenceTime` | When the reviewed stay started | Optional | Full ISO 8601 date |
| `author.name` | Name | **Required** | Shorter than 100 characters |
| `reviewRating.ratingValue` | The rating | **Required** |  |
| `reviewRating.bestRating` | Top of the rating scale, 5 when left out | Recommended |  |
| `reviewRating.worstRating` | Bottom of the rating scale, 1 when left out | Recommended |  |

:::
