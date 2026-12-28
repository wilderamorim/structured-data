---
description: Install the package and put your first structured data on a page.
---

# Getting started

You need PHP 8.3 or newer. Laravel 12 and 13 are supported and optional.

```bash
composer require elephpant/structured-data
```

## Which path is yours?

The package runs in PHP, on the server. What changes is how the result gets to the page:

| Your site | What to use | Guide |
|---|---|---|
| Laravel with Blade or Livewire | `@structuredData` and `@metaTags` in the layout | [Laravel](./laravel) |
| Laravel with Inertia, in Vue or React | The same directives in the root view, or props and the `Head` component | [Inertia](./inertia-livewire#inertia) |
| Next.js, Nuxt or another front end that reads a Laravel API | The API sends the data, the front end prints it | [Separate front end](./separate-frontend) |
| PHP without a framework, or with another one | `echo` | The page below, then [Plain PHP](./plain-php) |

The recipes are the same in all of them, so the first page is a good start for everyone.

## Your first page

Create a file named `index.php` in the folder where you ran Composer, next to `vendor`:

```php
<?php

require __DIR__ . '/vendor/autoload.php';

use ElePHPant\StructuredData\StructuredData;

$page = StructuredData::blogPost()
    ->url('https://example.com/blog/first-marathon')
    ->headline('What I learned from my first marathon')
    ->image('https://example.com/images/marathon.jpg')
    ->datePublished('2026-12-10')
    ->author(name: 'Ann Lee', url: 'https://example.com/authors/ann-lee');

?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>What I learned from my first marathon</title>
    <?= $page ?>

</head>
<body>
    <h1>What I learned from my first marathon</h1>
</body>
</html>
```

A recipe is chosen by what the page is about. This one is for a blog post, and you fill it in with what the page shows.
`<?= $page ?>` prints the recipe, exactly as `echo $page` does.

Start PHP in that folder and open `http://localhost:8000`:

```bash
php -S localhost:8000
```

The page looks like any other. Open its source code (Ctrl+U in most browsers) and you will find one
`<script type="application/ld+json">` element with this inside:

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

## In your project

The element can be anywhere in the HTML of the page. Inside `<head>`, as above, is the usual place.

The same recipe also writes the title, the description and the tags that social networks read. Put `<?= $page->meta() ?>`
in the place of the `<title>` line. [Meta tags](./meta-tags) explains it.

## Check it

`validate()` compares the data with Google's rules and tells you what is missing or wrong. Put this at the end of the
file for a moment:

```php
<?php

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
- [Meta tags](./meta-tags) writes the rest of the `<head>` from the same data.
- [Any schema.org type](./any-type) is for what no recipe covers.
