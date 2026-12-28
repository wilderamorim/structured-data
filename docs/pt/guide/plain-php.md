---
description: Use o pacote sem framework, com uma página completa de exemplo.
---

# PHP puro

O pacote só precisa do PHP 8.3 e do Composer. Esta é uma página completa, pronta para `php -S`:

<<< ../../../examples/page.php

Ela está em `examples/` no repositório, junto com uma página que mostra todas as receitas:

```bash
git clone https://github.com/wilderamorim/structured-data
cd structured-data
composer install
php -S localhost:8000 -t examples
```

## Imprimir

| Método | O que devolve |
|---|---|
| `echo $page` ou `toScript()` | O elemento `<script>` inteiro. |
| `toScript($nonce)` | O mesmo, com um [nonce](./security#content-security-policy). |
| `toJson()` | Só o JSON, para um arquivo ou uma API. |
| `toArray()` | Um array PHP, sem `@context`. |
| `meta()` | As [tags do `<head>`](./meta-tags): título, descrição, canonical, Open Graph e Twitter. Imprima com `echo`. |

Não monte o elemento `<script>` por conta própria com `json_encode()`. Com as opções padrão, um texto que tenha `<!--` e
`<script` pode quebrar a página. A página [Segurança](./security) explica.

## Com um motor de templates

Twig, Latte e Blade escapam o que imprimem, e isso transformaria os elementos em texto visível. Diga ao motor que
estes valores são HTML seguro:

```twig
{{ page.meta|raw }}
{{ page|raw }}
```

É seguro porque o pacote já escapou os dados para cada lugar.

## A organização em todas as páginas

Guarde a receita numa função e chame onde precisar:

```php
use ElePHPant\StructuredData\Recipes\Organization;
use ElePHPant\StructuredData\StructuredData;

function store(): Organization
{
    return StructuredData::organization()
        ->url('https://example.com/')
        ->name('Example Store')
        ->logo('https://example.com/logo.png');
}

$article = StructuredData::article()->headline('How to choose running shoes')->publisher(store());
```
