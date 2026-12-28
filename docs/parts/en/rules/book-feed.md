Generated from the rules of the `book-feed` profile, which follow [this Google page](https://developers.google.com/search/docs/appearance/structured-data/book), checked on 2026-12-28.

| Property | What it is | Level | Format |
|---|---|---|---|
| `dataFeedElement` | The books or libraries of the feed | **Required** |  |
| `dateModified` | Last change | **Required** | Full ISO 8601 date |

::: details Inside `dataFeedElement`, when it is `Book`

| Property | What it is | Level | Format |
|---|---|---|---|
| `@id` | Permanent identifier of the item, a URL on your own domain | **Required** |  |
| `author` | Who wrote it | **Required** |  |
| `name` | Name | **Required** |  |
| `url` | Address of the page | **Required** | Absolute URL |
| `workExample` | The editions of the book | **Required** |  |
| `sameAs` | Other pages about the same thing, such as profiles | Recommended | Absolute URL |
| `author.@type` | The schema.org type | **Required** |  |
| `author.name` | Name | **Required** |  |
| `author.sameAs` | Other pages about the same thing, such as profiles | Recommended | Absolute URL |
| `workExample.@id` | Permanent identifier of the item, a URL on your own domain | **Required** |  |
| `workExample.bookFormat` | Paperback, e-book and so on | **Required** | One of `AudiobookFormat`, `EBook`, `Hardcover`, `Paperback` |
| `workExample.inLanguage` | Language | **Required** | Two-letter language code, such as `en` |
| `workExample.potentialAction` | What can be done from here | **Required** |  |
| `workExample.isbn` | ISBN | **Required**: this or `identifier` | ISBN of 13 digits |
| `workExample.identifier` | A code that identifies it | **Required**: this or `isbn` |  |
| `workExample.url` | Address of the page | Optional | Absolute URL |
| `workExample.sameAs` | Other pages about the same thing, such as profiles | Optional | Absolute URL |
| `workExample.identifier.propertyID` | Kind of identifier | **Required** | One of `OCLC_NUMBER`, `LCCN`, `JP_E-CODE` |
| `workExample.identifier.value` | The value | **Required** |  |

:::

Inside `dataFeedElement.workExample.author`: the same rules as inside `dataFeedElement.author`.

::: details Inside `dataFeedElement.workExample.potentialAction`, when it is `ReadAction`

| Property | What it is | Level | Format |
|---|---|---|---|
| `target` | The address of the action | **Required** |  |
| `expectsAcceptanceOf` | The offer behind the action | **Required** |  |
| `target.urlTemplate` | Address the action opens | **Required** | Absolute URL |
| `target.actionPlatform` | Platforms where the address works | **Required** | One of `DesktopWebPlatform`, `AndroidPlatform`, `IOSPlatform` |
| `expectsAcceptanceOf.category` | How the reader gets the book | **Required** | One of `nologinrequired`, `free`, `subscription`, `rental`, `purchase` |
| `expectsAcceptanceOf.eligibleRegion` | Countries where the offer is valid | **Required** |  |
| `expectsAcceptanceOf.availabilityStarts` | When it becomes available | Recommended | ISO 8601 date |
| `expectsAcceptanceOf.availabilityEnds` | When it stops being available | Recommended | ISO 8601 date |
| `expectsAcceptanceOf.price` | Price | **Required** when `category` is `purchase` or `rental` | Number |
| `expectsAcceptanceOf.priceCurrency` | Currency of the price | Recommended when `category` is `purchase` or `rental` |  |
| `expectsAcceptanceOf.eligibleRegion.name` | Name | **Required** |  |

:::

::: details Inside `dataFeedElement.workExample.potentialAction`, when it is `BorrowAction`

| Property | What it is | Level | Format |
|---|---|---|---|
| `target` | The address of the action | **Required** |  |
| `lender` | The library that lends | **Required** |  |
| `target.urlTemplate` | Address the action opens | **Required** | Absolute URL |
| `target.actionPlatform` | Platforms where the address works | **Required** | One of `DesktopWebPlatform`, `AndroidPlatform`, `IOSPlatform` |
| `lender.@id` | Permanent identifier of the item, a URL on your own domain | **Required** |  |

:::

::: details Inside `dataFeedElement`, when it is `LibrarySystem`

| Property | What it is | Level | Format |
|---|---|---|---|
| `@id` | Permanent identifier of the item, a URL on your own domain | **Required** |  |
| `additionalProperty` | The kind of library | **Required** |  |
| `member` | The branches of the library system | **Required** |  |
| `name` | Name | **Required** |  |
| `url` | Address of the page | **Required** | Absolute URL |
| `additionalProperty.name` | Name | **Required** | Only `librarytype` |
| `additionalProperty.value` | The value | **Required** | One of `public`, `academic`, `corporate`, `government`, `school`, `special` |
| `member.@id` | Permanent identifier of the item, a URL on your own domain | **Required** |  |
| `member.name` | Name | **Required** |  |
| `member.location` | Address of the branch | **Required** |  |
| `member.location.addressCountry` | Country | **Required** |  |
| `member.location.streetAddress` | Street and number | Recommended |  |
| `member.location.addressLocality` | City | Recommended |  |
| `member.location.addressRegion` | State or region | Recommended |  |
| `member.location.postalCode` | Postal code | Recommended |  |

:::
