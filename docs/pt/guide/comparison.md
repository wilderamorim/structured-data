---
description: O Structured Data ao lado de spatie/schema-org, laravel/head, ralphjsmit/laravel-seo e larament/seokit, e quando escolher cada um.
---

# Comparação com outros pacotes

Cada pacote desta página foi instalado com o Composer e executado num contêiner em 28/12/2026, com PHP 8.5.

| Pacote | Versão | O que é |
|---|---|---|
| Structured Data | 1.0, antes do lançamento | JSON-LD do schema.org para PHP e Laravel |
| [`spatie/schema-org`](https://github.com/spatie/schema-org) | 5.0.3 | Um construtor de tipos do schema.org, para qualquer projeto PHP |
| [`laravel/head`](https://laravel.com/docs/head) | 0.4.0 | O pacote da equipe do Laravel para o `<head>` da página |
| [`ralphjsmit/laravel-seo`](https://github.com/ralphjsmit/laravel-seo) | 1.8.3 | Tags de SEO para Laravel, a partir de um model ou de um objeto |
| [`larament/seokit`](https://github.com/larament/seokit) | 1.7.0 | Tags de SEO para Laravel, com uma facade |

Os três últimos escrevem mais do que dados estruturados. Este pacote escreve só dados estruturados.

## Dados estruturados

| | Structured Data | spatie/schema-org | laravel/head | laravel-seo | seokit |
|---|---|---|---|---|---|
| Tipos do schema.org 30.1 com classe ou método próprio, de 921 | 921 | 917 | 19 | 3 | 7 |
| Construtores prontos por tipo de página | 39 receitas | não | os 19 construtores tipados | 3 modelos | 7 métodos |
| Qualquer outro tipo escrito à mão | sim | sim | sim | sim, como array | sim, como array |
| Confere os dados com as regras do Google | sim | não | não | não | não |
| Lê e confere o JSON-LD de uma página HTML | sim | não | não | não | não |
| Vários nós num `@graph`, ligados por `@id` | sim | sim | sim | não | não |

O teste das regras do Google foi um `Product` só com o nome. O Google pede pelo menos um entre `review`,
`aggregateRating` e `offers`.

- O Structured Data aponta um erro.
- O spatie/schema-org e o laravel/head imprimem assim mesmo. O laravel/head confere o `@context`, o `@type` e valores
  vazios: um `name` com texto vazio lança `InvalidSchema`.
- O laravel-seo imprime o array que recebeu.
- O `product()` do seokit imprime depois de preencher `description` e `price` com texto vazio e `priceCurrency` com
  `USD`.

O spatie/schema-org 5.0.3 é gerado a partir do schema.org 30.0. Os quatro tipos da 30.1 que faltam nele são `Class`,
`DeclarationOfConformity`, `DigitalProductPassport` e `EnvironmentalProductDeclaration`.

## O restante do head

| | Structured Data | spatie/schema-org | laravel/head | laravel-seo | seokit |
|---|---|---|---|---|---|
| Título, meta description, canonical, robots | não | não | sim | sim | sim |
| Open Graph e Twitter Cards | não | não | sim | sim | sim |
| Links para outros idiomas | não | não | sim | sim | sim |
| Campos de SEO salvos no banco | não | não | não | sim | sim |

## Onde cada um roda

| | Structured Data | spatie/schema-org | laravel/head | laravel-seo | seokit |
|---|---|---|---|---|---|
| PHP puro, sem Laravel | sim | sim | não | não | não |
| PHP mínimo | 8.3 | 8.4 | 8.3 | 8.2 | 8.3 |
| Laravel mínimo | 12, opcional | não usa | 13.17 | 11.11 | 11 |
| Publicado pela equipe do Laravel | não | não | sim | não | não |

Os mínimos são os que cada pacote declara. No Laravel 12, o Composer recusou o `laravel/head` e instalou os outros
pacotes para Laravel. Com a plataforma em PHP 8.3, o Composer escolheu o `spatie/schema-org` 4.0.2 em vez do 5.0.3. A
versão 4 não foi testada aqui.

## O que os outros fazem e este pacote não faz

**spatie/schema-org**

- `if()` altera um objeto só quando a condição é verdadeira, sem quebrar o encadeamento.
- O `Graph` dele devolve o mesmo nó quando você pede o tipo de novo, e consegue esconder um nó da saída e mostrar
  depois.
- `MultiTypedEntity` monta um nó com dois tipos usando os métodos dos dois. Aqui, `addType()` acrescenta o segundo tipo
  e as propriedades dele entram por `set()`.
- As propriedades podem ser lidas e escritas como chaves de array.
- Tem mais história: está na quinta versão principal, e este pacote está na primeira.

**laravel/head**

- É da equipe do Laravel e está documentado em laravel.com.
- Título, meta, Open Graph, Twitter, canonical, robots, feeds, outros idiomas, cor do tema, ícones, manifesto de
  aplicativo web e dicas de carregamento, na mesma API dos schemas.
- Os metadados podem ser definidos na rota, e cada status de erro pode ter os seus.
- Com o Inertia instalado, o head é compartilhado como a prop `head` sem configuração.
- Os objetos de schema têm `when()`.

**ralphjsmit/laravel-seo**

- Um model com `HasSEO` guarda título e robots numa tabela do banco.
- Sufixo de título, link de favicon e link de sitemap pela configuração.
- Aceita PHP 8.2 e Laravel 11.

**larament/seokit**

- Um model com `HasSeo` guarda os campos de SEO numa tabela do banco.
- Tags de meta, Open Graph e Twitter por uma facade só e pela diretiva `@seoKit`.
- Um comando `artisan seokit:install`, e Laravel 11.

## Quando escolher outro pacote

- **Você quer um pacote para todo o `<head>` de uma aplicação em Laravel 13**: `laravel/head`.
- **Você quer editar título e descrição de cada registro no banco**: `ralphjsmit/laravel-seo` ou `larament/seokit`.
- **Você já monta seus tipos com o `spatie/schema-org`**, ou só precisa de um construtor de tipos e usa PHP 8.4:
  continue com ele, a não ser que queira as receitas ou a conferência com as regras do Google.

O Structured Data pode ser usado junto com qualquer pacote de meta tags: um escreve as meta tags e este escreve os dados
estruturados. Não descreva a mesma coisa duas vezes na página, uma em cada.

Se algo aqui estiver desatualizado,
[abra uma issue](https://github.com/wilderamorim/structured-data/issues).
