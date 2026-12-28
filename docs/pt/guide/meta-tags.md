---
description: Escreva título, descrição, canonical, Open Graph e Twitter Cards da página com a mesma receita que escreve os dados estruturados.
---

# Meta tags

O `<head>` de uma página repete boa parte do que os dados estruturados dizem: o título, a descrição, a imagem, o
endereço. Descreva a página uma vez e tire os dois da mesma receita:

```php
use ElePHPant\StructuredData\StructuredData;

$page = StructuredData::blogPost()
    ->url('https://example.com/blog/first-marathon')
    ->headline('What I learned from my first marathon')
    ->description('Five months of training, two injuries and one finish line.')
    ->image('https://example.com/images/marathon.jpg')
    ->datePublished('2026-12-10')
    ->author(name: 'Ann Lee', url: 'https://example.com/authors/ann-lee');

echo $page->meta();
```

```html
<title>What I learned from my first marathon</title>
<meta name="description" content="Five months of training, two injuries and one finish line.">
<meta name="author" content="Ann Lee">
<link rel="canonical" href="https://example.com/blog/first-marathon">
<meta property="og:title" content="What I learned from my first marathon">
<meta property="og:type" content="article">
<meta property="og:url" content="https://example.com/blog/first-marathon">
<meta property="og:image" content="https://example.com/images/marathon.jpg">
<meta property="og:description" content="Five months of training, two injuries and one finish line.">
<meta property="article:published_time" content="2026-12-10">
<meta property="article:author" content="https://example.com/authors/ann-lee">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="What I learned from my first marathon">
<meta name="twitter:description" content="Five months of training, two injuries and one finish line.">
<meta name="twitter:image" content="https://example.com/images/marathon.jpg">
```

`echo $page` continua imprimindo só o JSON-LD. As tags saem quando você pede, e nunca sozinhas.

No Laravel, `@metaTags` imprime as tags no layout, com valores padrão num arquivo de configuração. Veja
[Laravel](./laravel#tags-do-head) e [Inertia](./inertia-livewire#inertia).

## O que vem da receita

| Tag | De onde vem |
|---|---|
| `<title>`, `og:title`, `twitter:title` | `headline`; sem ele, `title`; depois, `name` |
| `description`, `og:description`, `twitter:description` | `description`, inteira |
| `canonical`, `og:url` | `url` |
| `og:image`, `twitter:image` | A primeira `image`, com `width`, `height`, `encodingFormat` e `caption` quando é um `ImageObject`. Um vídeo sem imagem usa `thumbnailUrl` |
| `og:type` | `article` para artigos e posts, `profile` para uma pessoa ou página de perfil, `website` para o resto |
| `article:published_time`, `article:modified_time` | `datePublished` e `dateModified` de um artigo |
| `author` | O nome de cada autor de um artigo |
| `article:author` | A `url` de cada autor que é uma pessoa |
| `article:section`, `article:tag` | `articleSection` e `keywords` de um artigo |
| `profile:first_name`, `profile:last_name` | `givenName` e `familyName` da pessoa |
| `og:video` | `contentUrl` de um vídeo, ou `embedUrl` |
| `twitter:card` | `summary_large_image` quando há imagem, `summary` quando não há |

O que a receita não tem fica de fora. O pacote não adivinha um título pelo endereço, não corta uma descrição longa e não
escolhe uma imagem padrão.

Uma página de perfil sem título, descrição ou imagem próprios usa os da pessoa ou organização de que ela trata.

## Ajustar

Cada método muda uma coisa e deixa o resto com a receita:

```php
echo $page->meta()
    ->title('My first marathon')
    ->titleFormat('{title} | The Long Run')
    ->siteName('The Long Run')
    ->locale('en_US')
    ->image('https://example.com/images/marathon.jpg', width: 1200, height: 630, alt: 'Runners at the start line');
```

```html
<title>My first marathon | The Long Run</title>
<meta name="description" content="Five months of training, two injuries and one finish line.">
<meta name="author" content="Ann Lee">
<link rel="canonical" href="https://example.com/blog/first-marathon">
<meta property="og:title" content="My first marathon">
<meta property="og:type" content="article">
<meta property="og:url" content="https://example.com/blog/first-marathon">
<meta property="og:image" content="https://example.com/images/marathon.jpg">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="Runners at the start line">
<meta property="og:description" content="Five months of training, two injuries and one finish line.">
<meta property="og:site_name" content="The Long Run">
<meta property="og:locale" content="en_US">
<meta property="article:published_time" content="2026-12-10">
<meta property="article:author" content="https://example.com/authors/ann-lee">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="My first marathon">
<meta name="twitter:description" content="Five months of training, two injuries and one finish line.">
<meta name="twitter:image" content="https://example.com/images/marathon.jpg">
<meta name="twitter:image:alt" content="Runners at the start line">
```

`titleFormat()` muda só o elemento `<title>`. `og:title` e `twitter:title` ficam com o título puro, porque `og:site_name`
já diz o nome do site. A página inicial pode desligar o formato com `withoutTitleFormat()`, e um layout que escreve o
próprio `<title>` pode usar `withoutTitle()`.

## Uma página sem receita

Uma página de contato ou uma listagem não tem receita. Comece com um objeto vazio:

```php
use ElePHPant\StructuredData\StructuredData;

echo StructuredData::meta()
    ->title('Contact')
    ->description('Where we are and how to talk to us.')
    ->url('https://example.com/contact');
```

```html
<title>Contact</title>
<meta name="description" content="Where we are and how to talk to us.">
<link rel="canonical" href="https://example.com/contact">
<meta property="og:title" content="Contact">
<meta property="og:url" content="https://example.com/contact">
<meta property="og:description" content="Where we are and how to talk to us.">
<meta name="twitter:card" content="summary">
<meta name="twitter:title" content="Contact">
<meta name="twitter:description" content="Where we are and how to talk to us.">
```

## Qual valor vence

Do mais forte para o mais fraco:

1. O que você define à mão: `title()`, `description()`, `image()` e os outros. Entre duas chamadas, vale a última.
2. O que a receita diz.
3. Os padrões da página: `defaultDescription()`, `defaultImage()` e `defaultUrl()`.
4. No Laravel, a configuração do site.

```php
use ElePHPant\StructuredData\StructuredData;

$meta = StructuredData::product()->name('Runner One')->meta()
    ->defaultDescription('Running shoes made in Brazil.')
    ->og('title', 'Runner One, now in blue');

echo $meta;
```

```html
<title>Runner One</title>
<meta name="description" content="Running shoes made in Brazil.">
<meta property="og:title" content="Runner One, now in blue">
<meta property="og:type" content="website">
<meta property="og:description" content="Running shoes made in Brazil.">
<meta name="twitter:card" content="summary">
<meta name="twitter:title" content="Runner One">
<meta name="twitter:description" content="Running shoes made in Brazil.">
```

- `og()` e `twitter()` mudam a tag de uma rede só. Chame depois do método geral, porque um `title()` chamado depois
  substitui o que eles definiram.
- `null` ou um texto vazio volta para a receita. A exceção é `titleFormat(null)`, que desliga o formato da configuração
  do Laravel, como `withoutTitleFormat()`.
- `image()`, `video()`, `audio()`, `alternate()`, `author()`, `articleTag()` e `link()` acrescentam a uma lista. A primeira
  imagem é a principal, e imagens definidas à mão tomam o lugar da que está na receita.
- Com várias imagens, informe cada texto em `image($url, alt: '...')`. O `og('image:alt', '...')` troca todos por um texto
  só, escrito depois da primeira imagem.

## Robots

Nada é escrito sobre robots sem você pedir, já que indexar é o que os buscadores fazem por padrão:

```php
use ElePHPant\StructuredData\StructuredData;

echo StructuredData::meta()->noindex();
echo "\n";
echo StructuredData::meta()->maxImagePreview('large')->maxSnippet(-1);
```

```html
<meta name="robots" content="noindex">
<meta name="robots" content="max-image-preview:large, max-snippet:-1">
```

Entre duas diretivas opostas, vale a última: `noindex()->robots('index')` imprime `index`. O `name('robots', ...)`
substitui todas, e `name('robots', null)` remove a tag.

Existem também `nofollow()`, `maxVideoPreview()` e `robots()`, que aceita qualquer diretiva.

## Outros idiomas

Informe todas as versões da página, inclusive esta, em cada uma delas:

```php
use ElePHPant\StructuredData\StructuredData;

echo StructuredData::meta()
    ->url('https://example.com/en/contact')
    ->locale('en_US')
    ->alternate('en-US', 'https://example.com/en/contact')
    ->alternate('pt-BR', 'https://example.com/pt/contato')
    ->alternate('x-default', 'https://example.com/contact');
```

```html
<link rel="canonical" href="https://example.com/en/contact">
<link rel="alternate" hreflang="en-US" href="https://example.com/en/contact">
<link rel="alternate" hreflang="pt-BR" href="https://example.com/pt/contato">
<link rel="alternate" hreflang="x-default" href="https://example.com/contact">
<meta property="og:url" content="https://example.com/en/contact">
<meta property="og:locale" content="en_US">
<meta property="og:locale:alternate" content="pt_BR">
```

`og:locale:alternate` vem dos códigos que têm região, e só quando `locale()` foi definido. `localeAlternate()` recebe a
lista à mão. `pt_BR` e `pt-br` são escritos do jeito que cada tag precisa.

## Qualquer outra tag

`name()`, `property()` e `link()` escrevem o que não tem método próprio, com atributos extras quando você precisa:

```php
use ElePHPant\StructuredData\StructuredData;

echo StructuredData::meta()
    ->name('google-site-verification', 'abc123')
    ->name('theme-color', '#ffffff', ['media' => '(prefers-color-scheme: light)'])
    ->property('fb:app_id', '1234567890')
    ->link('alternate', 'https://example.com/feed.xml', ['type' => 'application/rss+xml', 'title' => 'Posts']);
```

```html
<meta name="google-site-verification" content="abc123">
<meta property="fb:app_id" content="1234567890">
<meta name="theme-color" content="#ffffff" media="(prefers-color-scheme: light)">
<link rel="alternate" href="https://example.com/feed.xml" type="application/rss+xml" title="Posts">
```

## Saída segura

Todo valor é escapado na hora de imprimir, seja o texto do `<title>` ou um atributo. Não chame `htmlspecialchars()` antes:

```php
use ElePHPant\StructuredData\StructuredData;

echo StructuredData::meta()->title('Salt & "pepper" </title><script>alert(1)</script>')->toHtml();
```

```html
<title>Salt &amp; &quot;pepper&quot; &lt;/title&gt;&lt;script&gt;alert(1)&lt;/script&gt;</title>
<meta property="og:title" content="Salt &amp; &quot;pepper&quot; &lt;/title&gt;&lt;script&gt;alert(1)&lt;/script&gt;">
<meta name="twitter:card" content="summary">
<meta name="twitter:title" content="Salt &amp; &quot;pepper&quot; &lt;/title&gt;&lt;script&gt;alert(1)&lt;/script&gt;">
```

Um endereço também é escapado, mas o pacote não decide para onde ele pode apontar. `validate()` aponta os que não são
`http` ou `https`.

Num motor de templates, diga que este valor já está pronto, como em `page.meta|raw` no Twig. [PHP puro](./plain-php) mostra
uma página com as duas partes.

## Confira

`validate()` devolve o mesmo [relatório](./validation) dos dados estruturados:

```php
use ElePHPant\StructuredData\StructuredData;

echo StructuredData::blogPost()
    ->headline('What I learned from my first marathon')
    ->url('/blog/first-marathon')
    ->image('https://example.com/images/marathon.jpg')
    ->meta()
    ->validate();
```

```text
[error] canonical: "/blog/first-marathon" is not an absolute http or https address. (meta)
[error] og:url: "/blog/first-marathon" is not an absolute http or https address. (meta)
[warning] description: The page has no description. (meta)
[warning] og:image: An image has no alternative text. (meta)
```

- **Erros** são endereços que não são absolutos e códigos de idioma errados ou repetidos.
- **Avisos** são título, descrição, `og:url`, `og:type` ou imagem que faltam, e imagem sem texto alternativo. Uma imagem
  informada na receita só com o endereço não tem texto: use `image(url, alt: '...')` aqui, ou um `ImageObject` com
  `caption` lá.

Não há regra sobre o tamanho de títulos e descrições. Os buscadores cortam pelo espaço que têm, não por um número fixo de
caracteres. [Códigos de problemas](./issue-codes#tags-do-head) lista todos os códigos, e `assertValid()` lança exceção
quando há erros.

## Nos seus testes

As [asserções](./validation#nos-seus-testes) para PHPUnit e Pest também cobrem as tags. Elas recebem o HTML de uma página,
as tags ou uma receita:

```php
use ElePHPant\StructuredData\StructuredData;
use ElePHPant\StructuredData\Testing\StructuredDataAssertions;
use PHPUnit\Framework\TestCase;

final class ContactPageTest extends TestCase
{
    use StructuredDataAssertions;

    public function testHead(): void
    {
        $meta = StructuredData::meta()->title('Contact')->url('https://example.com/contact');

        self::assertValidMeta($meta);

        $html = "<html><head>{$meta}</head></html>";

        self::assertMetaTag($html, 'og:title', 'Contact');
        self::assertMetaTag($html, 'canonical', 'https://example.com/contact');
        self::assertNoMetaTag($html, 'robots');
    }
}
```

<!-- php
(new ContactPageTest('testHead'))->testHead();
-->

## Como dados

`toArray()` devolve a lista de tags, sem escapar, para um front-end que escreve o próprio `<head>`:

```php
use ElePHPant\StructuredData\StructuredData;

echo json_encode(StructuredData::meta()->title('Contact')->toArray(), JSON_PRETTY_PRINT);
```

```json
[
    {
        "tag": "title",
        "key": "title",
        "attributes": [],
        "content": "Contact"
    },
    {
        "tag": "meta",
        "key": "og:title",
        "attributes": {
            "property": "og:title",
            "content": "Contact"
        }
    },
    {
        "tag": "meta",
        "key": "twitter:card",
        "attributes": {
            "name": "twitter:card",
            "content": "summary"
        }
    },
    {
        "tag": "meta",
        "key": "twitter:title",
        "attributes": {
            "name": "twitter:title",
            "content": "Contact"
        }
    }
]
```

Cada `key` é única. [Front-end separado](./separate-frontend) mostra isso no Next.js e no Nuxt, e
[Inertia](./inertia-livewire#atualizar-a-cada-visita), em Vue e React.

## Fora do escopo

- **Sitemap, `robots.txt` e favicon.** Use um pacote para isso.
- **Imagens.** O pacote não cria a imagem de compartilhamento nem mede o tamanho dela. Largura e altura são com você.
- **Ler as tags de outras páginas.**
- **`keywords`.** O Google não usa. `name('keywords', ...)` escreve, se outro programa seu precisar.

::: info Sobre as tags do X
As tags do Open Graph foram conferidas em [ogp.me](https://ogp.me), e robots, hreflang e verificação, na documentação do
Google. A documentação do X não pôde ser aberta quando esta versão foi escrita, então as tags `twitter:*` seguem o uso
comum.
:::
