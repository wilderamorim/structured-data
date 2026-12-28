---
description: How the package keeps user text from breaking the page, what to do with CSP, and what is still your job.
---

# Security

## Text from users

JSON inside a `<script>` element has a trap. A product name such as `</script><script>alert(1)</script>` closes the
element and runs code, even when the JSON is correct. The package writes the dangerous characters as codes, which JSON
readers turn back into the original text:

```php
use ElePHPant\StructuredData\StructuredData;

echo StructuredData::product()->name('</script><script>alert(1)</script>');
```

```html
<script type="application/ld+json">{"@context":"https://schema.org","@type":"Product","name":"\u003C/script\u003E\u003Cscript\u003Ealert(1)\u003C/script\u003E"}</script>
```

The same goes for `&`, `'` and `"`. Text that is not valid UTF-8 has the broken bytes replaced instead of losing the
whole block. You do not need to escape anything before passing it, and should not: `htmlspecialchars()` would put
`&amp;` in your data.

The text itself is not changed or cleaned. HTML in a description is kept, because some properties accept it. If a
program of yours reads the data back and prints it, escape it there.

## Meta tags

The [meta tags](./meta-tags#safe-output) are HTML, not JSON, so they are escaped in another way: `<`, `>`, `&` and quotes
become entities in the title and in every attribute. You do not escape anything before here either. `toArray()` returns
the values **without** escaping, for a front end that does it. [Separate front end](./separate-frontend#keep-it-safe) has
the care to take there.

`name()`, `property()` and `link()` refuse attribute names that could run code, such as `onload`. They do not check where
an address goes: `validate()` reports the ones that are not `http` or `https`.

## Content Security Policy

If your site sends a `Content-Security-Policy` header with a nonce, give the nonce to `toScript()`:

```php
use ElePHPant\StructuredData\StructuredData;

$nonce = 'r4nd0m'; // the one in your header, new for each response

echo StructuredData::website()->name('Example Store')->url('https://example.com/')->toScript($nonce);
```

```html
<script type="application/ld+json" nonce="r4nd0m">{"@context":"https://schema.org","@type":"WebSite","@id":"https://example.com/#website","name":"Example Store","url":"https://example.com/"}</script>
```

In Laravel, the directive uses the nonce of Vite, when there is one.

## Reading pages of other people

`Reader` and `Validator` treat HTML as hostile. They do not run it, do not open any address found in it, and have
limits on size and on the number of values. They do not download pages either: you give them the HTML.

`php artisan structured-data:validate` does download the address you type. It is a tool for the terminal. Do not let
visitors choose the address, because your server could then be used to reach machines of its own network.

## What not to publish

Structured data is public, like the rest of the page. The e-mail, phone or address of a person goes there only if the
page already shows it.

## Report a vulnerability

Use the private form in the [Security tab](https://github.com/wilderamorim/structured-data/security/advisories/new) of
the repository, not a public issue.
