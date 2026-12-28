# Upgrade guide

## From 0.x (`dev-master`) to 1.0

Version 1.0 is a new package under the same name. The classes `WebPage` and `BlogPosting` of 0.x are gone, and there is
no compatibility layer. The change is usually a matter of minutes, because 0.x covered two types.

If you cannot change now, pin the old version. It has a tag:

```bash
composer require elephpant/structured-data:0.1.0
```

### Requirements

PHP 8.3 or newer.

```bash
composer require elephpant/structured-data:^1.0
```

### A web page

Before:

<!-- no-test: the classes of 0.x no longer exist -->
```php
$webPage = new WebPage();
$webPage->start('Example Store', 'Running shoes', 'https://example.com/cover.jpg', 'https://example.com/', 'pt-BR');
$webPage->isPartOf('https://example.com/logo.png', 'https://example.com/cover.jpg', 'WebSite', ['https://instagram.com/example']);

echo $webPage->render(true);
```

After, on the home page:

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

Google has no rich result for `WebPage`. On other pages, use the recipe for what the page is about: a product, an
article, a business. If you want a `WebPage` anyway:

```php
use ElePHPant\StructuredData\Schema;

echo Schema::webPage()
    ->name('About us')
    ->url('https://example.com/about')
    ->description('Who we are')
    ->inLanguage('pt-BR');
```

### A blog post

Before:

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

After:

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

### What behaves differently

| 0.x | 1.0 |
|---|---|
| Dates such as `28/12/2026` were converted. | Give ISO 8601 (`2026-12-28`) or a `DateTimeInterface`. Anything else is kept and reported as an error. |
| `dateModified` copied `datePublished` when it was missing. | Nothing is filled in for you. |
| Images always said 1280 by 720 pixels. | No size is written unless you give an `ImageObject` with one. |
| `null` values were printed. | Empty values are left out. |
| `articleBody` had the HTML tags removed. | Text is kept as you give it. The recipe has no `articleBody()`: use `->with(fn ($node) => $node->articleBody($text))`. |
| `render()` returned JSON and `render(true)` the script element. | `toJson()` and `toScript()`, or `echo`. |
| `debug()` | `toArray()` |
| `<` and `/` were not escaped, so text from users could break the page. | All text is safe inside the element. |
