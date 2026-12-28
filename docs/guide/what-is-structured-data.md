---
description: What structured data is, what search engines do with it and what it cannot do, for someone who has never used it.
---

# What is structured data?

A person who opens a product page sees a name, a photo and a price, and knows which is which. A program sees text and
images. It has to guess that `399.90` is the price and that `42` is a shoe size.

Structured data is a small block of labelled facts that you add to the page for programs to read:

<!-- no-test: an illustration -->
```html
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Product",
  "name": "Runner One",
  "offers": { "@type": "Offer", "price": 399.90, "priceCurrency": "BRL" }
}
</script>
```

Visitors do not see it. It says the same as the page, in a form that needs no guessing.

## The three names you will meet

- **schema.org** is the dictionary. It defines types, such as `Product` and `Event`, and their properties, such as
  `name` and `price`. Google, Microsoft, Yahoo and Yandex created it, and anyone can use it.
- **JSON-LD** is the way of writing it: JSON inside a `<script type="application/ld+json">` element. Google recommends
  this format, and it is the one this package writes.
- **Rich results** are the search results with something extra, such as stars, a price or a cooking time. Google builds
  some of them from structured data.

## What you get from it

With the required facts on the page, the page can be shown as a rich result, if Google has one for that kind of content
and decides to show it. Other programs read the same data: other search engines, shopping services, assistants.

::: warning What it does not do
Structured data does not improve the position of a page. Google also does not promise to show a rich result, even for
markup without errors. Some kinds of page, such as services, have no rich result at all. Each recipe page of this site
says what Google does with that type.
:::

## Rules to follow

These come from Google's [general guidelines](https://developers.google.com/search/docs/appearance/structured-data/sd-policies).
No program can check them for you:

- Describe only what a visitor can see on the page. A rating that is nowhere on the page does not go in the markup.
- Put the markup on the page it is about. The home page is not the place for the data of every product.
- Never make up reviews, prices or dates.
- Let search engines open the page and its images.

A page that breaks the guidelines can lose its rich results.

## Next

Follow [Getting started](./getting-started) to put your first block on a page, or open
[Choosing a recipe](./choosing-a-recipe) to find the one for yours.
