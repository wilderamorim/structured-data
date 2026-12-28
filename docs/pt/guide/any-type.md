---
description: Use qualquer tipo, propriedade ou enumeração do schema.org, com autocompletar.
---

# Qualquer tipo do schema.org

As receitas cobrem as páginas para as quais o Google tem regras. A classe `Schema` cobre o resto: ela tem um método para
cada tipo do schema.org 30.1, e cada tipo tem um método para cada propriedade que aceita, então o editor completa os
nomes para você.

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

Procure o tipo no [schema.org](https://schema.org/docs/full.html). A página dele lista as propriedades, e o nome do
método é o nome da propriedade.

## Vários valores

Passe uma lista. Chamar o método de novo troca o valor.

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

## Valores fixos

Algumas propriedades recebem um valor de uma lista fechada, como a disponibilidade de um produto. Cada lista é um enum
do PHP:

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

## Nomes que o PHP não aceita

`3DModel` não é um nome de classe válido, então o método é `Schema::threeDModel()`. A saída continua dizendo `3DModel`.

## Mais de um tipo

```php
use ElePHPant\StructuredData\GenericNode;
use ElePHPant\StructuredData\Schema;

echo Schema::product()->addType('Car')->name('Compact 1.0'), "\n";
echo GenericNode::of('Product', 'Car')->set('name', 'Compact 1.0');
```

`GenericNode` parte dos nomes dos tipos e não tem métodos de propriedade. Use `set()` com ele.

## Propriedades fora do vocabulário

Um método que não existe é um erro, o que pega erros de digitação. `set()` aceita qualquer nome, para uma extensão do
schema.org ou uma propriedade que ainda não foi publicada. `validate()` avisa sobre nomes que não conhece.

```php
use ElePHPant\StructuredData\Schema;

$node = Schema::person()->name('Ann Lee')->set('shoeSize', 38);

echo $node->validate();
```

```text
[warning] shoeSize: Property "shoeSize" is not defined for Person.
```

Um nó tem os mesmos métodos de uma receita para imprimir e checar: `toScript()`, `toJson()`, `toArray()`, `validate()`,
e também `assertValid()`, que lança uma exceção quando há erros.
