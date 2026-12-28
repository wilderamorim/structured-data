---
description: Onde os dados estruturados entram num site feito com Inertia ou Livewire.
---

# Inertia e Livewire

## Inertia

A primeira resposta de um site Inertia é uma página HTML completa, e é ela que os buscadores abrem. A diretiva funciona
ali. Coloque na view raiz:

```blade
<!-- resources/views/app.blade.php -->
<head>
    @vite('resources/js/app.js')
    @inertiaHead
    @structuredData
</head>
```

E inclua os dados no controller, como em qualquer página Laravel:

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

Depois disso, um clique num link do Inertia troca a página sem um novo documento HTML, e o elemento da primeira página
fica. Isso não afeta os buscadores, que abrem cada endereço separadamente.

### Atualizar a cada visita

Se outra ferramenta lê a página depois da navegação, envie o JSON como prop e imprima com o componente `Head`. Nesse
caso, tire `@structuredData` da view raiz, ou os dados aparecem duas vezes.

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

`toJson()` já é seguro dentro de um elemento `script`, então isso não abre a página para código em textos de usuários.
Sem renderização no servidor, o elemento só existe depois que o JavaScript roda. O Google consegue ler assim, mas a
diretiva é a escolha mais segura.

## Livewire

Um componente de página inteira é renderizado antes do layout, então os dados incluídos em `mount()` já estão lá quando
o layout imprime `@structuredData`:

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

Requisições seguintes do componente, como um clique num botão, devolvem só o componente, não o layout. Dados incluídos
nelas não chegam à página. Com `wire:navigate`, o Livewire pede a página completa do próximo endereço, que traz os
próprios dados estruturados.
