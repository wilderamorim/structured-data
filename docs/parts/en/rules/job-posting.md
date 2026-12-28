Generated from the rules of the `job-posting` profile, which follow [this Google page](https://developers.google.com/search/docs/appearance/structured-data/job-posting), checked on 2026-12-28.

| Property | What it is | Level | Format |
|---|---|---|---|
| `datePosted` | When the job was published | **Required** | Full ISO 8601 date |
| `description` | The whole job description, in HTML | **Required** |  |
| `hiringOrganization` | The company that is hiring | **Required** |  |
| `title` | The job title | **Required** |  |
| `baseSalary` | What the employer pays | Recommended |  |
| `directApply` | Whether people can apply on this page | Recommended |  |
| `employmentType` | Full time, part time, contract and so on | Recommended | One of `FULL_TIME`, `PART_TIME`, `CONTRACTOR`, `TEMPORARY`, `INTERN`, `VOLUNTEER`, `PER_DIEM`, `OTHER` |
| `identifier` | The number of the job in the company | Recommended |  |
| `validThrough` | When the job expires | Recommended | Full ISO 8601 date |
| `jobLocationType` | Marks a fully remote job | Optional | Only `TELECOMMUTE` |
| `jobLocation` | Where the person works | **Required** when `jobLocationType` is missing<br>**Required** when `jobLocationType` is given and `applicantLocationRequirements` is not a `Country` |  |
| `applicantLocationRequirements` | Where applicants of a remote job may live | Recommended when `jobLocationType` is given |  |
| `experienceRequirements` | Experience asked for | **Required** when `experienceInPlaceOfEducation` is `true` |  |
| `educationRequirements` | Education asked for | **Required** when `experienceInPlaceOfEducation` is `true` |  |

::: details Inside `hiringOrganization`

| Property | What it is | Level | Format |
|---|---|---|---|
| `name` | Name | **Required** |  |

:::

::: details Inside `jobLocation`

| Property | What it is | Level | Format |
|---|---|---|---|
| `address` | Postal address | **Required** |  |

:::

::: details Inside `jobLocation.address`

| Property | What it is | Level | Format |
|---|---|---|---|
| `addressCountry` | Country | **Required** |  |
| `addressLocality` | City | Recommended |  |
| `addressRegion` | State or region | Recommended |  |
| `postalCode` | Postal code | Recommended |  |
| `streetAddress` | Street and number | Recommended |  |

:::

::: details Inside `applicantLocationRequirements`

| Property | What it is | Level | Format |
|---|---|---|---|
| `name` | Name | **Required** |  |

:::

::: details Inside `baseSalary`

| Property | What it is | Level | Format |
|---|---|---|---|
| `currency` | Currency | Recommended |  |
| `value` | The value | Recommended |  |

:::

::: details Inside `baseSalary.value`

| Property | What it is | Level | Format |
|---|---|---|---|
| `unitText` | Pay period: hour, month, year | Recommended | One of `HOUR`, `DAY`, `WEEK`, `MONTH`, `YEAR` |
| `value` | The value | Recommended: this or `minValue` | Number |
| `minValue` | Lowest value | Recommended: this or `value` | Number |
| `maxValue` | Highest value | Optional | Number |

:::

::: details Inside `educationRequirements`

Plain text is accepted too. When it is a node:

| Property | What it is | Level | Format |
|---|---|---|---|
| `credentialCategory` | Level of education asked for | Optional | One of `high school`, `associate degree`, `bachelor degree`, `professional certificate`, `postgraduate degree` |

:::

::: details Inside `experienceRequirements`

Plain text is accepted too. When it is a node:

| Property | What it is | Level | Format |
|---|---|---|---|
| `monthsOfExperience` | Months of experience | Optional | Number |

:::
