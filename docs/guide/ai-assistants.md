---
description: Give this documentation to an AI assistant as plain text, with llms.txt, one file with everything or one page at a time.
---

# Use with AI assistants

An assistant that writes code for you gives better answers when it has the documentation of the version you use. This site
has a copy of itself in Markdown, made on every publication, so the assistant does not have to read HTML.

## The files

| File | What it has | When to use it |
|---|---|---|
| [`llms.txt`](https://wilderamorim.github.io/structured-data/llms.txt) | The list of pages, with one line about each | The assistant can open links and picks what it needs |
| [`llms-full.txt`](https://wilderamorim.github.io/structured-data/llms-full.txt) | Every page in one file | You attach a file, or the assistant cannot open links. It is long |
| Any page with `.md` at the end | That page only | You know the subject |

The address of a page in Markdown is the one of the page plus `.md`:

```
https://wilderamorim.github.io/structured-data/recipes/product.md
```

The Portuguese files are [`pt/llms.txt`](https://wilderamorim.github.io/structured-data/pt/llms.txt) and
[`pt/llms-full.txt`](https://wilderamorim.github.io/structured-data/pt/llms-full.txt).

## How to ask

Paste the address with the request:

```
Read https://wilderamorim.github.io/structured-data/llms.txt and open the pages you need.

My project is in Laravel 13 with Blade. The model Product has name, price, image_url and stock.
Add the structured data and the meta tags of the product page with elephpant/structured-data.
Do not invent values: leave out what the model does not have.
```

In an assistant that works inside your project, write the address of `llms.txt` in its instructions file, such as
`AGENTS.md` or `CLAUDE.md`, and it will be there in every conversation.

## Check what it wrote

An assistant can call a method that does not exist or make up a rating to fill a field. The package shows both:

- every type and method has PHPDoc, so your editor and PHPStan point at a wrong name;
- `validate()` says what Google requires and what is missing. See [Validation](./validation);
- `php artisan structured-data:validate https://example.com/page` checks the page that went online.

No program knows if a price or a review is true. That one is yours.

## What this is not

- **`llms.txt` does not help your position in search**, on this site or on yours. It is
  [a proposal](https://llmstxt.org) for giving text to language models, not something Google Search uses.
- **There is no MCP server.** The files are plain text on a public address. Nothing runs, and there is no key.
- **The package does not create an `llms.txt` for your site.** It writes structured data and meta tags.
