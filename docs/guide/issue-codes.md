---
description: Every code a validation report can have, what it means and how to fix it.
---

# Issue codes

Each issue of a [report](./validation) has a `code` that does not change with the message, so your program can rely on it.

## Missing properties

| Code | Level | Meaning | How to fix it |
|---|---|---|---|
| `missing_required` | Error | Google requires this property. | Give the value. If you do not have it, the page is not ready for this format. |
| `missing_one_of` | Error | At least one of the properties in the path is required. | Give one of them. |
| `missing_recommended` | Warning | Google recommends this property. | Give it if the page shows it. Otherwise ignore the warning. |
| `min_items` | Error | The list has fewer items than Google asks for. | Add the ones that are on the page, or leave the markup out. |
| `max_items` | Error | The list has more items than Google allows. | Keep one of them. |

A path with bars, such as `review|aggregateRating|offers`, lists the alternatives.

## Wrong values

| Code | Level | Meaning | How to fix it |
|---|---|---|---|
| `invalid_date` | Error | The date is not in ISO 8601. | Write `2026-12-28` or `2026-12-28T09:30:00-03:00`, or pass a `DateTimeInterface`. |
| `invalid_url` | Error | The address is not absolute. | Start it with `https://`. |
| `invalid_format` | Error or warning | The value is not one of those Google accepts, or not in the expected form. | See the Value column on the page of the recipe. |
| `invalid_value` | Error | The value has to be a number, a whole number, or a number above a limit or in a range. | Write `399.90`, not `R$ 399,90`. |
| `duplicate_value` | Error | A value that has to be unique is repeated, such as the address of two items of a carousel. | Give each item its own. |
| `mixed_types` | Error | The items of a carousel are of different types. | Keep one type in each list. |
| `not_allowed` | Error | The property cannot be used here. | Remove it, or remove the one it conflicts with. |
| `unsupported_value` | Error | The value has no form in JSON, such as an arbitrary object or an infinite number. | Pass text, numbers, booleans, dates, nodes or lists of them. |

## Vocabulary

| Code | Level | Meaning | How to fix it |
|---|---|---|---|
| `missing_type` | Warning | The node has no `@type`. | Say what it is. |
| `unknown_type` | Warning | The type is not in schema.org. | Look for a typo. Types are case sensitive: `BlogPosting`. |
| `unknown_property` | Warning | schema.org does not have this property for this type. | Look for a typo, or check the page of the type on schema.org. |
| `prefixed_property` | Notice | A property is written as `schema:name` or with its full address. | The validator does not interpret these. Use the plain name. |
| `types_omitted` | Notice | A node has more types than are checked. | Keep the ones that describe it. |

## Profiles

| Code | Level | Meaning | How to fix it |
|---|---|---|---|
| `unknown_profile` | Error | There is no profile with the name you asked for. | The recipe pages list the names. |
| `profile_mismatch` | Error | The data has no node of the type the profile is for. | Check that you asked for the right profile. |
| `notice` | Notice | Something about the format, such as where Google shows it. | Nothing. |
| `supporting_node` | Notice | Recommendations for a node that others point to were left out. | Nothing. Validate that node alone to see them. |

## Head tags

These come from `meta()->validate()`, on the [meta tags](./meta-tags#check-it). It also uses `invalid_url` and
`missing_recommended`, from the tables above.

| Code | Level | Meaning | How to fix it |
|---|---|---|---|
| `missing_image_alt` | Warning | An image has no alternative text. | Say what it shows: `image(url, alt: '...')`, or a `caption` in the `ImageObject` of the recipe. |
| `invalid_hreflang` | Error | The language code does not exist in the form Google reads. | Write `pt`, `pt-BR` or `x-default`. The country of `en-UK` is `GB`. |
| `duplicate_hreflang` | Error | One language has two addresses. | Keep one. |
| `missing_self_hreflang` | Warning | The list of languages does not have this page. | Add it: each version lists itself too. |
| `invalid_locale` | Warning | `og:locale` is not a language and a country. | Write `pt_BR`. |
| `type_mismatch` | Warning | There are `article:*` or `profile:*` tags on a page of another type. | Change `type()`, or remove them. |

## Reading pages and files

| Code | Level | Meaning | How to fix it |
|---|---|---|---|
| `no_json_ld` | Notice | The HTML has no JSON-LD. | Check that the page prints it. |
| `invalid_json` | Error | A block is not valid JSON. | Fix the JSON. The path says which block: `script[0]` is the first. |
| `empty_json_ld` | Error | A block has no node. | Remove it or fill it in. |
| `converted_encoding` | Notice | The page is not in UTF-8 and was converted. | Nothing, although UTF-8 is better. |
| `unsupported_encoding` | Error | The charset of the page cannot be converted. | Install `ext-iconv`, or serve the page in UTF-8. |
| `input_too_large` | Error | The input is over the [limits](./limitations#reading-pages). | Send only the JSON-LD, or a smaller page. |
| `too_many_issues` | Error | There was too much to check and the validator stopped. | Fix the first issues and run it again. |
| `warnings_omitted` | Notice | There are more warnings than the ones listed. | Fix the first ones and run it again. |
