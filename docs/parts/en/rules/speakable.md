Generated from the rules of the `speakable` profile, which follow [this Google page](https://developers.google.com/search/docs/appearance/structured-data/speakable), checked on 2026-12-28.

| Property | Level | What it is | Value |
|---|---|---|---|
| `speakable` | **Required** | The parts to be read aloud | `SpeakableSpecification` or URL |

::: details Inside `speakable`, when it is `SpeakableSpecification`

- At least one of these is **required**: `cssSelector` or `xPath`.

| Property | Level | What it is | Value |
|---|---|---|---|
| `cssSelector` | **At least one**, see above | CSS selector of the part of the page | `CssSelectorType` |
| `xPath` | **At least one**, see above<br>**Not allowed** when `cssSelector` is given | XPath of the part of the page | Text |

:::
