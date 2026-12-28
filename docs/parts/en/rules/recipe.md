Generated from the rules of the `recipe` profile, which follow [this Google page](https://developers.google.com/search/docs/appearance/structured-data/recipe), checked on 2026-12-28.

- At least one of these is recommended: `totalTime` or `prepTime`.
- At least one of these is recommended: `totalTime` or `cookTime`.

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

::: details Inside `recipeInstructions`, when it is `HowToStep`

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

::: details Inside `recipeInstructions.video`, when it is `VideoObject`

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

::: details Inside `recipeInstructions.video`, when it is `Clip`

| Property | Level | What it is | Value |
|---|---|---|---|
| `name` | **Required** | Name | Text |
| `startOffset` | **Required** | Second where the clip starts | Number |
| `url` | **Required** | Address of the page | Absolute URL |
| `endOffset` | Optional | Second where the clip ends | Number |

:::

::: details Inside `recipeInstructions`, when it is `HowToSection`

| Property | Level | What it is | Value |
|---|---|---|---|
| `name` | **Required** | Name | Text |
| `itemListElement` | **Required** | The steps or directions, in order | `ListItem`, text or `Thing` |

:::

::: details Inside `recipeInstructions.itemListElement`, when it is `HowToStep`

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

Inside `recipeInstructions.itemListElement.video`: the same rules as inside `recipeInstructions.video`.

::: details Inside `recipeInstructions.itemListElement`, when it is `HowToSection`

| Property | Level | What it is | Value |
|---|---|---|---|
| `name` | **Required** | Text of the item | Text |
| `itemListElement` | **Required** | The items, in order | `ListItem`, text or `Thing` |

:::

Inside `recipeInstructions.itemListElement.itemListElement`: the same rules as inside `recipeInstructions.itemListElement`.

::: details Inside `video`

- At least one of these is recommended: `contentUrl` or `embedUrl`.
- At least one of these is recommended: `creator` or `author`.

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

:::

Inside `video.creator`: the same rules as inside `recipeInstructions.video.creator`.

Inside `video.author`: the same rules as inside `recipeInstructions.video.author`.

Inside `video.interactionStatistic`: the same rules as inside `recipeInstructions.video.interactionStatistic`.

Inside `video.publication`: the same rules as inside `recipeInstructions.video.publication`.

Inside `video.hasPart`: the same rules as inside `recipeInstructions.video.hasPart`.

Inside `video.potentialAction`: the same rules as inside `recipeInstructions.video.potentialAction`.
