---
description: Check your structured data, or the data of any page, against Google's rules, and read the report.
---

# Validation

`validate()` compares the data with the rules in Google's documentation. Every rule in the package has the address of
the page it comes from and the day it was checked.

```php
use ElePHPant\StructuredData\StructuredData;

$event = StructuredData::event()
    ->name('Night Run 2027')
    ->startDate('13/03/2027')
    ->image('/images/night-run.jpg');

$report = $event->validate();

echo $report->passes() ? 'passes' : 'does not pass', "\n\n", implode("\n", $report->errors());
```

```text
does not pass

[error] location: Missing required property "location". (event)
[error] location.address: Missing required property "location.address". (event)
[error] startDate: "startDate" is not an ISO 8601 date: "13/03/2027". (event)
[error] image: "image" is not an absolute URL: "/images/night-run.jpg".
```

## The three levels

| Level | Meaning | What to do |
|---|---|---|
| Error | A required property is missing, or a value is wrong. | Fix it. The page cannot have the rich result like this. |
| Warning | A recommended property is missing, or a name is not in schema.org. | Add it if you have the information. |
| Notice | Something to know, such as a format Google no longer shows. | Nothing. |

`passes()` is about errors only. `errors()`, `warnings()`, `notices()` and `issues()` return lists of `Issue` objects:

```php
$issue = $report->errors()[0];

echo $issue->code, "\n";    // for your program, see the list of issue codes
echo $issue->path, "\n";    // where: "offers[1].price" is the price of the second offer
echo $issue->message, "\n"; // for people
echo $issue->source;        // the Google page with the rule
```

```text
missing_required
location
Missing required property "location".
https://developers.google.com/search/docs/appearance/structured-data/event
```

[Issue codes](./issue-codes) explains each code and how to fix it.

`validate()` never throws because of bad data. When you prefer an exception, nodes, recipes and graphs have `assertValid()`. A recipe uses the rules of its own
profile:

```php
use ElePHPant\StructuredData\Schema;
use ElePHPant\StructuredData\Validation\ValidationException;

try {
    Schema::product()->assertValid();
} catch (ValidationException $exception) {
    echo $exception->report->errors()[0];
}
```

```text
[error] name: Missing required property "name". (product-snippet)
```

## Which rules are used

The rules of each Google format are a profile, such as `product-snippet`. A recipe knows its own. For other data the
package chooses by the type of each node, and takes the least demanding profile when several fit. You can ask for one:

```php
use ElePHPant\StructuredData\StructuredData;

$product = StructuredData::product()->name('Runner One')->offer(399.90, 'BRL');

echo count($product->validate()->errors()), ' errors as a product snippet', "\n";
echo count($product->validate('merchant-listing')->errors()), ' errors as a merchant listing';
```

```text
0 errors as a product snippet
1 errors as a merchant listing
```

The recipe pages name the profiles they use.

::: warning Lists are not checked as carousels by themselves
Many lists are not meant to be a carousel, and nothing in an `ItemList` tells the difference. `carousel()` and
`courseList()` use the right rules when you call `validate()` on them. For a list inside a `Graph`, or read from a page,
ask for the profile: `validate('carousel')`, `validate('carousel-beta')` or `validate('course-list')`.
:::

A node that another one points to, such as the publisher of an article, reports its errors but not its recommendations.
Google recommends about twenty properties for an organization, and repeating them on every article would hide the
warnings that matter. Validate the organization alone to see them.

## Data from anywhere

The validator reads JSON-LD that this package did not write:

```php
use ElePHPant\StructuredData\Validation\Validator;

$html = '<script type="application/ld+json">{"@context": "https://schema.org", "@type": "Movie", "name": "The Long Run"}</script>';

$report = (new Validator())->validateHtml($html);

echo implode("\n", $report->errors());
```

```text
[error] image: Missing required property "image". (movie)
```

Use `validateJson()` for a JSON text and `validate()` for a decoded array. To get the data without checking it:

```php
use ElePHPant\StructuredData\Reader;

$documents = Reader::fromHtml($html);

echo $documents[0]['name'];
```

```text
The Long Run
```

Only JSON-LD is read, not Microdata or RDFa. Inputs over 10 MB are refused, and there are
[other limits](./limitations#reading-pages) for data you do not control.

## In your tests

The package has an assertion for PHPUnit, which also works in Pest:

```php
use ElePHPant\StructuredData\StructuredData;
use ElePHPant\StructuredData\Testing\StructuredDataAssertions;
use PHPUnit\Framework\TestCase;

final class ProductPageTest extends TestCase
{
    use StructuredDataAssertions;

    public function testStructuredData(): void
    {
        $html = '<html><head>' . StructuredData::website()->name('Example')->url('https://example.com/') . '</head></html>';

        self::assertValidStructuredData($html);
    }
}
```

<!-- php
(new ProductPageTest('testStructuredData'))->testStructuredData();
-->

It takes HTML, a JSON text, a node, a graph or a recipe, which is checked with its own profile. A page without any
JSON-LD fails. In Laravel, give it the content of a
response: `self::assertValidStructuredData($this->get('/shoes/runner-one')->getContent())`.

The [meta tags](./meta-tags#in-your-tests) have assertions of their own: `assertValidMeta()`, `assertMetaTag()` and
`assertNoMetaTag()`.

## What no validator can tell you

That the data matches what the page shows, that the reviews are real, or that Google will show the result. The general
[guidelines](./what-is-structured-data#rules-to-follow) are yours to follow. After publishing, use the
[Rich Results Test](https://search.google.com/test/rich-results) and the reports in Search Console.
