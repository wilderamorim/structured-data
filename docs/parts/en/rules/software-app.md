Generated from the rules of the `software-app` profile, which follow [this Google page](https://developers.google.com/search/docs/appearance/structured-data/software-app), checked on 2026-12-28.

- At least one of these is **required**: `aggregateRating` or `review`.

| Property | Level | What it is | Value |
|---|---|---|---|
| `name` | **Required** | Name | Text |
| `offers.price` | **Required** | Price | Number or text |
| `applicationCategory` | Recommended | Kind of app | One of `GameApplication`, `SocialNetworkingApplication`, `TravelApplication`, `ShoppingApplication`, `SportsApplication`, `LifestyleApplication`, `BusinessApplication`, `DesignApplication`, `DeveloperApplication`, `DriverApplication`, `EducationalApplication`, `HealthApplication`, `FinanceApplication`, `SecurityApplication`, `BrowserApplication`, `CommunicationApplication`, `DesktopEnhancementApplication`, `EntertainmentApplication`, `MultimediaApplication`, `HomeApplication`, `UtilitiesApplication`, `ReferenceApplication` |
| `operatingSystem` | Recommended | Systems the app runs on | `OperatingSystem` or text |
| `aggregateRating` | **At least one**, see above | Average of the ratings on the page | `AggregateRating` |
| `review` | **At least one**, see above | Reviews shown on the page | `Review` |
| `@type` | Optional | The schema.org type | Needs a second type, such as `MobileApplication` when `@type` is only `VideoGame` |

::: details Inside `offers`

| Property | Level | What it is | Value |
|---|---|---|---|
| `price` | Optional | Price | Number |
| `priceCurrency` | Recommended when `price` is above `0` | Currency of the price | Text |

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
| `datePublished` | Recommended | When it was published | ISO 8601 date with year, month and day, such as `2026-12-28` or `2026-12-28T09:30:00-03:00` |
| `author.name` | **Required** | Name | Shorter than 100 characters |
| `reviewRating.ratingValue` | **Required** | The rating | Number or text |
| `reviewRating.bestRating` | Recommended | Top of the rating scale, 5 when left out | Number or text |
| `reviewRating.worstRating` | Recommended | Bottom of the rating scale, 1 when left out | Number or text |

:::
