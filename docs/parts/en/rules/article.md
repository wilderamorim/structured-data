Generated from the rules of the `article` profile, which follow [this Google page](https://developers.google.com/search/docs/appearance/structured-data/article), checked on 2026-12-28.

| Property | What it is | Level | Format |
|---|---|---|---|
| `author` | Who wrote it | Recommended |  |
| `dateModified` | Last change | Recommended | Full ISO 8601 date |
| `datePublished` | When it was published | Recommended | Full ISO 8601 date |
| `headline` | Title of the text | Recommended |  |
| `image` | Image address, or an image node | Recommended | Absolute URL |
| `author.sameAs` | Other pages about the same thing, such as profiles | Optional | Absolute URL |

::: details Inside `author`

| Property | What it is | Level | Format |
|---|---|---|---|
| `name` | Name | Recommended |  |
| `url` | Address of the page | Recommended: this or `sameAs` | Absolute URL |
| `sameAs` | Other pages about the same thing, such as profiles | Recommended: this or `url` | Absolute URL |

:::
