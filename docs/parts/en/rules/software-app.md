Generated from the rules of the `software-app` profile, which follow [this Google page](https://developers.google.com/search/docs/appearance/structured-data/software-app), checked on 2026-12-28.

| Property | What it is | Level | Format |
|---|---|---|---|
| `name` | Name | **Required** |  |
| `offers.price` | Price | **Required** |  |
| `applicationCategory` | Kind of app | Recommended | One of `GameApplication`, `SocialNetworkingApplication`, `TravelApplication`, `ShoppingApplication`, `SportsApplication`, `LifestyleApplication`, `BusinessApplication`, `DesignApplication`, `DeveloperApplication`, `DriverApplication`, `EducationalApplication`, `HealthApplication`, `FinanceApplication`, `SecurityApplication`, `BrowserApplication`, `CommunicationApplication`, `DesktopEnhancementApplication`, `EntertainmentApplication`, `MultimediaApplication`, `HomeApplication`, `UtilitiesApplication`, `ReferenceApplication` |
| `operatingSystem` | Systems the app runs on | Recommended |  |
| `aggregateRating` | Average of the ratings on the page | **Required**: this or `review` |  |
| `review` | Reviews shown on the page | **Required**: this or `aggregateRating` |  |
| `@type` | The schema.org type | Optional | Needs a second type, such as `MobileApplication` when `@type` is only `VideoGame` |

::: details Inside `offers`

| Property | What it is | Level | Format |
|---|---|---|---|
| `price` | Price | Optional | Number |
| `priceCurrency` | Currency of the price | Recommended when `price` is above `0` |  |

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
| `datePublished` | When it was published | Recommended | Full ISO 8601 date |
| `author.name` | Name | **Required** | Shorter than 100 characters |
| `reviewRating.ratingValue` | The rating | **Required** |  |
| `reviewRating.bestRating` | Top of the rating scale, 5 when left out | Recommended |  |
| `reviewRating.worstRating` | Bottom of the rating scale, 1 when left out | Recommended |  |

:::
