# Rule files

Each `*.php` file in this directory is one validation **profile**: the rules of one Google format. The file name,
without `.php`, is the profile name (`product-snippet.php` is the `product-snippet` profile). Recipes declare the
profile they follow.

A file returns an array. Unknown keys and unknown types are rejected when the profile is loaded, and the test suite
loads every bundled file.

```php
<?php

declare(strict_types=1);

return [
    // Metadata
    'types' => ['JobPosting'],          // schema.org types; subtypes match too
    'source' => 'https://developers.google.com/search/docs/appearance/structured-data/job-posting',
    'checked' => '2026-12-28',          // day the rules were compared with that page (Y-m-d)
    'notice' => 'Text reported for every node the profile applies to.', // a string or a list; optional
    'additive' => false,
    'auto' => true,
    'when' => [],

    // Rules
    'required' => ['title', 'description', 'hiringOrganization.name'],
    'recommended' => ['validThrough'],
    'oneOf' => [['identifier', 'url']],
    'recommendedOneOf' => [['baseSalary', 'estimatedSalary']],
    'minItems' => ['jobLocation' => 1],
    'dates' => ['datePosted'],
    'urls' => ['applicationContact.url'],
    'conditional' => [
        ['if' => ['path' => 'jobLocationType', 'equals' => 'TELECOMMUTE'],
         'then' => ['required' => ['applicantLocationRequirements']]],
    ],
    'nested' => [
        'jobLocation' => ['required' => ['address']],
        'baseSalary' => [
            ['types' => ['MonetaryAmount'], 'required' => ['currency', 'value']],
        ],
    ],
];
```

`types`, `source` and `checked` are mandatory; everything else is optional.

After changing a rule, run `composer docs`: the property tables of the documentation are written from these files.

Rules that several profiles use live in `shared/`; those files are fragments, not profiles.

## Which profile applies

- Only top-level nodes get profiles. A nested node follows the `nested` rules of the node that contains it.
- Among the profiles that match a node, those for a more specific type win: a `LocalBusiness` profile hides an
  `Organization` profile for a restaurant.
- Among the remaining ones, the least demanding applies (fewest `required` and `oneOf` entries, nested ones included,
  then name). What the others require is reported as notices.
- `validate(profile: 'name')` forces a profile; `when` and `auto` are then ignored.
- A node that another node references, the first one aside, only reports errors from its automatic profiles, plus one
  `supporting_node` notice. A forced profile keeps its warnings.

| Key | Meaning |
|---|---|
| `additive` | `true`: applies on top of the main profile instead of competing with it (speakable, paywalled content). |
| `stub` | Property names. A node with exactly these, such as a variant listed only by group and URL, gets no automatic profile. |
| `auto` | `false`: only applies when asked for by name. |
| `when` | List of conditions that must all hold for the profile to be chosen automatically. |

## Rules

These keys work at the top of a file, inside `then` and inside `nested`.

| Key | Value | Result |
|---|---|---|
| `required` | list of paths | error for each missing one |
| `requiredExceptLast` | list of paths, only inside `nested` | error for each missing one, on every item of the list but the last |
| `recommended` | list of paths | warning for each missing one |
| `oneOf` | list of groups of paths | error when a whole group is missing |
| `recommendedOneOf` | list of groups of paths | warning when a whole group is missing |
| `minItems` | path => minimum | error when the property is there with fewer items; add it to `required` if it must exist |
| `maxItems` | path => maximum | error when the property has more items |
| `unique` | list of paths | error for each value that repeats one found before at the same path |
| `dates` | list of paths | error unless the value is a full ISO 8601 date or date-time |
| `urls` | list of paths | error for a text value that is not an absolute URL |
| `patterns` | path => regular expression | error for a value that is not text matching it |
| `recommendedPatterns` | path => regular expression | the same, as a warning |
| `forbidden` | list of paths | error for each one that is there |
| `greaterThan` | path => number | error for a value that is not a number above it |
| `numbers` | list of paths | error for a value that is not a number |
| `wholeNumbers` | list of paths | error for a value that is not a whole number, zero or more |
| `between` | path => [lowest, highest] | error for a value that is not a number in the range |
| `sameType` | path => list of types | error when the values of the path are not all of the same one of these types (subtypes count) |
| `conditional` | list of `['if' => condition, 'then' => rules]` | the rules apply when the condition holds |
| `nested` | path => rules, or a list of rules | applies to each value of the path, only when it is there |
| `allowText` | `true`, only inside `nested` | plain text is accepted instead of a node |

A value counts as missing when it is `null`, `''` or an empty list. `0` and `false` are values.

### Paths

A path is a property name or names joined by dots, such as `offers.price`. It goes through every item of a list and
follows `{"@id": …}` references to nodes of the same document; what lies behind an unknown reference is not checked.
In `required` and `recommended`, a dotted path demands the whole chain: `offers.price` is missing when `offers` is.
To ask for `price` only when there is an offer, use `nested`. `@type` can be used as the last segment.

### Nested rules

Plain text where a node is expected (`"author": "Ann"`) reports the required properties as missing, unless the set has
`allowText`. Its `oneOf` groups are reported too.

A set may have `types`, to apply only to values of those types (subtypes included). Give a list of sets to treat
alternatives differently:

```php
'nested' => [
    'offers' => [
        ['types' => ['Offer'], 'required' => ['price']],
        ['types' => ['AggregateOffer'], 'required' => ['lowPrice', 'priceCurrency']],
    ],
],
```

When several sets match, the one for the more specific type wins (an `AggregateOffer` is also an `Offer`, and only
gets the `AggregateOffer` set). A value without `@type` gets the first set of the list. A value of another type is not
checked.

### Conditions

A condition has a `path` and exactly one test. It holds when any value found at the path passes. A list of paths looks
at the values of all of them. Inside `nested`, the path starts at the nested node.

| Test | Holds when |
|---|---|
| `'present' => true` / `false` | the path has a value / has none |
| `'equals' => 'x'` or `['x', 'y']` | a value is identical to one of these |
| `'lacks' => 'x'` or a list | no value is identical to one of these, or there is no value |
| `'only' => ['x', 'y']` | there are values and all are among these (`@type` only `VideoGame`) |
| `'lacksItem' => ['with' => [...], 'without' => [...]]` | no item has all the `with` properties and none of the `without` ones |
| `'type' => 'Course'` or a list | a value is a node of one of these types, or a subtype |
| `'lacksType' => 'Country'` or a list | no value is a node of one of these types, or there is no value |
| `'greaterThan' => 0` | a value is a number, or numeric text, above this one |

```php
// Breadcrumb: every item needs a URL, except the current page.
'nested' => ['itemListElement' => ['required' => ['name', 'position'], 'requiredExceptLast' => ['item']]],

// Software app: a currency is only needed for a paid offer.
'nested' => ['offers' => [
    'required' => ['price'],
    'conditional' => [['if' => ['path' => 'price', 'greaterThan' => 0], 'then' => ['required' => ['priceCurrency']]]],
]],
```

"Last" means last in list order; a single value that is not a list is the last one.

## Checks that need no rule

For every node, nested ones included: unknown types and properties are warnings (`mathExpression-input` and
`startOffset-input` are accepted), and the well known date properties (`datePublished`, `startDate`, `uploadDate`…) and
URL properties (`url`, `image`, `logo`, `sameAs`…) are checked. Those default date checks also accept `2026` and
`2026-12`; list a path in `dates` to demand a full date.
