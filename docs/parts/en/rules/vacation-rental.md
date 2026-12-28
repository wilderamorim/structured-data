Generated from the rules of the `vacation-rental` profile, which follow [this Google page](https://developers.google.com/search/docs/appearance/structured-data/vacation-rental), checked on 2026-12-28.

- At least one of these is **required**: `latitude` or `geo.latitude`.
- At least one of these is **required**: `longitude` or `geo.longitude`.

| Property | Level | What it is | Value |
|---|---|---|---|
| `containsPlace` | **Required** | The rooms or the whole place rented | `Place` |
| `containsPlace.occupancy` | **Required** | How many guests fit | `QuantitativeValue` |
| `containsPlace.occupancy.value` | **Required** | The value | True or false, number, `QualitativeValue`, `StructuredValue` or text |
| `identifier` | **Required** | A code that identifies it | `PropertyValue`, text or URL |
| `image` | **Required** | Image address, or an image node | Absolute URL<br>At least 8 items |
| `name` | **Required** | Name | Text |
| `additionalType` | Recommended | A more specific kind, in text | Text or URL |
| `address` | Recommended | Postal address | `PostalAddress` or text |
| `aggregateRating` | Recommended | Average of the ratings on the page | `AggregateRating` |
| `brand` | Recommended | Brand | `Brand` or `Organization` |
| `checkinTime` | Recommended | Earliest check-in | Date with time or time |
| `checkoutTime` | Recommended | Latest check-out | Date with time or time |
| `containsPlace.additionalType` | Recommended | A more specific kind, in text | One of `EntirePlace`, `PrivateRoom`, `SharedRoom` |
| `containsPlace.amenityFeature` | Recommended | What the place has, such as wifi | `LocationFeatureSpecification` |
| `containsPlace.bed` | Recommended | The beds, by kind | `BedDetails`, `BedType` or text |
| `containsPlace.floorSize` | Recommended | Area of the place | `QuantitativeValue` |
| `containsPlace.numberOfBathroomsTotal` | Recommended | How many bathrooms | Whole number |
| `containsPlace.numberOfBedrooms` | Recommended | How many bedrooms | Number or `QuantitativeValue` |
| `containsPlace.numberOfRooms` | Recommended | How many rooms | Number or `QuantitativeValue` |
| `description` | Recommended | Text about the item | Text or `TextObject` |
| `knowsLanguage` | Recommended | Languages the host speaks | `Language` or text |
| `review` | Recommended | Reviews shown on the page | `Review` |
| `latitude` | **At least one**, see above | Latitude | Number |
| `geo.latitude` | **At least one**, see above | Latitude | Number |
| `longitude` | **At least one**, see above | Longitude | Number |
| `geo.longitude` | **At least one**, see above | Longitude | Number |
| `containsPlace.amenityFeature.name` | Optional | Name | One of `ac`, `airportShuttle`, `balcony`, `beachAccess`, `childFriendly`, `crib`, `elevator`, `fireplace`, `freeBreakfast`, `gymFitnessEquipment`, `heating`, `hotTub`, `instantBookable`, `ironingBoard`, `kitchen`, `microwave`, `outdoorGrill`, `ovenStove`, `patio`, `petsAllowed`, `pool`, `privateBeachAccess`, `selfCheckinCheckout`, `smokingAllowed`, `tv`, `washerDryer`, `wheelchairAccessible`, `wifi`, `internetType`, `parkingType`, `poolType`, `licenseNum` |
| `containsPlace.floorSize.unitCode` | Optional | Unit of the value | One of `FTK`, `SQFT`, `MTK`, `SQM` |
| `review.contentReferenceTime` | **Required** when `address.addressCountry` is `fr` | When the reviewed stay started | Date with time |

::: details Inside `address`

| Property | Level | What it is | Value |
|---|---|---|---|
| `addressCountry` | Recommended | Country | `Country` or text |
| `addressLocality` | Recommended | City | Text |
| `addressRegion` | Recommended | State or region | `AdministrativeArea` or text |
| `postalCode` | Recommended | Postal code | Text |
| `streetAddress` | Recommended | Street and number | Text |

:::

::: details Inside `containsPlace.bed`

| Property | Level | What it is | Value |
|---|---|---|---|
| `numberOfBeds` | Recommended | How many beds of this kind | Number |
| `typeOfBed` | Recommended | Kind of bed | `BedType` or text |

:::

::: details Inside `aggregateRating`

- At least one of these is **required**: `ratingCount` or `reviewCount`.

| Property | Level | What it is | Value |
|---|---|---|---|
| `ratingValue` | **Required** | The rating | Number or text |
| `bestRating` | Recommended | Top of the rating scale, 5 when left out | Number or text |
| `worstRating` | Recommended | Bottom of the rating scale, 1 when left out | Number or text |
| `ratingCount` | **At least one**, see above | How many ratings there are | Whole number |
| `reviewCount` | **At least one**, see above | How many written reviews there are | Whole number |

:::

::: details Inside `review`

| Property | Level | What it is | Value |
|---|---|---|---|
| `author` | **Required** | Who wrote it | `Organization` or `Person` |
| `reviewRating` | **Required** | The rating given | `Rating` |
| `datePublished` | **Required** | When it was published | ISO 8601 date with year, month and day, such as `2026-12-28` or `2026-12-28T09:30:00-03:00` |
| `contentReferenceTime` | Optional | When the reviewed stay started | ISO 8601 date with year, month and day, such as `2026-12-28` or `2026-12-28T09:30:00-03:00` |
| `author.name` | **Required** | Name | Shorter than 100 characters |
| `reviewRating.ratingValue` | **Required** | The rating | Number or text |
| `reviewRating.bestRating` | Recommended | Top of the rating scale, 5 when left out | Number or text |
| `reviewRating.worstRating` | Recommended | Bottom of the rating scale, 1 when left out | Number or text |

:::
