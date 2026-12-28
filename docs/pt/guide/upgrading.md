---
description: Migre da versão 0.x (dev-master) para a 1.0.
---

# Migração

## Da 0.x (`dev-master`) para a 1.0

A versão 1.0 é um pacote novo com o mesmo nome. As classes `WebPage` e `BlogPosting` da 0.x não existem mais, e não há
camada de compatibilidade. A troca costuma levar minutos, porque a 0.x cobria dois tipos.

Se você não pode mudar agora, fixe a versão antiga. Ela tem uma tag:

```bash
composer require elephpant/structured-data:0.1.0
```

### Requisitos

PHP 8.3 ou mais novo.

```bash
composer require elephpant/structured-data:^1.0
```

### Uma página

Antes:

<!-- no-test: the classes of 0.x no longer exist -->
```php
$webPage = new WebPage();
$webPage->start('Example Store', 'Running shoes', 'https://example.com/cover.jpg', 'https://example.com/', 'pt-BR');
$webPage->isPartOf('https://example.com/logo.png', 'https://example.com/cover.jpg', 'WebSite', ['https://instagram.com/example']);

echo $webPage->render(true);
```

Depois, na página inicial:

```php
use ElePHPant\StructuredData\StructuredData;

echo StructuredData::website()
    ->url('https://example.com/')
    ->name('Example Store')
    ->description('Running shoes')
    ->language('pt-BR')
    ->publisher(
        StructuredData::organization()
            ->url('https://example.com/')
            ->name('Example Store')
            ->logo('https://example.com/logo.png')
            ->sameAs('https://instagram.com/example'),
    );
```

O Google não tem resultado especial para `WebPage`. Nas outras páginas, use a receita do assunto da página: um produto,
um artigo, um negócio. Se você quiser um `WebPage` mesmo assim:

```php
use ElePHPant\StructuredData\Schema;

echo Schema::webPage()
    ->name('About us')
    ->url('https://example.com/about')
    ->description('Who we are')
    ->inLanguage('pt-BR');
```

### Um post de blog

Antes:

<!-- no-test: the classes of 0.x no longer exist -->
```php
$post = new BlogPosting($webPage);
$post->start($title, $description, $html, '28/12/2026');
$post->mainEntityOfPage('https://example.com/blog/first-marathon');
$post->image('https://example.com/images/marathon.jpg');
$post->author('Ann Lee', 'https://example.com/images/ann.jpg', ['https://instagram.com/annlee']);
$post->publisher('https://example.com/logo.png');

echo $post->render(true);
```

Depois:

```php
use ElePHPant\StructuredData\StructuredData;

echo StructuredData::blogPost()
    ->url('https://example.com/blog/first-marathon')
    ->headline('What I learned from my first marathon')
    ->description('Five months of training')
    ->datePublished('2026-12-28')
    ->image('https://example.com/images/marathon.jpg')
    ->author(
        StructuredData::person()
            ->name('Ann Lee')
            ->image('https://example.com/images/ann.jpg')
            ->sameAs('https://instagram.com/annlee'),
    )
    ->publisher(name: 'Example Store', url: 'https://example.com/', logo: 'https://example.com/logo.png');
```

### O que se comporta diferente

| 0.x | 1.0 |
|---|---|
| Datas como `28/12/2026` eram convertidas. | Informe ISO 8601 (`2026-12-28`) ou um `DateTimeInterface`. Qualquer outra coisa fica como veio e é apontada como erro. |
| `dateModified` copiava `datePublished` quando faltava. | Nada é preenchido por você. |
| Imagens sempre diziam ter 1280 por 720 pixels. | Nenhum tamanho é escrito, a menos que você passe um `ImageObject` com ele. |
| Valores `null` eram impressos. | Valores vazios ficam de fora. |
| `articleBody` tinha as tags HTML removidas. | O texto fica como você passou. A receita não tem `articleBody()`: use `->with(fn ($node) => $node->articleBody($text))`. |
| `render()` devolvia JSON e `render(true)`, o elemento `script`. | `toJson()` e `toScript()`, ou `echo`. |
| `debug()` | `toArray()` |
| `<` e `/` não eram escapados, então um texto de usuário podia quebrar a página. | Todo texto é seguro dentro do elemento. |
