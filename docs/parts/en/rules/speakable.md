Generated from the rules of the `speakable` profile, which follow [this Google page](https://developers.google.com/search/docs/appearance/structured-data/speakable), checked on 2026-12-28.

| Property | What it is | Level | Format |
|---|---|---|---|
| `speakable` | The parts to be read aloud | **Required** |  |

::: details Inside `speakable`, when it is `SpeakableSpecification`

| Property | What it is | Level | Format |
|---|---|---|---|
| `cssSelector` | CSS selector of the part of the page | **Required**: this or `xPath` |  |
| `xPath` | XPath of the part of the page | **Required**: this or `cssSelector`<br>**Not allowed** when `cssSelector` is given |  |

:::
