---
description: Write the title, description, canonical, Open Graph and Twitter card tags of a page from the same recipe that writes its structured data.
---

# Meta tags

The `<head>` of a page repeats much of what its structured data says: the title, the description, the image, the
address. Describe the page once and take both from the same recipe:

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

`echo $page` still prints only the JSON-LD. The tags come out when you ask for them, and never by themselves.

In Laravel, `@metaTags` prints them in the layout, with defaults from a configuration file. See
[Laravel](./laravel#head-tags) and [Inertia](./inertia-livewire#inertia).

## What comes from the recipe

| Tag | Where it comes from |
|---|---|
| `<title>`, `og:title`, `twitter:title` | `headline`; without it `title`, then `name` |
| `description`, `og:description`, `twitter:description` | `description`, whole |
| `canonical`, `og:url` | `url` |
| `og:image`, `twitter:image` | The first `image`, with the `width`, `height`, `encodingFormat` and `caption` of an `ImageObject`. A video without one uses `thumbnailUrl` |
| `og:type` | `article` for articles and posts, `profile` for a person or a profile page, `website` for the others |
| `article:published_time`, `article:modified_time` | `datePublished` and `dateModified` of an article |
| `author` | The name of each author of an article |
| `article:author` | The `url` of each author who is a person |
| `article:section`, `article:tag` | `articleSection` and `keywords` of an article |
| `profile:first_name`, `profile:last_name` | `givenName` and `familyName` of the person |
| `og:video` | `contentUrl` of a video, or `embedUrl` |
| `twitter:card` | `summary_large_image` when there is an image, `summary` when there is not |

What the recipe does not have is left out. The package does not guess a title from the address, cut a long
description or pick a default image.

A profile page that has no title, description or image of its own uses the ones of the person or organization it is
about.

## Adjust

Each method changes one thing and leaves the rest to the recipe:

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

`titleFormat()` changes only the `<title>` element. `og:title` and `twitter:title` keep the title alone, because
`og:site_name` already says the name of the site. A home page can turn it off with `withoutTitleFormat()`, and a layout
that writes its own `<title>` can use `withoutTitle()`.

## A page without a recipe

A contact page or a listing has no recipe. Start from an empty object:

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

## Which value wins

From the strongest to the weakest:

1. What you set by hand: `title()`, `description()`, `image()` and the others. Between two calls, the last one wins.
2. What the recipe says.
3. The defaults of the page: `defaultDescription()`, `defaultImage()` and `defaultUrl()`.
4. In Laravel, the configuration of the site.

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

- `og()` and `twitter()` change the tag of one network. Call them after the general method, because `title()` called later
  replaces what they set.
- `null` or an empty text goes back to the recipe. The exception is `titleFormat(null)`, which turns off the format of the
  Laravel configuration, as `withoutTitleFormat()` does.
- `image()`, `video()`, `audio()`, `alternate()`, `author()`, `articleTag()` and `link()` add to a list. The first image
  is the main one, and images set by hand take the place of the one in the recipe.
- With several images, give each text in `image($url, alt: '...')`. `og('image:alt', '...')` replaces all of them with a
  single text, written after the first image.

## Robots

Nothing is written about robots unless you ask, since indexing is what search engines do by default:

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

The last of two opposite directives wins: `noindex()->robots('index')` prints `index`. `name('robots', ...)` replaces
all of them, and `name('robots', null)` removes the tag.

There are also `nofollow()`, `maxVideoPreview()` and `robots()`, which takes any directive.

## Other languages

Give every version of the page, this one included, on each of them:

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

`og:locale:alternate` comes from the codes that have a region, and only when `locale()` is set. `localeAlternate()` gives
the list by hand. `pt_BR` and `pt-br` are written as each tag needs.

## Any other tag

`name()`, `property()` and `link()` write what has no method of its own, with extra attributes when you need them:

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

## Safe output

Every value is escaped when it is printed, whether it is the text of the `<title>` or an attribute. Do not call
`htmlspecialchars()` before:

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

An address is escaped too, but the package does not decide where it may point. `validate()` reports the ones that are not
`http` or `https`.

With a template engine, tell it that this value is ready, as in `page.meta|raw` in Twig. [Plain PHP](./plain-php) shows a
page with both parts.

## Check it

`validate()` returns the same [report](./validation) as the structured data:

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

- **Errors** are addresses that are not absolute, and language codes that are wrong or repeated.
- **Warnings** are a missing title, description, `og:url`, `og:type` or image, and an image without alternative text. An
  image given to the recipe as an address has no text: use `image(url, alt: '...')` here, or an `ImageObject` with a
  `caption` there.

There is no rule about the length of titles and descriptions. Search engines cut them by the space they have, not by a
fixed number of characters. [Issue codes](./issue-codes#head-tags) lists every code, and `assertValid()` throws when
there are errors.

## In your tests

The [assertions](./validation#in-your-tests) for PHPUnit and Pest cover the tags too. They take the HTML of a page, the tags or a
recipe:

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

## As data

`toArray()` returns the list of tags, not escaped, for a front end that writes its own `<head>`:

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

Each `key` is unique. [Separate front end](./separate-frontend) shows it in Next.js and Nuxt, and
[Inertia](./inertia-livewire#update-on-every-visit) in Vue and React.

## Out of scope

- **Sitemap, `robots.txt` and favicons.** Use a package for them.
- **Images.** The package does not create the sharing image or measure it. You give the width and height.
- **Reading the tags of other pages.**
- **`keywords`.** Google does not use it. `name('keywords', ...)` writes it if another program of yours does.

::: info About the X tags
The Open Graph tags were checked against [ogp.me](https://ogp.me), and robots, hreflang and verification against Google's
documentation. The X documentation could not be opened when this version was written, so the `twitter:*` tags follow what
is in common use.
:::
