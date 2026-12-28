---
description: A facade, as diretivas Blade, as tags do head, a configuração, models como entrada e o comando que valida uma página.
---

# Laravel

O Laravel encontra o pacote sozinho depois do `composer require`. Não há nada para registrar.

## A diretiva

Coloque uma vez no layout, dentro do `<head>`:

```blade
<head>
    <title>{{ $title }}</title>
    @structuredData
</head>
```

Ela imprime o que foi incluído durante a requisição, num elemento só, e nada quando nada foi incluído.

## Inclua os dados no controller

<!-- php
use Illuminate\Database\Eloquent\Model;
abstract class Controller {}
-->

```php
use ElePHPant\StructuredData\Laravel\Facades\StructuredData;

final class ProductController extends Controller
{
    public function show(Product $product)
    {
        StructuredData::add(
            StructuredData::product()
                ->url(route('products.show', $product))
                ->name($product->name)
                ->image($product->image_url)
                ->offer(price: $product->price, priceCurrency: 'BRL', availability: 'InStock'),
            StructuredData::breadcrumb()->trail([
                'Home' => route('home'),
                $product->name => null,
            ]),
        );

        return view('products.show', ['product' => $product]);
    }
}
```

<!-- php
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Route;
final class Product extends Model { protected $guarded = []; }
Route::get('/', fn () => '')->name('home');
Route::get('/products/{product}', fn () => '')->name('products.show');
Route::getRoutes()->refreshNameLookups();
$product = (new Product())->forceFill(['id' => 7, 'name' => 'Runner One', 'image_url' => 'https://example.com/7.jpg', 'price' => 399.9]);
echo StructuredData::isEmpty() ? '' : 'not empty';
$html = (new ProductController())->show($product)->render();
PHPUnit\Framework\Assert::assertStringContainsString('"@id":"http://localhost/products/7#product"', $html);
PHPUnit\Framework\Assert::assertStringContainsString('BreadcrumbList', $html);
app()->forgetScopedInstances();
-->

A facade tem os mesmos métodos da classe `StructuredData` pura. Chamar só `product()` não coloca nada na página: quem
coloca é `add()`. Ele recebe receitas e nós, quantos você quiser, em quantas chamadas quiser, até o layout imprimir.

Cada requisição começa vazia, no Octane e nas filas também.

## Models

Escreva o mapeamento no model e passe o model para a receita:

```php
use ElePHPant\StructuredData\Contracts\HasBlogPost;
use Illuminate\Database\Eloquent\Model;

final class Post extends Model implements HasBlogPost
{
    protected $casts = ['published_at' => 'datetime'];

    public function toBlogPost(): array
    {
        return [
            'url' => route('posts.show', $this),
            'headline' => $this->title,
            'description' => $this->summary,
            'datePublished' => $this->published_at,
            'dateModified' => $this->updated_at,
            'author' => ['name' => $this->author->name, 'url' => route('authors.show', $this->author)],
        ];
    }
}
```

<!-- php
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Route;
Route::get('/posts/{post}', fn () => '')->name('posts.show');
Route::get('/authors/{author}', fn () => '')->name('authors.show');
Route::getRoutes()->refreshNameLookups();
final class Author extends Model { protected $guarded = []; }
$post = (new Post())->forceFill(['id' => 1, 'title' => 'My first marathon', 'summary' => null, 'published_at' => '2026-12-10 09:00:00']);
$post->setRelation('author', (new Author())->forceFill(['id' => 3, 'name' => 'Ann Lee']));
-->

```php
StructuredData::add(StructuredData::blogPost($post));
```

<!-- php
PHPUnit\Framework\Assert::assertStringContainsString('"datePublished":"2026-12-10T09:00:00+00:00"', StructuredData::toJson());
app()->forgetScopedInstances();
-->

As chaves do array são os métodos da receita. Colunas com `null` ficam de fora. Os métodos continuam funcionando depois
disso, como em `StructuredData::blogPost($post)->publisher(StructuredData::publisher())`.

## Configuração

```bash
php artisan vendor:publish --tag=structured-data-config
```

```php
// config/structured-data.php
return [
    'organization' => [
        'name' => 'Example Store',
        'url' => 'https://example.com/',
        'logo' => 'https://example.com/logo.png',
        'sameAs' => ['https://www.instagram.com/example'],
    ],

    'website' => [
        'name' => 'Example Store',
        'url' => 'https://example.com/',
        'language' => 'en-US',
    ],

    'validation' => env('STRUCTURED_DATA_VALIDATION'),
];
```

<!-- php
config(['structured-data' => $returned]);
app()->forgetScopedInstances();
-->

`organization` e `website` aceitam como chave os métodos dessas receitas. Eles são usados quando você chama o método sem
dados. Nada vai para a página sozinho. Na página inicial:

```php
StructuredData::add(StructuredData::website(), StructuredData::organization());

echo StructuredData::toJson();
```

```json
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "WebSite",
      "@id": "https://example.com/#website",
      "name": "Example Store",
      "url": "https://example.com/",
      "inLanguage": "en-US"
    },
    {
      "@type": "Organization",
      "@id": "https://example.com/#organization",
      "name": "Example Store",
      "url": "https://example.com/",
      "logo": "https://example.com/logo.png",
      "sameAs": "https://www.instagram.com/example"
    }
  ]
}
```

`StructuredData::publisher()` devolve a mesma organização, para dizer quem publica um artigo.

## Tags do head

Título, descrição, canonical, Open Graph e Twitter podem sair da mesma receita. Coloque `@metaTags` no layout, no lugar do
elemento `<title>`:

```blade
<head>
    <meta charset="utf-8">
    @metaTags
    @structuredData
</head>
```

E diga no controller sobre o que é a página:

```php
use ElePHPant\StructuredData\Laravel\Facades\StructuredData;

$page = StructuredData::blogPost($post);

StructuredData::add($page);
StructuredData::meta($page);

echo StructuredData::meta();
```

```html
<title>My first marathon</title>
<meta name="author" content="Ann Lee">
<link rel="canonical" href="http://localhost/posts/1">
<meta property="og:title" content="My first marathon">
<meta property="og:type" content="article">
<meta property="og:url" content="http://localhost/posts/1">
<meta property="article:published_time" content="2026-12-10T09:00:00+00:00">
<meta property="article:author" content="http://localhost/authors/3">
<meta name="twitter:card" content="summary">
<meta name="twitter:title" content="My first marathon">
```

<!-- php
app()->forgetScopedInstances();
-->

- `add()` cuida dos dados estruturados e `meta()`, das tags. Um não muda o outro.
- `StructuredData::meta()` devolve o mesmo objeto durante a requisição inteira, então qualquer parte da aplicação pode
  ajustar: `StructuredData::meta()->noindex()`.
- Uma página sem receita informa um array, cujas chaves são os [métodos](./meta-tags#ajustar):

```php
use ElePHPant\StructuredData\Laravel\Facades\StructuredData;

StructuredData::meta([
    'title' => 'Search',
    'description' => 'Every article of the site.',
    'noindex' => true,
    'image' => ['url' => 'https://example.com/images/search.jpg', 'alt' => 'A magnifying glass'],
]);
```

<!-- php
PHPUnit\Framework\Assert::assertStringContainsString('<meta name="robots" content="noindex">', (string) StructuredData::meta());
PHPUnit\Framework\Assert::assertStringContainsString('<title>Search</title>', Illuminate\Support\Facades\Blade::render('@metaTags'));
app()->forgetScopedInstances();
-->

A diretiva recebe o mesmo argumento, como em `@metaTags($page)` ou `@metaTags(['title' => 'Search'])`.

### Valores do site inteiro

A chave `meta` da configuração guarda o que é igual em todas as páginas. Tudo nela é opcional e começa vazio:

```php
// config/structured-data.php
return [
    // ...

    'meta' => [
        'site_name' => 'Example Store',
        'locale' => 'en_US',
        'title_format' => '{title} | Example Store',
        'description' => 'Running shoes and gear.',
        'image' => ['url' => '/images/share.jpg', 'width' => 1200, 'height' => 630, 'alt' => 'Example Store'],
        'twitter' => ['site' => '@example', 'creator' => null],
        'verification' => ['google' => 'abc123'],
        'canonical' => ['current_url' => false, 'keep_query' => ['page']],
    ],
];
```

<!-- php
config(['structured-data.meta' => $returned['meta'], 'app.url' => 'https://example.com']);
app()->forgetScopedInstances();
-->

```php
echo StructuredData::meta(['title' => 'Contact']);
```

```html
<title>Contact | Example Store</title>
<meta name="description" content="Running shoes and gear.">
<meta property="og:title" content="Contact">
<meta property="og:image" content="https://example.com/images/share.jpg">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="Example Store">
<meta property="og:description" content="Running shoes and gear.">
<meta property="og:site_name" content="Example Store">
<meta property="og:locale" content="en_US">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="Contact">
<meta name="twitter:description" content="Running shoes and gear.">
<meta name="twitter:image" content="https://example.com/images/share.jpg">
<meta name="twitter:image:alt" content="Example Store">
<meta name="twitter:site" content="@example">
<meta name="google-site-verification" content="abc123">
```

- O que a página ou a receita diz vence a configuração.
- `description` e `image` são para as páginas que não têm. Um caminho em `image` vira um endereço com o `APP_URL`. Uma
  imagem informada no código fica como você escreveu, então use `asset()` ou `Storage::disk('public')->url()`, que dão um
  endereço absoluto. O `Storage::url()` do disco `local`, o padrão, dá um caminho como `/storage/share.jpg`, que as prévias
  de link não conseguem abrir.
- `verification` aceita `google`, `bing`, `yandex`, `pinterest` e `facebook`. Qualquer outra chave é usada como nome da
  tag.
- Um `title_format` sem `{title}` é ignorado e vai para o log. Desligue numa página com `withoutTitleFormat()`.

Se você publicou a configuração da versão 1.0, ela funciona sem a chave `meta`. Acrescente quando quiser esses valores.

::: warning Só a facade lê a configuração
`StructuredData::meta($page)` tem os valores do site. `$page->meta()` e a classe
`ElePHPant\StructuredData\StructuredData` não conhecem o Laravel e dão só o que a receita diz.
:::

### O endereço atual como canonical

O endereço canonical vem da `url` da receita ou de `url()`. Para usar o endereço da requisição quando nenhum dos dois
existe, ligue `canonical.current_url`. A query string fica de fora, menos os parâmetros em `keep_query`: assim, a página 2
de uma lista mantém `?page=2`, e um endereço com `utm_source` não vira outra página.

Duas coisas para saber antes de ligar:

- **O Laravel tira a barra do fim** do endereço. Se os seus terminam com barra, informe o endereço com `url()`.
- **O host vem da requisição**, e quem escolhe é o cliente. Liste os hosts do seu site, ou uma página num cache
  compartilhado poderia ficar com o endereço de outra pessoa. No `bootstrap/app.php`, acrescente a chamada dentro do
  `withMiddleware()` que você já tem:

<!-- php
$application = app();
-->

```php
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    // Mantenha o withRouting() e tudo o mais que o seu arquivo já tem.
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->trustHosts(at: ['^example\.com$']);
    })
    ->create();
```

<!-- php
// The file above ran: resolving the kernel calls what withMiddleware() registered.
$returned->make(Illuminate\Contracts\Http\Kernel::class);
PHPUnit\Framework\Assert::assertContains(
    Illuminate\Http\Middleware\TrustHosts::class,
    $returned->make(Illuminate\Contracts\Http\Kernel::class)->getGlobalMiddleware(),
);
Illuminate\Container\Container::setInstance($application);
Illuminate\Support\Facades\Facade::setFacadeApplication($application);
-->

### Confira as tags

`StructuredData::meta()->validate()` devolve um [relatório](./meta-tags#confira). O modo `validation` abaixo olha só os
dados estruturados.

## Validação durante o desenvolvimento

`validation` diz o que acontece quando a página é impressa:

| Valor | O que faz |
|---|---|
| `off` | Nada é checado. |
| `log` | Os problemas vão para o log e a página é impressa mesmo assim. |
| `throw` | Erros lançam uma `ValidationException`. Bom para testes. |
| `null` | `log` no ambiente `local` e `off` nos outros. |

Defina no `.env`:

```ini
STRUCTURED_DATA_VALIDATION=log
```

Os valores são `off`, `log` e `throw`, em maiúsculas ou minúsculas; `false` também significa `off`. Qualquer outro valor
funciona como `log`, para que um erro de digitação não derrube o site.

No log, erros têm o nível `warning`, e uma página só com recomendações tem o nível `debug`. Os modos valem para as
regras. Um valor que não pode ser impresso de jeito nenhum lança exceção em qualquer modo.

## Um nó por @id

Quando duas coisas que você inclui descrevem o mesmo `@id`, elas viram um nó só. Quando um nó está no topo da página e
também dentro de outro, como a organização que também publica o artigo, a cópia de dentro vira uma referência. O que só
a cópia de dentro dizia passa para o nó do topo; onde as duas diferem, vale o nó do topo. Os objetos que você incluiu
não mudam. Mais em [Grafos](./graph).

## Confira uma página pelo terminal

```bash
php artisan structured-data:validate https://example.com/shoes/runner-one
php artisan structured-data:validate storage/app/page.html
```

O comando recebe o endereço de uma página ou o caminho de um arquivo HTML ou JSON, lista os problemas e termina com
código de falha quando há erros, então pode rodar num script de deploy. Ele não executa JavaScript, espera até 15
segundos e lê até 10 MB.

## Content Security Policy

A diretiva usa o nonce do Vite (`Vite::useCspNonce()`) quando existe um. Para passar outro, escreva
`@structuredData($nonce)`.

## Fora do Blade

`StructuredData::toScript()` devolve o elemento, e `StructuredData::toJson()`, só o JSON.
`StructuredData::meta()` imprime as tags, e o `toArray()` dele devolve como dados. [Inertia e Livewire](./inertia-livewire) e
[Front-end separado](./separate-frontend) mostram onde entram.
