Generated from the rules of the `carousel` profile, which follow [this Google page](https://developers.google.com/search/docs/appearance/structured-data/carousel), checked on 2026-12-28.

| Property | Level | What it is | Value |
|---|---|---|---|
| `itemListElement` | **Required** | The items, in order | At least 2 items<br>At least 3 items when `itemListElement.item` is a `Course` |
| `itemListElement.url` | Optional | Address of the page | Absolute URL<br>No repeated values |
| `itemListElement.item.url` | Optional | Address of the page | Absolute URL<br>No repeated values |
| `itemListElement.item` | Optional | The page or thing in this position | All items of the same type |

::: details Inside `itemListElement`

- At least one of these is **required**: `url` or `item`.

| Property | Level | What it is | Value |
|---|---|---|---|
| `position` | **Required** | Place in the list, starting at 1 | Whole number, zero or more<br>Greater than 0 |
| `url` | **At least one**, see above | Address of the page | Absolute URL |
| `item` | **At least one**, see above | The page or thing in this position | `Thing` |
| `item.@type` | Optional | The schema.org type | One of `Course`, `Movie`, `Recipe`, `Restaurant` |

:::

::: details Inside `itemListElement.item`

| Property | Level | What it is | Value |
|---|---|---|---|
| `name` | **Required** | Name | Text |
| `url` | **Required** | Address of the page | Absolute URL |

:::

::: details Inside `itemListElement.item`, when it is `Course`

| Property | Level | What it is | Value |
|---|---|---|---|
| `description` | **Required** | Text about the item | Text or `TextObject` |
| `name` | **Required** | Name | Text |
| `provider` | Recommended | Who offers the course | Plain text is accepted too |
| `provider.name` | Recommended | Name | Text |

:::

::: details Inside `itemListElement.item`, when it is `Movie`

- At least one of these is **required**: `aggregateRating.ratingCount` or `aggregateRating.reviewCount`.

| Property | Level | What it is | Value |
|---|---|---|---|
| `image` | **Required** | Image address, or an image node | Absolute URL |
| `name` | **Required** | Name | Text |
| `aggregateRating` | Recommended | Average of the ratings on the page | `AggregateRating` |
| `dateCreated` | Recommended | When it was created | ISO 8601 date with year, month and day, such as `2026-12-28` or `2026-12-28T09:30:00-03:00` |
| `director` | Recommended | Director | Plain text is accepted too |
| `review` | Recommended | Reviews shown on the page | `Review` |
| `director.name` | Recommended | Name | Text |
| `aggregateRating.ratingValue` | **Required** | The rating | Number or text |
| `aggregateRating.bestRating` | Recommended | Top of the rating scale, 5 when left out | Number or text |
| `aggregateRating.worstRating` | Recommended | Bottom of the rating scale, 1 when left out | Number or text |
| `aggregateRating.ratingCount` | **At least one**, see above | How many ratings there are | Whole number |
| `aggregateRating.reviewCount` | **At least one**, see above | How many written reviews there are | Whole number |
| `review.author` | **Required** | Who wrote it | `Organization` or `Person` |
| `review.reviewRating` | **Required** | The rating given | `Rating` |
| `review.datePublished` | Recommended | When it was published | ISO 8601 date with year, month and day, such as `2026-12-28` or `2026-12-28T09:30:00-03:00` |
| `review.author.name` | **Required** | Name | Shorter than 100 characters |
| `review.reviewRating.ratingValue` | **Required** | The rating | Number or text |
| `review.reviewRating.bestRating` | Recommended | Top of the rating scale, 5 when left out | Number or text |
| `review.reviewRating.worstRating` | Recommended | Bottom of the rating scale, 1 when left out | Number or text |

:::

::: details Inside `itemListElement.item`, when it is `Recipe`

- At least one of these is recommended: `totalTime` or `prepTime`.
- At least one of these is recommended: `totalTime` or `cookTime`.
- At least one of these is **required**: `aggregateRating.ratingCount` or `aggregateRating.reviewCount`.
- At least one of these is recommended: `video.contentUrl` or `video.embedUrl`.
- At least one of these is recommended: `video.creator` or `video.author`.

| Property | Level | What it is | Value |
|---|---|---|---|
| `image` | **Required** | Image address, or an image node | Absolute URL |
| `name` | **Required** | Name | Text |
| `aggregateRating` | Recommended | Average of the ratings on the page | `AggregateRating` |
| `author` | Recommended | Who wrote it | `Organization` or `Person` |
| `datePublished` | Recommended | When it was published | ISO 8601 date with year, month and day, such as `2026-12-28` or `2026-12-28T09:30:00-03:00` |
| `description` | Recommended | Text about the item | Text or `TextObject` |
| `keywords` | Recommended | Search words | `DefinedTerm`, text or URL |
| `nutrition.calories` | Recommended | Calories in one serving | `Energy` |
| `recipeCategory` | Recommended | Kind of dish | Text |
| `recipeCuisine` | Recommended | Cuisine, such as Brazilian | Text |
| `recipeIngredient` | Recommended | The ingredients | `ItemList`, `PropertyValue` or text |
| `recipeInstructions` | Recommended | The steps | `CreativeWork`, `ItemList` or text |
| `recipeYield` | Recommended<br>**Required** when `nutrition.calories` is given | How many servings it makes | `QuantitativeValue` or text |
| `video` | Recommended | Video | `Clip` or `VideoObject` |
| `totalTime` | At least one recommended, see above | Total time | ISO 8601 duration, such as `PT1H30M` |
| `prepTime` | At least one recommended, see above<br>Recommended when `cookTime` is given | Time to prepare before cooking | ISO 8601 duration, such as `PT1H30M` |
| `cookTime` | At least one recommended, see above<br>Recommended when `prepTime` is given | Time on the stove or in the oven | ISO 8601 duration, such as `PT1H30M` |
| `aggregateRating.ratingValue` | **Required** | The rating | Number or text |
| `aggregateRating.bestRating` | Recommended | Top of the rating scale, 5 when left out | Number or text |
| `aggregateRating.worstRating` | Recommended | Bottom of the rating scale, 1 when left out | Number or text |
| `aggregateRating.ratingCount` | **At least one**, see above | How many ratings there are | Whole number |
| `aggregateRating.reviewCount` | **At least one**, see above | How many written reviews there are | Whole number |
| `review.author` | **Required** | Who wrote it | `Organization` or `Person` |
| `review.reviewRating` | **Required** | The rating given | `Rating` |
| `review.datePublished` | Recommended | When it was published | ISO 8601 date with year, month and day, such as `2026-12-28` or `2026-12-28T09:30:00-03:00` |
| `review.author.name` | **Required** | Name | Shorter than 100 characters |
| `review.reviewRating.ratingValue` | **Required** | The rating | Number or text |
| `review.reviewRating.bestRating` | Recommended | Top of the rating scale, 5 when left out | Number or text |
| `review.reviewRating.worstRating` | Recommended | Bottom of the rating scale, 1 when left out | Number or text |
| `video.name` | **Required** | Name | Text |
| `video.thumbnailUrl` | **Required** | Image that stands for the video | Absolute URL |
| `video.uploadDate` | **Required** | When the video was published | ISO 8601 date with year, month and day, such as `2026-12-28` or `2026-12-28T09:30:00-03:00` |
| `video.description` | Recommended | Text about the item | Text or `TextObject` |
| `video.duration` | Recommended | How long it lasts | ISO 8601 duration, such as `PT1H30M` |
| `video.interactionStatistic` | Recommended | Counters, such as likes and views | `InteractionCounter` |
| `video.contentUrl` | At least one recommended, see above | Address of the file itself | Absolute URL |
| `video.embedUrl` | At least one recommended, see above | Address of the player | Absolute URL |
| `video.creator` | At least one recommended, see above | Who made it | `Organization` or `Person` |
| `video.author` | At least one recommended, see above | Who wrote it | `Organization` or `Person` |
| `video.expires` | Optional | When the video goes away | ISO 8601 date with year, month and day, such as `2026-12-28` or `2026-12-28T09:30:00-03:00` |

:::

::: details Inside `itemListElement.item.recipeInstructions`, when it is `HowToStep`

Plain text is accepted too. When it is a node:

- At least one of these is **required**: `text` or `itemListElement`.

| Property | Level | What it is | Value |
|---|---|---|---|
| `name` | Recommended | Name | Text |
| `image` | Recommended | Image address, or an image node | Absolute URL |
| `url` | Recommended | Address of the page | Absolute URL |
| `text` | **At least one**, see above | The text | Text |
| `itemListElement` | **At least one**, see above | The steps or directions, in order | `ListItem`, text or `Thing` |
| `itemListElement.text` | **Required** | The text | Text |

:::

::: details Inside `itemListElement.item.recipeInstructions.video`, when it is `VideoObject`

- At least one of these is recommended: `contentUrl` or `embedUrl`.
- At least one of these is recommended: `creator` or `author`.
- At least one of these is **required**: `creator.name` or `creator.alternateName`.
- At least one of these is **required**: `author.name` or `author.alternateName`.

| Property | Level | What it is | Value |
|---|---|---|---|
| `name` | **Required** | Name | Text |
| `thumbnailUrl` | **Required** | Image that stands for the video | Absolute URL |
| `uploadDate` | **Required** | When the video was published | ISO 8601 date with year, month and day, such as `2026-12-28` or `2026-12-28T09:30:00-03:00` |
| `description` | Recommended | Text about the item | Text or `TextObject` |
| `duration` | Recommended | How long it lasts | ISO 8601 duration, such as `PT1H30M` |
| `interactionStatistic` | Recommended | Counters, such as likes and views | `InteractionCounter` |
| `contentUrl` | At least one recommended, see above | Address of the file itself | Absolute URL |
| `embedUrl` | At least one recommended, see above | Address of the player | Absolute URL |
| `creator` | At least one recommended, see above | Who made it | `Organization` or `Person` |
| `author` | At least one recommended, see above | Who wrote it | `Organization` or `Person` |
| `expires` | Optional | When the video goes away | ISO 8601 date with year, month and day, such as `2026-12-28` or `2026-12-28T09:30:00-03:00` |
| `creator.url` | Recommended | Address of the page | Absolute URL |
| `creator.name` | **At least one**, see above | Name | Text |
| `creator.alternateName` | **At least one**, see above | Another name it is known by | Text |
| `author.url` | Recommended | Address of the page | Absolute URL |
| `author.name` | **At least one**, see above | Name | Text |
| `author.alternateName` | **At least one**, see above | Another name it is known by | Text |
| `interactionStatistic.interactionType` | Recommended | What is counted: likes, views, follows | `Action` |
| `interactionStatistic.userInteractionCount` | Recommended | The number | Number |
| `publication.isLiveBroadcast` | **Required** | Whether it is, was or will be live | True or false |
| `publication.startDate` | **Required** | When it starts | ISO 8601 date with year, month and day, such as `2026-12-28` or `2026-12-28T09:30:00-03:00` |
| `publication.endDate` | Recommended | When it ends | ISO 8601 date with year, month and day, such as `2026-12-28` or `2026-12-28T09:30:00-03:00` |
| `hasPart.name` | **Required** | Name | Text |
| `hasPart.startOffset` | **Required** | Second where the clip starts | Number |
| `hasPart.url` | **Required** | Address of the page | Absolute URL |
| `hasPart.endOffset` | Recommended | Second where the clip ends | Number |
| `potentialAction.target` | **Required** | The address of the action | URL with `{seek_to_second_number}` in it when `target` is not a `EntryPoint` |
| `potentialAction.startOffset-input` | **Required** | Describes the second Google sends | Only `required name=seek_to_second_number` |
| `potentialAction.target.urlTemplate` | Optional | Address the action opens | URL with `{seek_to_second_number}` in it when `target` is a `EntryPoint` |

:::

::: details Inside `itemListElement.item.recipeInstructions.video`, when it is `Clip`

| Property | Level | What it is | Value |
|---|---|---|---|
| `name` | **Required** | Name | Text |
| `startOffset` | **Required** | Second where the clip starts | Number |
| `url` | **Required** | Address of the page | Absolute URL |
| `endOffset` | Optional | Second where the clip ends | Number |

:::

::: details Inside `itemListElement.item.recipeInstructions`, when it is `HowToSection`

| Property | Level | What it is | Value |
|---|---|---|---|
| `name` | **Required** | Name | Text |
| `itemListElement` | **Required** | The steps or directions, in order | `ListItem`, text or `Thing` |

:::

::: details Inside `itemListElement.item.recipeInstructions.itemListElement`, when it is `HowToStep`

Plain text is accepted too. When it is a node:

- At least one of these is **required**: `text` or `itemListElement`.

| Property | Level | What it is | Value |
|---|---|---|---|
| `name` | Recommended | Text of the item | Text |
| `image` | Recommended | Image address, or an image node | Absolute URL |
| `url` | Recommended | Address of the page | Absolute URL |
| `text` | **At least one**, see above | The text | Text |
| `itemListElement` | **At least one**, see above | The items, in order | `ListItem`, text or `Thing` |
| `itemListElement.text` | **Required** | The text | Text |

:::

Inside `itemListElement.item.recipeInstructions.itemListElement.video`: the same rules as inside `itemListElement.item.recipeInstructions.video`.

::: details Inside `itemListElement.item.recipeInstructions.itemListElement`, when it is `HowToSection`

| Property | Level | What it is | Value |
|---|---|---|---|
| `name` | **Required** | Text of the item | Text |
| `itemListElement` | **Required** | The items, in order | `ListItem`, text or `Thing` |

:::

Inside `itemListElement.item.recipeInstructions.itemListElement.itemListElement`: the same rules as inside `itemListElement.item.recipeInstructions.itemListElement`.

Inside `itemListElement.item.video.creator`: the same rules as inside `itemListElement.item.recipeInstructions.video.creator`.

Inside `itemListElement.item.video.author`: the same rules as inside `itemListElement.item.recipeInstructions.video.author`.

Inside `itemListElement.item.video.interactionStatistic`: the same rules as inside `itemListElement.item.recipeInstructions.video.interactionStatistic`.

Inside `itemListElement.item.video.publication`: the same rules as inside `itemListElement.item.recipeInstructions.video.publication`.

Inside `itemListElement.item.video.hasPart`: the same rules as inside `itemListElement.item.recipeInstructions.video.hasPart`.

Inside `itemListElement.item.video.potentialAction`: the same rules as inside `itemListElement.item.recipeInstructions.video.potentialAction`.

::: details Inside `itemListElement.item`, when it is `Restaurant`

| Property | Level | What it is | Value |
|---|---|---|---|
| `image` | **Required** | Image address, or an image node | Absolute URL |
| `name` | **Required** | Name | Text |
| `address` | Recommended | Postal address | `PostalAddress` or text |
| `servesCuisine` | Recommended | Kind of food | Text |

:::
