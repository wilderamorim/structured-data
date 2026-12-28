---
description: Where structured data and meta tags go in a site made with Inertia, in Vue or React, or with Livewire.
---

# Inertia and Livewire

## Inertia

The first response of an Inertia site is a complete HTML page, and that is the one search engines and link previews open.
The directives work there, with or without server-side rendering, in Vue and in React. Put them in the root view:

```blade
<!-- resources/views/app.blade.php -->
<head>
    @vite('resources/js/app.js')
    @inertiaHead
    @metaTags
    @structuredData
</head>
```

And add the data in the controller, as in any Laravel page:

```php
use ElePHPant\StructuredData\Laravel\Facades\StructuredData;
use Inertia\Inertia;

final class PostController
{
    public function show(Post $post)
    {
        $page = StructuredData::blogPost($post);

        StructuredData::add($page);
        StructuredData::meta($page);

        return Inertia::render('Posts/Show', ['post' => $post]);
    }
}
```

<!-- php
use ElePHPant\StructuredData\Contracts\HasBlogPost;
final class Post implements HasBlogPost
{
    public function toBlogPost(): array
    {
        return ['headline' => 'My first marathon'];
    }
}
$post = new Post();
(new PostController())->show($post);
PHPUnit\Framework\Assert::assertStringContainsString('My first marathon', StructuredData::toJson());
PHPUnit\Framework\Assert::assertStringContainsString('<title>My first marathon</title>', (string) StructuredData::meta());
app()->forgetScopedInstances();
-->

After that, a click on an Inertia link changes the page without a new HTML document, and the tags of the first page stay.
This does not affect search engines, which open each address on its own. The title of the browser tab does need to change,
so keep `<Head :title="post.title" />` (Vue) or `<Head title={post.title} />` (React) in your pages.

::: warning With server-side rendering, choose who writes the title
Inertia and `@metaTags` would both write a `<title>` in the first response. Leave it to Inertia with
`@metaTags(['withoutTitle' => true])`.
:::

Without server-side rendering, Inertia 3 replaces the title when it starts, so there is nothing to change. Inertia 2 only
replaces a `<title>` marked with `inertia`: it adds its own next to the one of `@metaTags`, and the tab keeps the title of
the first page. With Inertia 2, write the title element yourself, with that attribute:

```blade
<title inertia>{{ collect(\ElePHPant\StructuredData\Laravel\Facades\StructuredData::meta()->toArray())->firstWhere('tag', 'title')['content'] ?? config('app.name') }}</title>
@inertiaHead
@metaTags(['withoutTitle' => true])
@structuredData
```

If you turned on `future.useDataInertiaHeadAttribute` in Inertia 2, write `data-inertia` instead of `inertia`.

Keep a `<Head title>` in every page: without one, Inertia 2 removes the marked title.

### Update on every visit

If something reads the tags after a navigation, or you already use server-side rendering, send them as props and print them
with the `Head` component. In this case take `@metaTags` and `@structuredData` out of the root view, or everything appears
twice.

::: warning This needs server-side rendering
Without it, the tags exist only after the JavaScript runs. Google can read them like that, but most programs that make
link previews cannot. The directives do not have this problem.
:::

```php
use ElePHPant\StructuredData\Laravel\Facades\StructuredData;
use Inertia\Inertia;

$page = StructuredData::blogPost($post);

StructuredData::add($page);

return Inertia::render('Posts/Show', [
    'post' => $post,
    'meta' => StructuredData::meta($page)->toArray(),
    'structuredData' => StructuredData::toJson(),
]);
```

<!-- php
PHPUnit\Framework\Assert::assertStringContainsString('My first marathon', $returned['structuredData']);
PHPUnit\Framework\Assert::assertSame('My first marathon', $returned['meta'][0]['content']);
app()->forgetScopedInstances();
-->

Create one component for the whole site:

::: code-group

```vue [Vue: PageHead.vue]
<script setup>
import { computed } from 'vue'
import { Head } from '@inertiajs/vue3'

const props = defineProps({ meta: Array, structuredData: String })
const title = computed(() => props.meta.find(({ tag }) => tag === 'title')?.content)
const tags = computed(() => props.meta.filter(({ tag }) => tag !== 'title'))
</script>

<template>
  <Head :title="title">
    <component
      :is="tag"
      v-for="{ tag, key, attributes } in tags"
      :key="key"
      :head-key="key"
      v-bind="attributes"
    />
    <component :is="'script'" v-if="structuredData" type="application/ld+json" head-key="structured-data">{{ structuredData }}</component>
  </Head>
</template>
```

```jsx [React: PageHead.jsx]
import { Head } from '@inertiajs/react'

export default function PageHead({ meta, structuredData }) {
  const title = meta.find(({ tag }) => tag === 'title')?.content
  const tags = meta.filter(({ tag }) => tag !== 'title')

  return (
    <Head title={title}>
      {tags.map(({ tag: Tag, key, attributes }) => (
        <Tag key={key} head-key={key} {...attributes} />
      ))}
      {structuredData && (
        <script
          type="application/ld+json"
          head-key="structured-data"
          dangerouslySetInnerHTML={{ __html: structuredData }}
        />
      )}
    </Head>
  )
}
```

:::

And use it in the pages:

::: code-group

```vue [Vue]
<script setup>
import PageHead from '../../PageHead.vue'

defineProps({ post: Object, meta: Array, structuredData: String })
</script>

<template>
  <PageHead :meta="meta" :structured-data="structuredData" />
  <h1>{{ post.title }}</h1>
</template>
```

```jsx [React]
import PageHead from '../../PageHead'

export default function Show({ post, meta, structuredData }) {
  return (
    <>
      <PageHead meta={meta} structuredData={structuredData} />
      <h1>{post.title}</h1>
    </>
  )
}
```

:::

Four details of these components matter:

- **The title goes in the `title` prop.** Inertia escapes that prop and the attributes, but writes the text inside a
  `<title>` child as it is.
- **Use Inertia 2.3.22 or later, or 3.1 or later.** Older versions write the `title` prop as it is in the server-rendered
  page, so a title with `</title >` in it can put markup, a script included, into the head.
- **The JSON goes in as the text it came.** `toJson()` is already safe inside a script element. Do not decode it and
  encode it again in JavaScript: `JSON.stringify()` does not have that protection.
- **`head-key` is the `key` of each tag.** That is how Inertia replaces a tag instead of adding another.

If `createInertiaApp()` has a `title` callback that adds the name of the site, leave `title_format` empty in the
configuration, or the name appears twice.

These components, and the directives above, were run on 2026-12-28 with Laravel 13, server-side rendering, and Inertia 3.12
and 2.3, in Vue 3.5 and React 19. The HTML was opened in Chromium, before and after a navigation, with quotes, `&` and
`</script>` in the texts.

## Livewire

A full page component is rendered before its layout, so data added in `mount()` is there when the layout prints
`@metaTags` and `@structuredData`:

```php
use ElePHPant\StructuredData\Laravel\Facades\StructuredData;
use Livewire\Component;

final class ShowPost extends Component
{
    public Post $post;

    public function mount(Post $post): void
    {
        $this->post = $post;

        $page = StructuredData::blogPost($post);

        StructuredData::add($page);
        StructuredData::meta($page);
    }

    public function render()
    {
        return view('livewire.show-post');
    }
}
```

<!-- php
(new ShowPost())->mount(new Post());
PHPUnit\Framework\Assert::assertStringContainsString('My first marathon', StructuredData::toJson());
-->

Later requests of the component, such as a click on a button, send back only the component, not the layout. Data
added during them does not reach the page.

With `wire:navigate`, Livewire asks for the complete page of the next address and replaces the meta tags. Script elements
in the `<head>` are different: Livewire keeps the old ones, so the structured data of the first page stays next to the new
one. Search engines do not navigate like that. If it matters to another tool, put `@structuredData` at the end of the
`<body>`, which is replaced whole:

```blade
<body>
    {{ $slot }}
    @structuredData
</body>
```
