---
description: Put several nodes on one page and connect them with identifiers.
---

# Graphs and @id

A page is often about more than one thing: the article, the company that publishes it, the breadcrumb. In JSON-LD they
go together in a list called `@graph`.

Recipes do this for you. When you give an address to the publisher of an article, the company becomes a node of its own
and the article points to it:

```php
use ElePHPant\StructuredData\StructuredData;

$store = StructuredData::organization()->url('https://example.com/')->name('Example Magazine');

echo StructuredData::article()
    ->url('https://example.com/guides/shoes')
    ->headline('How to choose running shoes')
    ->publisher($store);
```

```json
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "Article",
      "@id": "https://example.com/guides/shoes#article",
      "url": "https://example.com/guides/shoes",
      "headline": "How to choose running shoes",
      "publisher": {
        "@id": "https://example.com/#organization"
      }
    },
    {
      "@type": "Organization",
      "@id": "https://example.com/#organization",
      "url": "https://example.com/",
      "name": "Example Magazine"
    }
  ]
}
```

## What `@id` is

A name for the node, written as a URL. Programs do not open it. It lets one node say "the publisher is that one"
instead of repeating everything. Use an address of your own site and keep it the same on every page.

`url()` creates one from the address and the type: `https://example.com/#organization`. To choose it yourself, call
`id()`. Without a URL there is no identifier, because the package does not invent one.

## Build a graph yourself

```php
use ElePHPant\StructuredData\Graph;
use ElePHPant\StructuredData\Schema;

$person = Schema::person()->id('https://example.com/#ann')->name('Ann Lee');

$book = Schema::book()
    ->name('The Long Run')
    ->author($person->reference()); // only {"@id": "https://example.com/#ann"}

echo Graph::make()->add($book, $person);
```

```json
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "Book",
      "name": "The Long Run",
      "author": {
        "@id": "https://example.com/#ann"
      }
    },
    {
      "@type": "Person",
      "@id": "https://example.com/#ann",
      "name": "Ann Lee"
    }
  ]
}
```

A graph takes nodes. To add a recipe, pass the nodes of its own graph:

```php
use ElePHPant\StructuredData\Graph;
use ElePHPant\StructuredData\StructuredData;

$site = StructuredData::website()->url('https://example.com/')->name('Example Magazine');
$breadcrumb = StructuredData::breadcrumb()->trail(['Home' => 'https://example.com/', 'Guides' => null]);

$graph = Graph::make()->add(...$site->graph()->nodes(), ...$breadcrumb->graph()->nodes());
```

In Laravel, `StructuredData::add()` accepts recipes and nodes and does this for you.

## The same `@id` twice

Nodes with the same `@id` are merged into one. Their properties are joined, and for a property that both have, the
later value wins. An empty value never erases a filled one. The objects you added are not changed.

```php
use ElePHPant\StructuredData\Graph;
use ElePHPant\StructuredData\Schema;

echo Graph::make()->add(
    Schema::organization()->id('https://example.com/#org')->name('Example')->email('old@example.com'),
    Schema::organization()->id('https://example.com/#org')->email('hello@example.com'),
);
```

```json
{
  "@context": "https://schema.org",
  "@type": "Organization",
  "@id": "https://example.com/#org",
  "name": "Example",
  "email": "hello@example.com"
}
```

One script element with everything, as above, and several separate elements are both fine for Google.
