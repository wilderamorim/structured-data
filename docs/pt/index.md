---
layout: home
title: Dados estruturados para PHP e Laravel

hero:
  name: Structured Data
  text: Diga aos buscadores sobre o que é a sua página
  tagline: Marcação do schema.org para PHP e Laravel. Descreva um produto, um post ou um evento com métodos simples e confira com as regras do Google.
  actions:
    - theme: brand
      text: Começar
      link: /pt/guide/getting-started
    - theme: alt
      text: O que são dados estruturados?
      link: /pt/guide/what-is-structured-data

features:
  - title: Receitas para páginas comuns
    details: Posts, produtos, negócios locais, eventos, vagas e mais. Você informa valores simples e recebe os nós certos.
    link: /pt/guide/choosing-a-recipe
    linkText: Ver todas as receitas
  - title: Regras do Google conferidas
    details: Um relatório diz o que falta, o que está errado e de qual página do Google vem a regra.
    link: /pt/guide/validation
    linkText: Como funciona a validação
  - title: O schema.org inteiro
    details: Todos os tipos, propriedades e enumerações da versão 30.1, com autocompletar no editor.
    link: /pt/guide/any-type
    linkText: Usar qualquer tipo
  - title: Feito para o Laravel também
    details: Uma facade, uma diretiva Blade e um comando que valida qualquer página. Em PHP puro funciona igual.
    link: /pt/guide/laravel
    linkText: Guia do Laravel
---

## Em 30 segundos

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

A página passa a ter um elemento `<script type="application/ld+json">` com:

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

Pergunte o que mais o Google gostaria de saber:

```php
echo $product->validate();
```

```text
[warning] aggregateRating: Missing recommended property "aggregateRating". (product-snippet)
[warning] review: Missing recommended property "review". (product-snippet)
[warning] offers.priceValidUntil: Missing recommended property "priceValidUntil". (product-snippet)
```

O pacote nunca inventa o que falta. Quem decide o que a página pode dizer é você.

Dados estruturados não mudam a posição de uma página, e é o Google que decide quando mostrar um resultado especial. As
[páginas das receitas](/pt/guide/choosing-a-recipe) dizem o que ele faz com cada tipo.
