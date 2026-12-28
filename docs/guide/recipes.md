---
description: Fill in a recipe by methods, by an array or from your own objects, and know how it treats empty values, dates and URLs.
---

# How recipes work

A recipe describes one kind of page. You call methods with plain values, and it builds the schema.org nodes: an
`author()` becomes a `Person`, an `offer()` becomes an `Offer` with full schema.org addresses for its values.

## Three ways to fill one in

### Methods

```php
use ElePHPant\StructuredData\StructuredData;

$product = StructuredData::product()
    ->name('Runner One')
    ->offer(price: 399.90, priceCurrency: 'BRL', availability: 'InStock');

echo $product;
```

```json
{
  "@context": "https://schema.org",
  "@type": "Product",
  "name": "Runner One",
  "offers": {
    "@type": "Offer",
    "availability": "https://schema.org/InStock",
    "price": 399.9,
    "priceCurrency": "BRL"
  }
}
```

### An array

The keys are the names of the methods. For a method with several arguments, give another array with their names. A
wrong key throws an `InvalidArgumentException`, so a typo does not go unnoticed.

```php
$product = StructuredData::product([
    'name' => 'Runner One',
    'offer' => ['price' => 399.90, 'priceCurrency' => 'BRL', 'availability' => 'InStock'],
]);
```

### Your own object

Implement the contract of the recipe and give the object to it. The package never guesses which attribute of your
model is the title: you write the mapping, once.

```php
use ElePHPant\StructuredData\Contracts\HasProduct;
use ElePHPant\StructuredData\StructuredData;

final class Shoe implements HasProduct
{
    public function __construct(private string $name, private float $price) {}

    public function toProduct(): array
    {
        return [
            'name' => $this->name,
            'offer' => ['price' => $this->price, 'priceCurrency' => 'BRL', 'availability' => 'InStock'],
        ];
    }
}

$product = StructuredData::product(new Shoe('Runner One', 399.90));
```

Every recipe has a contract in `ElePHPant\StructuredData\Contracts`, named after its type: `HasBlogPost`,
`HasProduct`, `HasEvent`. A class can implement several.

## Empty values

`null`, an empty text and an empty list are left out, so you can pass optional columns without an `if`. `0` and
`false` are values and stay: a free product has the price `0`.

```php
echo StructuredData::product()
    ->name('Sticker')
    ->description(null)
    ->offer(price: 0, priceCurrency: 'BRL');
```

```json
{
  "@context": "https://schema.org",
  "@type": "Product",
  "name": "Sticker",
  "offers": {
    "@type": "Offer",
    "price": 0,
    "priceCurrency": "BRL"
  }
}
```

The package does not fill in anything by itself. No default currency, no "today" as the date. What you leave out is
missing in the output, and `validate()` tells you when it matters.

## Dates

Pass a `DateTimeInterface`, such as a Carbon date from a model, or a text in ISO 8601: `2026-12-28` or
`2026-12-28T09:30:00-03:00`. A `DateTimeInterface` is written with its time and time zone. When only the day matters,
use `DateOnly`:

```php
use ElePHPant\StructuredData\DateOnly;
use ElePHPant\StructuredData\StructuredData;

$date = new DateTimeImmutable('2027-03-13 19:00', new DateTimeZone('America/Sao_Paulo'));

echo StructuredData::event()->startDate($date)->endDate(DateOnly::from($date));
```

```json
{
  "@context": "https://schema.org",
  "@type": "Event",
  "startDate": "2027-03-13T19:00:00-03:00",
  "endDate": "2027-03-13"
}
```

A text such as `28/12/2026` is printed as it is and reported as an error by `validate()`. The package does not try to
guess whether `03/04/2026` is in March or in April.

## URLs

They have to be absolute: `https://example.com/photo.jpg`, never `/photo.jpg`. A relative one is reported as an error.

`url()` also gives the main node an identifier, such as `https://example.com/blog/first#blog-posting`. Other nodes can
then point to it. [Graphs](./graph) explains why that is useful.

## People and organizations

`author()`, `publisher()`, `organizer()` and similar methods take a name, or another recipe when there is more to say:

```php
use ElePHPant\StructuredData\StructuredData;

$store = StructuredData::organization()
    ->name('Example Magazine')
    ->url('https://example.com/')
    ->logo('https://example.com/logo.png');

$post = StructuredData::blogPost()
    ->headline('What I learned from my first marathon')
    ->author('Ann Lee', 'https://example.com/authors/ann-lee')
    ->publisher($store);
```

## A property without a method

Each recipe has methods for what Google reads. For anything else in schema.org, reach the main node with `with()`:

```php
echo StructuredData::person()
    ->name('Ann Lee')
    ->with(fn ($node) => $node->knowsLanguage(['pt-BR', 'en'])->award('Runner of the Year'));
```

```json
{
  "@context": "https://schema.org",
  "@type": "Person",
  "name": "Ann Lee",
  "knowsLanguage": [
    "pt-BR",
    "en"
  ],
  "award": "Runner of the Year"
}
```
