---
description: Instale o pacote e coloque os primeiros dados estruturados numa página.
---

# Primeiros passos

Você precisa do PHP 8.3 ou mais novo. Laravel 12 e 13 funcionam e são opcionais.

```bash
composer require elephpant/structured-data
```

## Qual é o seu caminho?

O pacote roda em PHP, no servidor. O que muda é como o resultado chega à página:

| O seu site | O que usar | Guia |
|---|---|---|
| Laravel com Blade ou Livewire | `@structuredData` e `@metaTags` no layout | [Laravel](./laravel) |
| Laravel com Inertia, em Vue ou React | As mesmas diretivas na view raiz, ou props e o componente `Head` | [Inertia](./inertia-livewire#inertia) |
| Next.js, Nuxt ou outro front-end que lê uma API em Laravel | A API envia os dados e o front-end imprime | [Front-end separado](./separate-frontend) |
| PHP sem framework, ou com outro | `echo` | A página abaixo e depois [PHP puro](./plain-php) |

As receitas são as mesmas em todos, então a primeira página é um bom começo para qualquer um.

## A primeira página

Crie um arquivo chamado `index.php` na pasta em que você rodou o Composer, ao lado de `vendor`:

```php
<?php

require __DIR__ . '/vendor/autoload.php';

use ElePHPant\StructuredData\StructuredData;

$page = StructuredData::blogPost()
    ->url('https://example.com/blog/first-marathon')
    ->headline('What I learned from my first marathon')
    ->image('https://example.com/images/marathon.jpg')
    ->datePublished('2026-12-10')
    ->author(name: 'Ann Lee', url: 'https://example.com/authors/ann-lee');

?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>What I learned from my first marathon</title>
    <?= $page ?>

</head>
<body>
    <h1>What I learned from my first marathon</h1>
</body>
</html>
```

A receita é escolhida pelo assunto da página. Esta é a de post de blog, e você preenche com o que a página mostra.
`<?= $page ?>` imprime a receita, igual a `echo $page`.

Inicie o PHP nessa pasta e abra `http://localhost:8000`:

```bash
php -S localhost:8000
```

A página parece igual a qualquer outra. Abra o código-fonte dela (Ctrl+U na maioria dos navegadores) e você vai achar um
elemento `<script type="application/ld+json">` com este conteúdo:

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

## No seu projeto

O elemento pode ficar em qualquer lugar do HTML da página. Dentro do `<head>`, como acima, é o mais comum.

A mesma receita também escreve o título, a descrição e as tags que as redes sociais leem. Coloque `<?= $page->meta() ?>` no
lugar da linha do `<title>`. [Meta tags](./meta-tags) explica.

## Confira

`validate()` compara os dados com as regras do Google e diz o que falta ou está errado. Coloque isto no fim do arquivo
por um momento:

```php
<?php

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
- [Meta tags](./meta-tags) escreve o resto do `<head>` com os mesmos dados.
- [Qualquer tipo do schema.org](./any-type) é para o que nenhuma receita cobre.
