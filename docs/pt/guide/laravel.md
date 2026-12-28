---
description: A facade, a diretiva Blade, a configuração, models como entrada e o comando que valida uma página.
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
[Inertia e Livewire](./inertia-livewire) mostra onde eles entram.
