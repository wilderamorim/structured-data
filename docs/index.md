---
layout: home
title: Structured data for PHP and Laravel

hero:
  name: Structured Data
  text: Tell search engines what your page is about
  tagline: schema.org markup for PHP and Laravel. Describe a product, a post or an event with plain methods, and check it against Google's rules.
  actions:
    - theme: brand
      text: Get started
      link: /guide/getting-started
    - theme: alt
      text: What is structured data?
      link: /guide/what-is-structured-data

features:
  - title: Recipes for common pages
    details: Blog posts, products, local businesses, events, jobs and more. You give plain values and get the right nodes.
    link: /guide/choosing-a-recipe
    linkText: See all the recipes
  - title: Google's rules, checked
    details: A report says what is missing, what is wrong and which Google page the rule comes from.
    link: /guide/validation
    linkText: How validation works
  - title: All of schema.org
    details: Every type, property and enumeration of version 30.1, with autocomplete in your editor.
    link: /guide/any-type
    linkText: Use any type
  - title: At home in Laravel
    details: A facade, a Blade directive and a command that validates any page. Plain PHP works just as well.
    link: /guide/laravel
    linkText: Laravel guide
---

## In 30 seconds

```bash
composer require elephpant/structured-data
```

```php
use ElePHPant\StructuredData\StructuredData;

$product = StructuredData::product()
    ->name('Runner One')
    ->image('https://example.com/images/runner-one.jpg')
    ->offer(price: 399.90, priceCurrency: 'BRL', availability: 'InStock');

echo $product;
```

The page now has a `<script type="application/ld+json">` element with:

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

Ask what else Google would like to know:

```php
echo $product->validate();
```

```text
[warning] aggregateRating: Missing recommended property "aggregateRating". (product-snippet)
[warning] review: Missing recommended property "review". (product-snippet)
[warning] offers.priceValidUntil: Missing recommended property "priceValidUntil". (product-snippet)
```

The package never makes up what is missing. You decide what the page can say.

Structured data does not change the position of a page, and Google decides when to show a rich result. The
[recipe pages](/guide/choosing-a-recipe) say what it does with each type.
