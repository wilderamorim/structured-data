---
description: Use the package without a framework, with a full page as example.
---

# Plain PHP

The package needs only PHP 8.3 and Composer. This is a complete page, ready for `php -S`:

<<< ../../examples/page.php

The repository has it in `examples/`, with a page that shows every recipe:

```bash
git clone https://github.com/wilderamorim/structured-data
cd structured-data
composer install
php -S localhost:8000 -t examples
```

## Printing

| Method | What it returns |
|---|---|
| `echo $page` or `toScript()` | The whole `<script>` element. |
| `toScript($nonce)` | The same, with a [nonce](./security#content-security-policy). |
| `toJson()` | Only the JSON, for a file or an API. |
| `toArray()` | A PHP array, without `@context`. |
| `meta()` | The [tags of the `<head>`](./meta-tags): title, description, canonical, Open Graph and Twitter. Print it with `echo`. |

Do not build the `<script>` element yourself with `json_encode()`. With its default options, a text with `<!--` and
`<script` in it can break the page. [Security](./security) explains it.

## With a template engine

Twig, Latte and Blade escape what they print, and that would turn the elements into visible text. Tell the engine that
these values are safe HTML:

```twig
{{ page.meta|raw }}
{{ page|raw }}
```

It is safe because the package has already escaped the data for each place.

## Organization in every page

Keep the recipe in one function and call it wherever it is needed:

```php
use ElePHPant\StructuredData\Recipes\Organization;
use ElePHPant\StructuredData\StructuredData;

function store(): Organization
{
    return StructuredData::organization()
        ->url('https://example.com/')
        ->name('Example Store')
        ->logo('https://example.com/logo.png');
}

$article = StructuredData::article()->headline('How to choose running shoes')->publisher(store());
```
