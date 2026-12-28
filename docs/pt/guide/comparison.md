---
description: O Structured Data ao lado de spatie/schema-org, laravel/head, ralphjsmit/laravel-seo, larament/seokit e artesaos/seotools, e quando escolher cada um.
---

# Comparação com outros pacotes

Cada pacote desta página foi instalado com o Composer e executado num contêiner em 28/12/2026, com PHP 8.5.

| Pacote | Versão | O que é |
|---|---|---|
| Structured Data | 1.1, antes do lançamento | JSON-LD do schema.org e meta tags para PHP e Laravel |
| [`spatie/schema-org`](https://github.com/spatie/schema-org) | 5.0.3 | Um construtor de tipos do schema.org, para qualquer projeto PHP |
| [`laravel/head`](https://laravel.com/docs/head) | 0.4.0 | O pacote da equipe do Laravel para o `<head>` da página |
| [`ralphjsmit/laravel-seo`](https://github.com/ralphjsmit/laravel-seo) | 1.8.3 | Tags de SEO para Laravel, a partir de um model ou de um objeto |
| [`larament/seokit`](https://github.com/larament/seokit) | 1.7.0 | Tags de SEO para Laravel, com uma facade |
| [`artesaos/seotools`](https://github.com/artesaos/seotools) | 1.4.1 | Tags de SEO para Laravel, com uma facade para cada tipo de tag |

"À mão" quer dizer que o pacote imprime se você entregar a tag ou o array pronto.

## Dados estruturados

| | Structured Data | spatie/schema-org | laravel/head | laravel-seo | seokit | seotools |
|---|---|---|---|---|---|---|
| Tipos do schema.org 30.1 com classe ou método próprio, de 921 | 921 | 917 | 19 | 3 | 7 | 0 |
| Construtores prontos por tipo de página | 39 receitas | não | os 19 tipados | 3 modelos | 7 métodos | não |
| Qualquer outro tipo escrito à mão | sim | sim | sim | sim, como array | sim, como array | sim, campo a campo |
| Confere os dados com as regras do Google | sim | não | não | não | não | não |
| Lê e confere o JSON-LD de uma página HTML | sim | não | não | não | não | não |
| Vários nós num `@graph`, ligados por `@id` | sim | sim | sim | à mão | à mão | à mão |

O teste das regras do Google foi um `Product` só com o nome. O Google pede pelo menos um entre `review`,
`aggregateRating` e `offers`.

- O Structured Data aponta um erro.
- O spatie/schema-org e o laravel/head imprimem assim mesmo. O laravel/head confere o `@context`, o `@type` e valores
  vazios: um `name` com texto vazio lança `InvalidSchema`.
- O laravel-seo e o seotools imprimem o que receberam.
- O `product()` do seokit imprime depois de preencher `description` e `price` com texto vazio e `priceCurrency` com
  `USD`.

O spatie/schema-org 5.0.3 é gerado a partir do schema.org 30.0. Os quatro tipos da 30.1 que faltam nele são `Class`,
`DeclarationOfConformity`, `DigitalProductPassport` e `EnvironmentalProductDeclaration`.

## Meta tags

| | Structured Data | spatie/schema-org | laravel/head | laravel-seo | seokit | seotools |
|---|---|---|---|---|---|---|
| Título, meta description, canonical, robots | sim | não | sim | sim | sim | sim |
| Open Graph e Twitter Cards | sim | não | sim | sim | sim | sim |
| Tags preenchidas a partir dos dados estruturados | sim | não | não | não | não | não |
| Formato ou sufixo do título, desligável numa página | sim | não | sim | sim | só o formato | sim |
| `og:title` sem o sufixo | sim | não | definido à mão | definido à mão | sim | sim |
| Várias imagens, com tamanho e texto alternativo | sim | não | sim | uma imagem | sim | sim |
| `og:video` e `og:audio` | sim | não | sim | não | sim | sim |
| Tags `article:*` | sim | não | à mão | sim | sim | sim |
| Links para outros idiomas | sim | não | sim | sim | sim | sim |
| Códigos de verificação do site na configuração | sim | não | não | não | não | sim |
| Confere endereços e códigos de idioma das tags | sim | não | não | não | não | não |
| Asserções de teste para as tags | sim | não | não | não | não | não |
| Metadados na rota e para cada página de erro | não | não | sim | não | não | não |
| Ícones, manifesto de aplicativo web e preload | à mão | não | sim | favicon | à mão | não |
| Lê o tamanho de uma imagem local | não | não | não | sim | não | não |
| Campos de SEO salvos no banco | não | não | não | sim | sim | não |

Dos seis, só o Structured Data preenche as tags com os dados que descrevem a página (terceira linha). O laravel-seo e o
seotools vão no sentido contrário. No laravel-seo, o modelo `Article` pega título, descrição, imagem e autor das tags, e no
seotools o `SEOTools::setTitle()` também define o `name` do JSON-LD.

O que cada um imprime numa página que só tem a diretiva ou a chamada, sem nada definido:

- Structured Data e laravel/head: nada.
- laravel-seo: um título tirado do endereço, o canonical do endereço atual, `robots`, Open Graph e Twitter.
- seokit: o mesmo tipo de tags, com o nome do site do Laravel e os valores do arquivo de configuração dele.
- seotools: o título e a descrição do arquivo de configuração dele, nas tags e no JSON-LD.

Os três últimos dão tags sem trabalho, e você revisa a configuração deles antes de publicar. Os dois primeiros esperam você
dizer o que é a página.

Na linha sobre conferir, cada pacote recebeu um endereço relativo e `pt_BR` como código de idioma. O Structured Data escreve
o código como `pt-BR` e aponta o endereço relativo como erro. O laravel/head completa um canonical relativo. Os outros
imprimem os valores como vieram.

## Onde cada um roda

| | Structured Data | spatie/schema-org | laravel/head | laravel-seo | seokit | seotools |
|---|---|---|---|---|---|---|
| PHP puro, sem Laravel | sim | sim | não | não | não | não |
| PHP mínimo | 8.3 | 8.4 | 8.3 | 8.2 | 8.3 | 8.1 |
| Laravel mínimo | 12, opcional | não usa | 13.17 | 11.11 | 11 | 10 |
| Publicado pela equipe do Laravel | não | não | sim | não | não | não |

Os mínimos são os que cada pacote declara. No Laravel 12, o Composer recusou o `laravel/head`. Com a plataforma em PHP 8.3, o Composer escolheu o `spatie/schema-org` 4.0.2 em vez do 5.0.3. A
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
- Os metadados podem ser definidos na rota ou num grupo de rotas, e cada status de erro pode ter os seus.
- Com o Inertia instalado, o head é compartilhado como a prop `head` sem configuração no PHP. Aqui, você envia a prop e cria
  um componente.
- Um endereço canonical relativo é completado, e o esquema (`https`) pode ser forçado.
- Os objetos de schema têm `when()`.

**ralphjsmit/laravel-seo**

- Um model com `HasSEO` guarda título e robots numa tabela do banco.
- Lê a largura e a altura de uma imagem da pasta `public`.
- Link de favicon e link de sitemap pela configuração.
- Uma página sem dado nenhum ainda ganha um título e um endereço canonical.
- Aceita PHP 8.2 e Laravel 11.

**larament/seokit**

- Um model com `HasSeo` guarda os campos de SEO numa tabela do banco.
- Métodos para as propriedades de tipos do Open Graph que aqui passam por `property()`: livros, músicas, filmes e séries.
- Links de paginação e de AMP.
- Um comando `artisan seokit:install`, e Laravel 11.

**artesaos/seotools**

- Aceita PHP 8.1 e Laravel 10, e tem instruções para o Lumen.
- Métodos para os tipos do Open Graph de livros, músicas, filmes, séries e lugares.
- Uma opção que escreve em cada tag o atributo que o Inertia usa.
- `keywords`, e links para a página anterior e a próxima.
- As facades dele são `Macroable`.

## Quando escolher outro pacote

- **Você quer ícones, manifesto, preload e metadados nas rotas de uma aplicação em Laravel 13**: `laravel/head`. Os dados
  estruturados dele cobrem os tipos comuns, sem a conferência com as regras do Google.
- **Você quer editar título e descrição de cada registro no banco**: `ralphjsmit/laravel-seo` ou `larament/seokit`.
- **A sua aplicação está no Laravel 10**: `artesaos/seotools`.
- **Você já monta seus tipos com o `spatie/schema-org`**, ou só precisa de um construtor de tipos e usa PHP 8.4:
  continue com ele, a não ser que queira as receitas ou a conferência com as regras do Google.

O Structured Data pode ser usado junto com qualquer um deles. As meta tags dele são opcionais: deixe o outro pacote escrever
as tags e este, os dados estruturados, sem usar `@metaTags`. Não descreva a mesma coisa duas vezes na página, uma em cada.

Se algo aqui estiver desatualizado,
[abra uma issue](https://github.com/wilderamorim/structured-data/issues).
