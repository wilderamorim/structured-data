Generated from the rules of the `image-metadata` profile, which follow [this Google page](https://developers.google.com/search/docs/appearance/structured-data/image-license-metadata), checked on 2026-12-28.

- At least one of these is **required**: `contentUrl` or `url`.
- At least one of these is **required**: `creator`, `creditText`, `copyrightNotice` or `license`.

| Property | Level | What it is | Value |
|---|---|---|---|
| `acquireLicensePage` | Recommended | Page where someone can get a licence | Absolute URL |
| `creator` | Recommended<br>**At least one**, see above | Who made it | `Organization` or `Person` |
| `creditText` | Recommended<br>**At least one**, see above | Who gets the credit | Text |
| `copyrightNotice` | Recommended<br>**At least one**, see above | Copyright text | Text |
| `license` | Recommended<br>**At least one**, see above | Page with the licence | Absolute URL |
| `contentUrl` | **At least one**, see above | Address of the file itself | Absolute URL |
| `url` | **At least one**, see above | Address of the page | Absolute URL |

::: details Inside `creator`

| Property | Level | What it is | Value |
|---|---|---|---|
| `name` | Recommended | Name | Text |

:::
