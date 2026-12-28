Generated from the rules of the `job-posting` profile, which follow [this Google page](https://developers.google.com/search/docs/appearance/structured-data/job-posting), checked on 2026-12-28.

| Property | Level | What it is | Value |
|---|---|---|---|
| `datePosted` | **Required** | When the job was published | ISO 8601 date with year, month and day, such as `2026-12-28` or `2026-12-28T09:30:00-03:00` |
| `description` | **Required** | The whole job description, in HTML | Text or `TextObject` |
| `hiringOrganization` | **Required** | The company that is hiring | `Organization` or `Person` |
| `title` | **Required** | The job title | Text |
| `baseSalary` | Recommended | What the employer pays | `MonetaryAmount`, number or `PriceSpecification` |
| `directApply` | Recommended | Whether people can apply on this page | True or false |
| `employmentType` | Recommended | Full time, part time, contract and so on | One of `FULL_TIME`, `PART_TIME`, `CONTRACTOR`, `TEMPORARY`, `INTERN`, `VOLUNTEER`, `PER_DIEM`, `OTHER` |
| `identifier` | Recommended | The number of the job in the company | `PropertyValue`, text or URL |
| `validThrough` | Recommended | When the job expires | ISO 8601 date with year, month and day, such as `2026-12-28` or `2026-12-28T09:30:00-03:00` |
| `jobLocationType` | Optional | Marks a fully remote job | Only `TELECOMMUTE` |
| `jobLocation` | **Required** when `jobLocationType` is missing<br>**Required** when `jobLocationType` is given and `applicantLocationRequirements` is not a `Country` | Where the person works | `Place` |
| `applicantLocationRequirements` | Recommended when `jobLocationType` is given | Where applicants of a remote job may live | `AdministrativeArea` |
| `experienceRequirements` | **Required** when `experienceInPlaceOfEducation` is `true` | Experience asked for | `OccupationalExperienceRequirements` or text |
| `educationRequirements` | **Required** when `experienceInPlaceOfEducation` is `true` | Education asked for | `EducationalOccupationalCredential` or text |

::: details Inside `hiringOrganization`

| Property | Level | What it is | Value |
|---|---|---|---|
| `name` | **Required** | Name | Text |

:::

::: details Inside `jobLocation`

| Property | Level | What it is | Value |
|---|---|---|---|
| `address` | **Required** | Postal address | `PostalAddress` or text |

:::

::: details Inside `jobLocation.address`

| Property | Level | What it is | Value |
|---|---|---|---|
| `addressCountry` | **Required** | Country | `Country` or text |
| `addressLocality` | Recommended | City | Text |
| `addressRegion` | Recommended | State or region | `AdministrativeArea` or text |
| `postalCode` | Recommended | Postal code | Text |
| `streetAddress` | Recommended | Street and number | Text |

:::

::: details Inside `applicantLocationRequirements`

| Property | Level | What it is | Value |
|---|---|---|---|
| `name` | **Required** | Name | Text |

:::

::: details Inside `baseSalary`

| Property | Level | What it is | Value |
|---|---|---|---|
| `currency` | Recommended | Currency | Text |
| `value` | Recommended | The value | True or false, number, `QualitativeValue`, `StructuredValue` or text |

:::

::: details Inside `baseSalary.value`

- At least one of these is recommended: `value` or `minValue`.

| Property | Level | What it is | Value |
|---|---|---|---|
| `unitText` | Recommended | Pay period: hour, month, year | One of `HOUR`, `DAY`, `WEEK`, `MONTH`, `YEAR` |
| `value` | At least one recommended, see above | The value | Number |
| `minValue` | At least one recommended, see above | Lowest value | Number |
| `maxValue` | Optional | Highest value | Number |

:::

::: details Inside `educationRequirements`

Plain text is accepted too. When it is a node:

| Property | Level | What it is | Value |
|---|---|---|---|
| `credentialCategory` | Optional | Level of education asked for | One of `high school`, `associate degree`, `bachelor degree`, `professional certificate`, `postgraduate degree` |

:::

::: details Inside `experienceRequirements`

Plain text is accepted too. When it is a node:

| Property | Level | What it is | Value |
|---|---|---|---|
| `monthsOfExperience` | Optional | Months of experience | Number |

:::
