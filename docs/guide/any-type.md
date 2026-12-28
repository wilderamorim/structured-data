---
description: Use any type, property or enumeration of schema.org, with autocomplete.
---

# Any schema.org type

Recipes cover the pages Google has rules for. The `Schema` class covers the rest: it has one method for every type of
schema.org 30.1, and each type has one method for every property it accepts, so your editor can complete the names.

```php
use ElePHPant\StructuredData\Schema;

echo Schema::podcastEpisode()
    ->name('Running on an empty stomach')
    ->episodeNumber(12)
    ->partOfSeries(Schema::podcastSeries()->name('The Long Run'));
```

```json
{
  "@context": "https://schema.org",
  "@type": "PodcastEpisode",
  "name": "Running on an empty stomach",
  "episodeNumber": 12,
  "partOfSeries": {
    "@type": "PodcastSeries",
    "name": "The Long Run"
  }
}
```

Look for the type on [schema.org](https://schema.org/docs/full.html). Its page lists the properties, and the name of the
method is the name of the property.

## Several values

Give a list. Calling the method again replaces the value.

```php
use ElePHPant\StructuredData\Schema;

echo Schema::book()->author([
    Schema::person()->name('Ann Lee'),
    Schema::person()->name('Carlos Prado'),
]);
```

```json
{
  "@context": "https://schema.org",
  "@type": "Book",
  "author": [
    {
      "@type": "Person",
      "name": "Ann Lee"
    },
    {
      "@type": "Person",
      "name": "Carlos Prado"
    }
  ]
}
```

## Fixed values

Some properties take a value from a closed list, such as the availability of a product. Each list is a PHP enum:

```php
use ElePHPant\StructuredData\Schema;
use ElePHPant\StructuredData\Schema\Enums\ItemAvailability;

echo Schema::offer()->price(80)->priceCurrency('BRL')->availability(ItemAvailability::InStock);
```

```json
{
  "@context": "https://schema.org",
  "@type": "Offer",
  "price": 80,
  "priceCurrency": "BRL",
  "availability": "https://schema.org/InStock"
}
```

## Names that PHP does not accept

`3DModel` is not a valid class name, so its method is `Schema::threeDModel()`. The output still says `3DModel`.

## More than one type

```php
use ElePHPant\StructuredData\GenericNode;
use ElePHPant\StructuredData\Schema;

echo Schema::product()->addType('Car')->name('Compact 1.0'), "\n";
echo GenericNode::of('Product', 'Car')->set('name', 'Compact 1.0');
```

`GenericNode` starts from the names of the types and has no property methods. Use `set()` with it.

## Properties outside the vocabulary

A method that does not exist is an error, which catches typos. `set()` accepts any name, for an extension of schema.org
or a property that is not published yet. `validate()` warns about names it does not know.

```php
use ElePHPant\StructuredData\Schema;

$node = Schema::person()->name('Ann Lee')->set('shoeSize', 38);

echo $node->validate();
```

```text
[warning] shoeSize: Property "shoeSize" is not defined for Person.
```

A node has the same methods as a recipe for printing and checking: `toScript()`, `toJson()`, `toArray()`, `validate()`
and `assertValid()`, which throws when there are errors.
