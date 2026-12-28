---
description: Where structured data goes in a site made with Inertia or Livewire.
---

# Inertia and Livewire

## Inertia

The first response of an Inertia site is a complete HTML page, and that is the one search engines open. The directive
works there. Put it in the root view:

```blade
<!-- resources/views/app.blade.php -->
<head>
    @vite('resources/js/app.js')
    @inertiaHead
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
        StructuredData::add(StructuredData::blogPost($post));

        return Inertia::render('Posts/Show', ['post' => $post]);
    }
}
```

<!-- php
use ElePHPant\StructuredData\Contracts\HasBlogPosting;
final class Post implements HasBlogPosting
{
    public function toBlogPosting(): array
    {
        return ['headline' => 'My first marathon'];
    }
}
$post = new Post();
(new PostController())->show($post);
PHPUnit\Framework\Assert::assertStringContainsString('My first marathon', StructuredData::toJson());
app()->forgetScopedInstances();
-->

After that, a click on an Inertia link changes the page without a new HTML document, and the element of the first page
stays. This does not affect search engines, which open each address on its own.

### Keep it up to date on every visit

If another tool reads the page after navigation, send the JSON as a prop and print it with the `Head` component. In this
case leave `@structuredData` out of the root view, or the data appears twice.

```php
use ElePHPant\StructuredData\Laravel\Facades\StructuredData;
use Inertia\Inertia;

StructuredData::add(StructuredData::blogPost($post));

return Inertia::render('Posts/Show', [
    'post' => $post,
    'structuredData' => StructuredData::toJson(),
]);
```

<!-- php
PHPUnit\Framework\Assert::assertStringContainsString('My first marathon', $returned['structuredData']);
app()->forgetScopedInstances();
-->

::: code-group

```vue [Vue]
<script setup>
import { Head } from '@inertiajs/vue3'

defineProps({ post: Object, structuredData: String })
</script>

<template>
  <Head>
    <component :is="'script'" type="application/ld+json" head-key="structured-data">{{ structuredData }}</component>
  </Head>
</template>
```

```jsx [React]
import { Head } from '@inertiajs/react'

export default function Show({ post, structuredData }) {
  return (
    <Head>
      <script
        type="application/ld+json"
        head-key="structured-data"
        dangerouslySetInnerHTML={{ __html: structuredData }}
      />
    </Head>
  )
}
```

:::

`toJson()` is already safe inside a script element, so this does not open the page to code in user text. Without
server-side rendering, the element only exists after JavaScript runs. Google can read it like that, but the directive
is the safer choice.

## Livewire

A full page component is rendered before its layout, so data added in `mount()` is there when the layout prints
`@structuredData`:

```php
use ElePHPant\StructuredData\Laravel\Facades\StructuredData;
use Livewire\Component;

final class ShowPost extends Component
{
    public Post $post;

    public function mount(Post $post): void
    {
        $this->post = $post;

        StructuredData::add(StructuredData::blogPost($post));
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
added during them does not reach the page. With `wire:navigate`, Livewire asks for the complete page of the next
address, which brings its own structured data.
