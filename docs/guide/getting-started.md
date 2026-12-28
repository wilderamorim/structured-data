---
description: Install the package and put your first structured data on a page.
---

# Getting started

You need PHP 8.3 or newer. Laravel 12 and 13 are supported and optional.

```bash
composer require elephpant/structured-data
```

## Your first block

Pick the recipe that matches the page, fill it in with what the page shows and print it. This is a blog post:

```php
use ElePHPant\StructuredData\StructuredData;

$page = StructuredData::blogPost()
    ->url('https://example.com/blog/first-marathon')
    ->headline('What I learned from my first marathon')
    ->image('https://example.com/images/marathon.jpg')
    ->datePublished('2026-12-10')
    ->author(name: 'Ann Lee', url: 'https://example.com/authors/ann-lee');

echo $page;
```

It prints one `<script type="application/ld+json">` element with this inside:

```json
{
  "@context": "https://schema.org",
  "@type": "BlogPosting",
  "@id": "https://example.com/blog/first-marathon#blog-posting",
  "url": "https://example.com/blog/first-marathon",
  "headline": "What I learned from my first marathon",
  "image": "https://example.com/images/marathon.jpg",
  "datePublished": "2026-12-10",
  "author": {
    "@type": "Person",
    "name": "Ann Lee",
    "url": "https://example.com/authors/ann-lee"
  }
}
```

::: tip About the JSON on this site
The package prints the JSON in one line, and writes characters such as `<` and `&` as codes that are safe inside a
page. The examples here show the same data with line breaks.
:::

## Where to put it

Anywhere in the HTML of the page. Inside `<head>` is the usual place:

<!-- no-test: an illustration -->
```html
<head>
    <title>What I learned from my first marathon</title>
    <?= $page ?>
</head>
```

In Laravel there is a Blade directive for this. See [Laravel](./laravel).

## Check it

`validate()` compares the data with Google's rules and tells you what is missing or wrong:

```php
$report = $page->validate();

echo $report->passes() ? 'No errors' : 'There are errors', "\n";
echo $report;
```

```text
No errors
[warning] dateModified: Missing recommended property "dateModified". (article)
```

An error means a required property is missing or a value is wrong. A warning is a recommendation. If you do not have
the information, leave it out: never invent a value to silence a warning. [Validation](./validation) explains the
report.

When the page is online, open it in Google's [Rich Results Test](https://search.google.com/test/rich-results) too. It
is the only tool that says how Google itself reads the page.

## Next

- [Choosing a recipe](./choosing-a-recipe) lists all of them.
- [How recipes work](./recipes) shows how to fill one in from an array or a model.
- [Any schema.org type](./any-type) is for what no recipe covers.
