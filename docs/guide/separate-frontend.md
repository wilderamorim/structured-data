---
description: Send structured data and meta tags from a Laravel API to a front end in Next.js, Nuxt or another framework, and print them safely.
---

# Separate front end

When the site is made in Next.js, Nuxt or another framework and Laravel is only the API, PHP does not print the page. The
API sends the tags as data and the front end puts them in the HTML.

## The API

```php
use ElePHPant\StructuredData\Laravel\Facades\StructuredData;

final class PostController
{
    public function show(Post $post)
    {
        $page = StructuredData::blogPost($post);

        return response()->json([
            'title' => $post->title,
            'meta' => StructuredData::meta($page)->toArray(),
            'structuredData' => $page->toJson(),
        ]);
    }
}
```

<!-- php
use ElePHPant\StructuredData\Contracts\HasBlogPost;
final class Post implements HasBlogPost
{
    public string $title = 'Salt & "pepper" </script>';

    public function toBlogPost(): array
    {
        return ['headline' => $this->title, 'url' => 'https://example.com/blog/salt'];
    }
}
$data = (new PostController())->show(new Post())->getData(true);
PHPUnit\Framework\Assert::assertSame('Salt & "pepper" </script>', $data['meta'][0]['content']);
PHPUnit\Framework\Assert::assertStringContainsString('pepper\u0022 \u003C/script\u003E', $data['structuredData']);
app()->forgetScopedInstances();
-->

- The `url` of the recipe is the address on the **site**, not the one of the API. For the same reason leave
  `canonical.current_url` off.
- `structuredData` is a text with JSON inside, not an object. That is on purpose: the text is ready for a script element.
- With a page of several nodes, `add()` them and send `StructuredData::toJson()`.

In plain PHP it is the same, with `$page->meta()->toArray()` and `$page->toJson()`.

## The front end

::: code-group

```jsx [Next.js: app/posts/[slug]/page.jsx]
export default async function Page({ params }) {
  const { slug } = await params
  const response = await fetch(`${process.env.API_URL}/posts/${encodeURIComponent(slug)}`)
  const { title, meta, structuredData } = await response.json()

  return (
    <>
      {meta.map(({ tag: Tag, key, attributes: { hreflang, ...attributes }, content }) => (
        <Tag key={key} hrefLang={hreflang} {...attributes}>{content}</Tag>
      ))}
      <script type="application/ld+json" dangerouslySetInnerHTML={{ __html: structuredData }} />
      <h1>{title}</h1>
    </>
  )
}
```

```vue [Nuxt: app/pages/posts/[slug].vue]
<script setup>
const route = useRoute()
const { data: page } = await useFetch(`/api/posts/${encodeURIComponent(route.params.slug)}`)

const tags = (name) => page.value.meta
  .filter(({ tag }) => tag === name)
  .map(({ key, attributes }) => ({ key, ...attributes }))

useHead({
  title: () => page.value.meta.find(({ tag }) => tag === 'title')?.content,
  meta: () => tags('meta'),
  link: () => tags('link'),
  script: () => [{
    key: 'structured-data',
    type: 'application/ld+json',
    innerHTML: page.value.structuredData,
  }],
})
</script>

<template>
  <h1>{{ page.title }}</h1>
</template>
```

```js [Nuxt: server/api/posts/[slug].js]
// Set runtimeConfig.apiUrl in nuxt.config.ts to the address of the API.
export default defineEventHandler((event) =>
  $fetch(`/posts/${encodeURIComponent(getRouterParam(event, 'slug'))}`, {
    baseURL: useRuntimeConfig(event).apiUrl,
  }))
```

:::

In Next.js, React moves the title, meta and link elements to the `<head>`. The script stays in the body, which is fine for
Google. If the layout also exports a `metadata` title, remove it from these pages, or there will be two. In Nuxt, do not
use a `titleTemplate` together with `title_format`.

## Keep it safe

The texts of the page often come from users. Two habits keep them from becoming code:

- **Print the JSON text as it came.** `toJson()` writes `<`, `>` and `&` as codes, so a `</script>` in a title cannot close
  the element. If you decode the JSON and print the result of `JSON.stringify()`, that protection is gone.
- **Give the tags to the framework as attributes and text.** `toArray()` is not escaped, because React and Vue escape it.
  Do not join the values in an HTML string.

`dangerouslySetInnerHTML` and `innerHTML` are right here because the content is JSON that this package wrote for that place.
Do not use them for other texts.

## Render on the server

Both examples write the tags in the HTML the server sends. An application that runs only in the browser adds them later,
and most programs that make link previews never see them.

The examples were run on 2026-12-28 with Next.js 16.5 (React 19.3) and Nuxt 4.7, with quotes, `&` and `</script>` in the
texts. In another framework, use the same two values, `meta` and `structuredData`, in the way it writes the `<head>`.
