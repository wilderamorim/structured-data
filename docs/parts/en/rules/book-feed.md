Generated from the rules of the `book-feed` profile, which follow [this Google page](https://developers.google.com/search/docs/appearance/structured-data/book), checked on 2026-12-28.

| Property | Level | What it is | Value |
|---|---|---|---|
| `dataFeedElement` | **Required** | The books or libraries of the feed | `DataFeedItem`, text or `Thing` |
| `dateModified` | **Required** | Last change | ISO 8601 date with year, month and day, such as `2026-12-28` or `2026-12-28T09:30:00-03:00` |

::: details Inside `dataFeedElement`, when it is `Book`

- At least one of these is **required**: `workExample.isbn` or `workExample.identifier`.

| Property | Level | What it is | Value |
|---|---|---|---|
| `@id` | **Required** | Permanent identifier of the item, a URL on your own domain | URL |
| `author` | **Required** | Who wrote it | `Organization` or `Person` |
| `name` | **Required** | Name | Text |
| `url` | **Required** | Address of the page | Absolute URL |
| `workExample` | **Required** | The editions of the book | `CreativeWork` |
| `sameAs` | Recommended | Other pages about the same thing, such as profiles | Absolute URL |
| `author.@type` | **Required** | The schema.org type | Name of a schema.org type |
| `author.name` | **Required** | Name | Text |
| `author.sameAs` | Recommended | Other pages about the same thing, such as profiles | Absolute URL |
| `workExample.@id` | **Required** | Permanent identifier of the item, a URL on your own domain | URL |
| `workExample.bookFormat` | **Required** | Paperback, e-book and so on | One of `AudiobookFormat`, `EBook`, `Hardcover`, `Paperback` |
| `workExample.inLanguage` | **Required** | Language | Two-letter language code, such as `en` |
| `workExample.potentialAction` | **Required** | What can be done from here | `Action` |
| `workExample.isbn` | **At least one**, see above | ISBN | ISBN of 13 digits |
| `workExample.identifier` | **At least one**, see above | A code that identifies it | `PropertyValue`, text or URL |
| `workExample.url` | Optional | Address of the page | Absolute URL |
| `workExample.sameAs` | Optional | Other pages about the same thing, such as profiles | Absolute URL |
| `workExample.identifier.propertyID` | **Required** | Kind of identifier | One of `OCLC_NUMBER`, `LCCN`, `JP_E-CODE` |
| `workExample.identifier.value` | **Required** | The value | True or false, number, `QualitativeValue`, `StructuredValue` or text |

:::

Inside `dataFeedElement.workExample.author`: the same rules as inside `dataFeedElement.author`.

::: details Inside `dataFeedElement.workExample.potentialAction`, when it is `ReadAction`

| Property | Level | What it is | Value |
|---|---|---|---|
| `target` | **Required** | The address of the action | `EntryPoint` or URL |
| `expectsAcceptanceOf` | **Required** | The offer behind the action | `Offer` |
| `target.urlTemplate` | **Required** | Address the action opens | Absolute URL |
| `target.actionPlatform` | **Required** | Platforms where the address works | One of `DesktopWebPlatform`, `AndroidPlatform`, `IOSPlatform` |
| `expectsAcceptanceOf.category` | **Required** | How the reader gets the book | One of `nologinrequired`, `free`, `subscription`, `rental`, `purchase` |
| `expectsAcceptanceOf.eligibleRegion` | **Required** | Countries where the offer is valid | `GeoShape`, `Place` or text |
| `expectsAcceptanceOf.availabilityStarts` | Recommended | When it becomes available | ISO 8601 date, such as `2026-12-28` |
| `expectsAcceptanceOf.availabilityEnds` | Recommended | When it stops being available | ISO 8601 date, such as `2026-12-28` |
| `expectsAcceptanceOf.price` | **Required** when `category` is `purchase` or `rental` | Price | Number |
| `expectsAcceptanceOf.priceCurrency` | Recommended when `category` is `purchase` or `rental` | Currency of the price | Text |
| `expectsAcceptanceOf.eligibleRegion.name` | **Required** | Name | Text |

:::

::: details Inside `dataFeedElement.workExample.potentialAction`, when it is `BorrowAction`

| Property | Level | What it is | Value |
|---|---|---|---|
| `target` | **Required** | The address of the action | `EntryPoint` or URL |
| `lender` | **Required** | The library that lends | `Organization` or `Person` |
| `target.urlTemplate` | **Required** | Address the action opens | Absolute URL |
| `target.actionPlatform` | **Required** | Platforms where the address works | One of `DesktopWebPlatform`, `AndroidPlatform`, `IOSPlatform` |
| `lender.@id` | **Required** | Permanent identifier of the item, a URL on your own domain | URL |

:::

::: details Inside `dataFeedElement`, when it is `LibrarySystem`

| Property | Level | What it is | Value |
|---|---|---|---|
| `@id` | **Required** | Permanent identifier of the item, a URL on your own domain | URL |
| `additionalProperty` | **Required** | The kind of library | `PropertyValue` |
| `member` | **Required** | The branches of the library system | `Organization` or `Person` |
| `name` | **Required** | Name | Text |
| `url` | **Required** | Address of the page | Absolute URL |
| `additionalProperty.name` | **Required** | Name | Only `librarytype` |
| `additionalProperty.value` | **Required** | The value | One of `public`, `academic`, `corporate`, `government`, `school`, `special` |
| `member.@id` | **Required** | Permanent identifier of the item, a URL on your own domain | URL |
| `member.name` | **Required** | Name | Text |
| `member.location` | **Required** | Address of the branch | `Place`, `PostalAddress`, text or `VirtualLocation` |
| `member.location.addressCountry` | **Required** | Country | `Country` or text |
| `member.location.streetAddress` | Recommended | Street and number | Text |
| `member.location.addressLocality` | Recommended | City | Text |
| `member.location.addressRegion` | Recommended | State or region | `AdministrativeArea` or text |
| `member.location.postalCode` | Recommended | Postal code | Text |

:::
