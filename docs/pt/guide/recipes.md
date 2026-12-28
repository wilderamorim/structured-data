---
description: Preencha uma receita por métodos, por um array ou com os seus objetos, e saiba como ela trata valores vazios, datas e URLs.
---

# Como as receitas funcionam

Uma receita descreve um tipo de página. Você chama métodos com valores simples, e ela monta os nós do schema.org: um
`author()` vira um `Person`, e um `offer()` vira um `Offer` com os endereços completos do schema.org nos valores.

## Três jeitos de preencher

### Métodos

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

### Um array

As chaves são os nomes dos métodos. Para um método com vários argumentos, passe outro array com os nomes deles. Uma
chave errada lança `InvalidArgumentException`, então um erro de digitação não passa despercebido.

```php
$product = StructuredData::product([
    'name' => 'Runner One',
    'offer' => ['price' => 399.90, 'priceCurrency' => 'BRL', 'availability' => 'InStock'],
]);
```

### Um objeto seu

Implemente o contrato da receita e passe o objeto para ela. O pacote nunca adivinha qual atributo do seu model é o
título: você escreve o mapeamento, uma vez.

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

Toda receita tem um contrato em `ElePHPant\StructuredData\Contracts`, com o nome do tipo: `HasBlogPost`,
`HasProduct`, `HasEvent`. Uma classe pode implementar vários.

## Valores vazios

`null`, texto vazio e lista vazia ficam de fora, então você pode passar colunas opcionais sem `if`. `0` e `false` são
valores e ficam: um produto gratuito tem preço `0`.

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

O pacote não preenche nada por conta própria. Não existe moeda padrão nem "hoje" como data. O que você não informa não
sai, e `validate()` avisa quando isso importa.

## Datas

Passe um `DateTimeInterface`, como uma data Carbon de um model, ou um texto em ISO 8601: `2026-12-28` ou
`2026-12-28T09:30:00-03:00`. Um `DateTimeInterface` sai com hora e fuso. Quando só o dia importa, use `DateOnly`:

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

Um texto como `28/12/2026` sai como veio, e `validate()` aponta o erro. O pacote não tenta adivinhar se `03/04/2026` é
em março ou em abril.

## URLs

Precisam ser absolutas: `https://example.com/photo.jpg`, nunca `/photo.jpg`. Uma URL relativa é apontada como erro.

`url()` também dá um identificador ao nó principal, como `https://example.com/blog/first#blog-posting`. Outros nós podem
apontar para ele. A página [Grafos](./graph) explica para que isso serve.

## Pessoas e organizações

`author()`, `publisher()`, `organizer()` e parecidos recebem um nome, ou outra receita quando há mais o que dizer:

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

## Uma propriedade sem método

Cada receita tem métodos para o que o Google lê. Para qualquer outra coisa do schema.org, chegue ao nó principal com
`with()`:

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
