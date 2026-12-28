Generated from the rules of the `article` profile, which follow [this Google page](https://developers.google.com/search/docs/appearance/structured-data/article), checked on 2026-12-28.

| Property | Level | What it is | Value |
|---|---|---|---|
| `author` | Recommended | Who wrote it | `Organization` or `Person` |
| `dateModified` | Recommended | Last change | ISO 8601 date with year, month and day, such as `2026-12-28` or `2026-12-28T09:30:00-03:00` |
| `datePublished` | Recommended | When it was published | ISO 8601 date with year, month and day, such as `2026-12-28` or `2026-12-28T09:30:00-03:00` |
| `headline` | Recommended | Title of the text | Text |
| `image` | Recommended | Image address, or an image node | Absolute URL |
| `author.sameAs` | Optional | Other pages about the same thing, such as profiles | Absolute URL |

::: details Inside `author`

- At least one of these is recommended: `url` or `sameAs`.

| Property | Level | What it is | Value |
|---|---|---|---|
| `name` | Recommended | Name | Text |
| `url` | At least one recommended, see above | Address of the page | Absolute URL |
| `sameAs` | At least one recommended, see above | Other pages about the same thing, such as profiles | Absolute URL |

:::
