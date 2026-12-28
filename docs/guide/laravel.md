---
description: The facade, the Blade directive, the configuration, models as input and the command that validates a page.
---

# Laravel

Laravel finds the package by itself after `composer require`. There is nothing to register.

## The directive

Put it once in the layout, inside `<head>`:

```blade
<head>
    <title>{{ $title }}</title>
    @structuredData
</head>
```

It prints what was added during the request, in one element, and nothing when nothing was added.

## Add data in the controller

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

The facade has the same methods as the plain `StructuredData` class. Calling `product()` alone puts nothing on the
page: only `add()` does. It takes recipes and nodes, as many as you want, in as many calls as you want, until the
layout prints them.

Each request starts empty, on Octane and in queues too.

## Models

Write the mapping in the model and pass the model to the recipe:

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

The keys of the array are the methods of the recipe. Columns that are `null` are left out. Methods still work after
that, as in `StructuredData::blogPost($post)->publisher(StructuredData::publisher())`.

## Configuration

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

`organization` and `website` accept the methods of those recipes as keys. They are used when you call the method
without data. Nothing goes to a page by itself. On the home page:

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

`StructuredData::publisher()` returns the same organization, to say who publishes an article.

## Validation while you develop

`validation` says what happens when the page is printed:

| Value | What it does |
|---|---|
| `off` | Nothing is checked. |
| `log` | Problems go to the log and the page is printed anyway. |
| `throw` | Errors throw a `ValidationException`. Good for tests. |
| `null` | `log` in the `local` environment and `off` in the others. |

Set it in `.env`:

```ini
STRUCTURED_DATA_VALIDATION=log
```

The values are `off`, `log` and `throw`, in any case; `false` also means `off`. Any other value works as `log`, so that a
typo does not take the site down.

In the log, errors have the level `warning` and a page with recommendations only has the level `debug`. The modes cover the
rules. A value that cannot be printed at all throws in any mode.

## One node per @id

When two things you add describe the same `@id`, they become one node. When a node is at the top of the page and also
inside another, as an organization that is also the publisher, the inner copy becomes a reference. What only the inner
copy said moves to the node at the top; where the two differ, the node at the top wins. The objects you added are not
changed. More in [Graphs](./graph).

## Check a page from the terminal

```bash
php artisan structured-data:validate https://example.com/shoes/runner-one
php artisan structured-data:validate storage/app/page.html
```

It takes the address of a page or the path of an HTML or JSON file, lists the issues and ends with a failure code when
there are errors, so it can run in a deploy script. It does not run JavaScript, waits up to 15 seconds and reads up to
10 MB.

## Content Security Policy

The directive uses the nonce of Vite (`Vite::useCspNonce()`) when there is one. To give another, write
`@structuredData($nonce)`.

## Outside Blade

`StructuredData::toScript()` returns the element and `StructuredData::toJson()` only the JSON.
[Inertia and Livewire](./inertia-livewire) shows where they fit.
