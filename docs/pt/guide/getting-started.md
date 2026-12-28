---
description: Instale o pacote e coloque os primeiros dados estruturados numa página.
---

# Primeiros passos

Você precisa do PHP 8.3 ou mais novo. Laravel 12 e 13 funcionam e são opcionais.

```bash
composer require elephpant/structured-data
```

## O primeiro bloco

Escolha a receita que combina com a página, preencha com o que a página mostra e imprima. Este é um post de blog:

```php
use ElePHPant\StructuredData\StructuredData;

$page = StructuredData::blogPost()
    ->url('https://example.com/blog/first-marathon')
    ->headline('What I learned from my first marathon')
    ->image('https://example.com/images/marathon.jpg')
    ->datePublished('2026-12-10')
    ->author(name: 'Ann Lee', url: 'https://example.com/authors/ann-lee');

echo $page;
```

Isso imprime um elemento `<script type="application/ld+json">` com este conteúdo:

```json
{
  "@context": "https://schema.org",
  "@type": "BlogPosting",
  "@id": "https://example.com/blog/first-marathon#blog-posting",
  "url": "https://example.com/blog/first-marathon",
  "headline": "What I learned from my first marathon",
  "image": "https://example.com/images/marathon.jpg",
  "datePublished": "2026-12-10",
  "author": {
    "@type": "Person",
    "name": "Ann Lee",
    "url": "https://example.com/authors/ann-lee"
  }
}
```

::: tip Sobre o JSON deste site
O pacote imprime o JSON numa linha só e escreve caracteres como `<` e `&` como códigos que são seguros dentro da
página. Os exemplos daqui mostram os mesmos dados com quebras de linha.
:::

## Onde colocar

Em qualquer lugar do HTML da página. O mais comum é dentro do `<head>`:

<!-- no-test: an illustration -->
```html
<head>
    <title>What I learned from my first marathon</title>
    <?= $page ?>
</head>
```

No Laravel existe uma diretiva Blade para isso. Veja [Laravel](./laravel).

## Confira

`validate()` compara os dados com as regras do Google e diz o que falta ou está errado:

```php
$report = $page->validate();

echo $report->passes() ? 'Sem erros' : 'Há erros', "\n";
echo $report;
```

```text
Sem erros
[warning] dateModified: Missing recommended property "dateModified". (article)
```

Um erro quer dizer que falta uma propriedade obrigatória ou que um valor está errado. Um aviso (*warning*) é uma
recomendação. Se você não tem a informação, deixe de fora: nunca invente um valor para calar um aviso. A página de
[Validação](./validation) explica o relatório.

Quando a página estiver no ar, abra também no [Teste de pesquisa aprimorada](https://search.google.com/test/rich-results)
do Google. É a única ferramenta que diz como o próprio Google lê a página.

## Próximo passo

- [Qual receita usar](./choosing-a-recipe) lista todas.
- [Como as receitas funcionam](./recipes) mostra como preencher a partir de um array ou de um model.
- [Qualquer tipo do schema.org](./any-type) é para o que nenhuma receita cobre.
