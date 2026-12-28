Generated from the rules of the `course` profile, which follow [this Google page](https://developers.google.com/search/docs/appearance/structured-data/course), checked on 2026-12-28.

| Property | Level | What it is | Value |
|---|---|---|---|
| `description` | **Required** | Text about the item | Text or `TextObject` |
| `name` | **Required** | Name | Text |
| `provider` | Recommended | Who offers the course | `Organization` or `Person` |

::: details Inside `provider`

Plain text is accepted too. When it is a node:

| Property | Level | What it is | Value |
|---|---|---|---|
| `name` | Recommended | Name | Text |

:::
