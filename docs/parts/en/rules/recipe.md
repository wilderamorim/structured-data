Generated from the rules of the `recipe` profile, which follow [this Google page](https://developers.google.com/search/docs/appearance/structured-data/recipe), checked on 2026-12-28.

| Property | What it is | Level | Format |
|---|---|---|---|
| `image` | Image address, or an image node | **Required** | Absolute URL |
| `name` | Name | **Required** |  |
| `aggregateRating` | Average of the ratings on the page | Recommended |  |
| `author` | Who wrote it | Recommended |  |
| `datePublished` | When it was published | Recommended | Full ISO 8601 date |
| `description` | Text about the item | Recommended |  |
| `keywords` | Search words | Recommended |  |
| `nutrition.calories` | Calories in one serving | Recommended |  |
| `recipeCategory` | Kind of dish | Recommended |  |
| `recipeCuisine` | Cuisine, such as Brazilian | Recommended |  |
| `recipeIngredient` | The ingredients | Recommended |  |
| `recipeInstructions` | The steps | Recommended |  |
| `recipeYield` | How many servings it makes | Recommended<br>**Required** when `nutrition.calories` is given |  |
| `video` | Video | Recommended |  |
| `totalTime` | Total time | Recommended: this or `prepTime`<br>Recommended: this or `cookTime` | ISO 8601 duration, such as `PT1H30M` |
| `prepTime` | Time to prepare before cooking | Recommended: this or `totalTime`<br>Recommended when `cookTime` is given | ISO 8601 duration, such as `PT1H30M` |
| `cookTime` | Time on the stove or in the oven | Recommended: this or `totalTime`<br>Recommended when `prepTime` is given | ISO 8601 duration, such as `PT1H30M` |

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

::: details Inside `recipeInstructions`, when it is `HowToStep`

Plain text is accepted too. When it is a node:

| Property | What it is | Level | Format |
|---|---|---|---|
| `name` | Name | Recommended |  |
| `image` | Image address, or an image node | Recommended | Absolute URL |
| `url` | Address of the page | Recommended | Absolute URL |
| `text` | The text | **Required**: this or `itemListElement` |  |
| `itemListElement` | The steps or directions, in order | **Required**: this or `text` |  |
| `itemListElement.text` | The text | **Required** |  |

:::

::: details Inside `recipeInstructions.video`, when it is `VideoObject`

| Property | What it is | Level | Format |
|---|---|---|---|
| `name` | Name | **Required** |  |
| `thumbnailUrl` | Image that stands for the video | **Required** | Absolute URL |
| `uploadDate` | When the video was published | **Required** | Full ISO 8601 date |
| `description` | Text about the item | Recommended |  |
| `duration` | How long it lasts | Recommended | ISO 8601 duration, such as `PT1H30M` |
| `interactionStatistic` | Counters, such as likes and views | Recommended |  |
| `contentUrl` | Address of the file itself | Recommended: this or `embedUrl` | Absolute URL |
| `embedUrl` | Address of the player | Recommended: this or `contentUrl` | Absolute URL |
| `creator` | Who made it | Recommended: this or `author` |  |
| `author` | Who wrote it | Recommended: this or `creator` |  |
| `expires` | When the video goes away | Optional | Full ISO 8601 date |
| `creator.url` | Address of the page | Recommended | Absolute URL |
| `creator.name` | Name | **Required**: this or `alternateName` |  |
| `creator.alternateName` | Another name it is known by | **Required**: this or `name` |  |
| `author.url` | Address of the page | Recommended | Absolute URL |
| `author.name` | Name | **Required**: this or `alternateName` |  |
| `author.alternateName` | Another name it is known by | **Required**: this or `name` |  |
| `interactionStatistic.interactionType` | What is counted: likes, views, follows | Recommended |  |
| `interactionStatistic.userInteractionCount` | The number | Recommended | Number |
| `publication.isLiveBroadcast` | Whether it is, was or will be live | **Required** |  |
| `publication.startDate` | When it starts | **Required** | Full ISO 8601 date |
| `publication.endDate` | When it ends | **Required** | Full ISO 8601 date |
| `hasPart.name` | Name | **Required** |  |
| `hasPart.startOffset` | Second where the clip starts | **Required** | Number |
| `hasPart.url` | Address of the page | **Required** | Absolute URL |
| `hasPart.endOffset` | Second where the clip ends | Recommended | Number |
| `potentialAction.target` | The address of the action | **Required** | URL with `{seek_to_second_number}` in it when `target` is not a `EntryPoint` |
| `potentialAction.startOffset-input` | Describes the second Google sends | **Required** |  |

:::

::: details Inside `recipeInstructions.video`, when it is `Clip`

| Property | What it is | Level | Format |
|---|---|---|---|
| `name` | Name | **Required** |  |
| `startOffset` | Second where the clip starts | **Required** | Number |
| `url` | Address of the page | **Required** | Absolute URL |
| `endOffset` | Second where the clip ends | Optional | Number |

:::

::: details Inside `recipeInstructions`, when it is `HowToSection`

| Property | What it is | Level | Format |
|---|---|---|---|
| `name` | Name | **Required** |  |
| `itemListElement` | The steps or directions, in order | **Required** |  |

:::

::: details Inside `recipeInstructions.itemListElement`, when it is `HowToStep`

Plain text is accepted too. When it is a node:

| Property | What it is | Level | Format |
|---|---|---|---|
| `name` | Text of the item | Recommended |  |
| `image` | Image address, or an image node | Recommended | Absolute URL |
| `url` | Address of the page | Recommended | Absolute URL |
| `text` | The text | **Required**: this or `itemListElement` |  |
| `itemListElement` | The items, in order | **Required**: this or `text` |  |
| `itemListElement.text` | The text | **Required** |  |

:::

Inside `recipeInstructions.itemListElement.video`: the same rules as inside `recipeInstructions.video`.

::: details Inside `recipeInstructions.itemListElement`, when it is `HowToSection`

| Property | What it is | Level | Format |
|---|---|---|---|
| `name` | Text of the item | **Required** |  |
| `itemListElement` | The items, in order | **Required** |  |

:::

Inside `recipeInstructions.itemListElement.itemListElement`: the same rules as inside `recipeInstructions.itemListElement`.

::: details Inside `video`

| Property | What it is | Level | Format |
|---|---|---|---|
| `name` | Name | **Required** |  |
| `thumbnailUrl` | Image that stands for the video | **Required** | Absolute URL |
| `uploadDate` | When the video was published | **Required** | Full ISO 8601 date |
| `description` | Text about the item | Recommended |  |
| `duration` | How long it lasts | Recommended | ISO 8601 duration, such as `PT1H30M` |
| `interactionStatistic` | Counters, such as likes and views | Recommended |  |
| `contentUrl` | Address of the file itself | Recommended: this or `embedUrl` | Absolute URL |
| `embedUrl` | Address of the player | Recommended: this or `contentUrl` | Absolute URL |
| `creator` | Who made it | Recommended: this or `author` |  |
| `author` | Who wrote it | Recommended: this or `creator` |  |
| `expires` | When the video goes away | Optional | Full ISO 8601 date |

:::

Inside `video.creator`: the same rules as inside `recipeInstructions.video.creator`.

Inside `video.author`: the same rules as inside `recipeInstructions.video.author`.

Inside `video.interactionStatistic`: the same rules as inside `recipeInstructions.video.interactionStatistic`.

Inside `video.publication`: the same rules as inside `recipeInstructions.video.publication`.

Inside `video.hasPart`: the same rules as inside `recipeInstructions.video.hasPart`.

Inside `video.potentialAction`: the same rules as inside `recipeInstructions.video.potentialAction`.
