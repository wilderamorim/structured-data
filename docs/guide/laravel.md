---
description: The facade, the Blade directives, the head tags, the configuration, models as input and the command that validates a page.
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

## Head tags

The title, description, canonical, Open Graph and Twitter tags can come from the same recipe. Put `@metaTags` in the
layout, in the place of the `<title>` element:

```blade
<head>
    <meta charset="utf-8">
    @metaTags
    @structuredData
</head>
```

And say in the controller what the page is about:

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

- `add()` is about the structured data and `meta()` about the tags. One does not change the other.
- `StructuredData::meta()` returns the same object during the whole request, so any part of the application can adjust it:
  `StructuredData::meta()->noindex()`.
- A page without a recipe gives an array, whose keys are the [methods](./meta-tags#adjust):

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

The directive takes the same argument, as in `@metaTags($page)` or `@metaTags(['title' => 'Search'])`.

### Values of the whole site

The `meta` key of the configuration has what is the same on every page. Everything in it is optional and starts empty:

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

- What a page or its recipe says wins over the configuration.
- `description` and `image` are for pages that have none. A path in `image` becomes an address with `APP_URL`. An image
  given in code stays as you wrote it, so use `asset()` or `Storage::disk('public')->url()`, which give an absolute
  address. `Storage::url()` of the `local` disk, the default one, gives a path such as `/storage/share.jpg`, which link
  previews cannot open.
- `verification` accepts `google`, `bing`, `yandex`, `pinterest` and `facebook`. Any other key is used as the name of the
  tag.
- A `title_format` without `{title}` is ignored and goes to the log. Turn it off on one page with
  `withoutTitleFormat()`.

If you published the configuration of version 1.0, it works without the `meta` key. Add it when you want these values.

::: warning Only the facade reads the configuration
`StructuredData::meta($page)` has the values of the site. `$page->meta()` and the class
`ElePHPant\StructuredData\StructuredData` do not know Laravel and give only what the recipe says.
:::

### The current address as canonical

The canonical address comes from the `url` of the recipe or from `url()`. To use the address of the request when neither
gives one, turn on `canonical.current_url`. The query string is left out, except the parameters in `keep_query`, so that
page 2 of a list keeps `?page=2` and an address with `utm_source` does not become another page.

Two things to know before you turn it on:

- **Laravel removes the slash at the end** of an address. If yours end in a slash, give the address with `url()`.
- **The host comes from the request**, and the client chooses it. List the hosts of your site, or a page in a shared cache
  could have the address of someone else. In `bootstrap/app.php`, add the call inside the `withMiddleware()` callback you
  already have:

<!-- php
$application = app();
-->

```php
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    // Keep withRouting() and everything else your file already has.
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

### Check the tags

`StructuredData::meta()->validate()` returns a [report](./meta-tags#check-it). The `validation` mode below looks only at
the structured data.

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
`StructuredData::meta()` prints the tags, and its `toArray()` returns them as data. [Inertia and Livewire](./inertia-livewire)
and [Separate front end](./separate-frontend) show where they fit.
