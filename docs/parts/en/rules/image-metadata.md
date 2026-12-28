Generated from the rules of the `image-metadata` profile, which follow [this Google page](https://developers.google.com/search/docs/appearance/structured-data/image-license-metadata), checked on 2026-12-28.

| Property | What it is | Level | Format |
|---|---|---|---|
| `acquireLicensePage` | Page where someone can get a licence | Recommended | Absolute URL |
| `creator` | Who made it | Recommended<br>**Required**: this or `creditText`, `copyrightNotice`, `license` |  |
| `creditText` | Who gets the credit | Recommended<br>**Required**: this or `creator`, `copyrightNotice`, `license` |  |
| `copyrightNotice` | Copyright text | Recommended<br>**Required**: this or `creator`, `creditText`, `license` |  |
| `license` | Page with the licence | Recommended<br>**Required**: this or `creator`, `creditText`, `copyrightNotice` | Absolute URL |
| `contentUrl` | Address of the file itself | **Required**: this or `url` | Absolute URL |
| `url` | Address of the page | **Required**: this or `contentUrl` | Absolute URL |

::: details Inside `creator`

| Property | What it is | Level | Format |
|---|---|---|---|
| `name` | Name | Recommended |  |

:::
