# Structured Data

[![CI](https://github.com/wilderamorim/structured-data/actions/workflows/ci.yml/badge.svg)](https://github.com/wilderamorim/structured-data/actions/workflows/ci.yml)
[![Latest version](https://img.shields.io/packagist/v/elephpant/structured-data.svg)](https://packagist.org/packages/elephpant/structured-data)
[![License](https://img.shields.io/badge/license-MIT-0f766e.svg)](LICENSE)

Structured data tells search engines what a page is about: that this number is a price, that this date is when the
event starts. This package writes it for PHP and Laravel, as [schema.org](https://schema.org) JSON-LD, and checks it
against Google's rules.

**[Documentation](https://wilderamorim.github.io/structured-data/)** ·
[Documentação em português](https://wilderamorim.github.io/structured-data/pt/)

![A person sees a product page. A program reads the same facts with a label on each one.](docs/public/person-and-program.svg)

## In 30 seconds

```bash
composer require elephpant/structured-data
```

```php
require __DIR__ . '/vendor/autoload.php'; // your framework already does this

use ElePHPant\StructuredData\StructuredData;

$product = StructuredData::product()
    ->name('Runner One')
    ->image('https://example.com/images/runner-one.jpg')
    ->offer(price: 399.90, currency: 'BRL', availability: 'InStock');

echo $product;
```

This prints a `<script type="application/ld+json">` element with:

```json
{
  "@context": "https://schema.org",
  "@type": "Product",
  "name": "Runner One",
  "image": "https://example.com/images/runner-one.jpg",
  "offers": {
    "@type": "Offer",
    "availability": "https://schema.org/InStock",
    "price": 399.9,
    "priceCurrency": "BRL"
  }
}
```

And this says what is wrong or missing, without inventing it for you:

```php
echo $product->validate();
```

```text
[warning] aggregateRating: Missing recommended property "aggregateRating". (product-snippet)
[warning] review: Missing recommended property "review". (product-snippet)
[warning] offers.priceValidUntil: Missing recommended property "priceValidUntil". (product-snippet)
```

New to the subject? Start with
[What is structured data?](https://wilderamorim.github.io/structured-data/guide/what-is-structured-data) and then
[Getting started](https://wilderamorim.github.io/structured-data/guide/getting-started), which has a complete file to
copy. Without a framework, see [Plain PHP](https://wilderamorim.github.io/structured-data/guide/plain-php).

## What is included

| | |
|---|---|
| **39 recipes** | [Products, posts, local businesses, events, jobs, videos and others](https://wilderamorim.github.io/structured-data/guide/choosing-a-recipe). Plain values in, the right nodes out. |
| **All of schema.org** | [Every type, property and enumeration](https://wilderamorim.github.io/structured-data/guide/any-type) of version 30.1, with autocomplete. |
| **Validation** | [Google's rules](https://wilderamorim.github.io/structured-data/guide/validation), each with its source page, for your data or for any page. Assertions for PHPUnit and Pest. |
| **Graphs** | [Several nodes on one page](https://wilderamorim.github.io/structured-data/guide/graph), connected by `@id`. |
| **Laravel** | [Facade, Blade directive, configuration and an Artisan command](https://wilderamorim.github.io/structured-data/guide/laravel). Optional. |
| **Safe output** | [Text from users cannot close the script element](https://wilderamorim.github.io/structured-data/guide/security). Supports CSP nonces. |

It needs PHP 8.3 and has no other dependencies. Laravel 12 and 13 are supported.

It does not write meta tags, Open Graph or sitemaps. And no markup improves the position of a page or guarantees a rich
result: each recipe page says what Google does with that type.

## Compared with other packages

Each one installed and run on 2026-12-28.

| | Structured Data 1.0 | [spatie/schema-org](https://github.com/spatie/schema-org) 5.0.3 | [laravel/head](https://laravel.com/docs/head) 0.4.0 | [laravel-seo](https://github.com/ralphjsmit/laravel-seo) 1.8.3 | [seokit](https://github.com/larament/seokit) 1.7.0 |
|---|---|---|---|---|---|
| schema.org 30.1 types with their own class or method, of 921 | 921 | 917 | 19 | 3 | 7 |
| Checks data against Google's rules | yes | no | no | no | no |
| Several nodes linked by `@id` | yes | yes | yes | no | no |
| Meta tags, Open Graph, Twitter cards | no | no | yes | yes | yes |
| Without Laravel | yes | yes | no | no | no |
| Requires | PHP 8.3 | PHP 8.4 | PHP 8.3, Laravel 13.17 | PHP 8.2, Laravel 11.11 | PHP 8.3, Laravel 11 |
| Published by the Laravel team | no | no | yes | no | no |

For the whole `<head>` of a Laravel 13 application, use `laravel/head`. To edit SEO fields per record in the database,
use `laravel-seo` or `seokit`. If you only need a builder of types and already use `spatie/schema-org`, it does that.
[The full comparison](https://wilderamorim.github.io/structured-data/guide/comparison) lists what each one does that this
package does not ([em português](https://wilderamorim.github.io/structured-data/pt/guide/comparison)).

## In Laravel

```blade
<head>
    @structuredData
</head>
```

Say once how your model describes itself:

<!-- in Laravel -->
```php
use ElePHPant\StructuredData\Contracts\HasBlogPosting;
use Illuminate\Database\Eloquent\Model;

class Post extends Model implements HasBlogPosting
{
    public function toBlogPosting(): array
    {
        return [
            'headline' => $this->title,
            'datePublished' => $this->published_at,
            'author' => ['name' => $this->author_name],
        ];
    }
}
```

<!-- php in Laravel
$post = (new Post())->forceFill(['title' => 'My first marathon', 'published_at' => '2026-12-10', 'author_name' => 'Ann Lee']);
-->
And add it to the page in the controller:

<!-- in Laravel -->
```php
use ElePHPant\StructuredData\Laravel\Facades\StructuredData;

StructuredData::add(StructuredData::blogPost($post));
```

Any page can be checked from the terminal:

```bash
php artisan structured-data:validate https://example.com/blog/first-marathon
```

## More

- [Upgrading from 0.x](UPGRADE.md)
- [Changelog](CHANGELOG.md)
- [Contributing](CONTRIBUTING.md)
- [Reporting a vulnerability](SECURITY.md)

## License

MIT, by [Wilder Amorim](https://uebi.com.br). See [LICENSE](LICENSE). The generated types derive from the schema.org
vocabulary, licensed under CC BY-SA 3.0. See [NOTICE.md](NOTICE.md).
