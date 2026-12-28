---
description: Onde os dados estruturados e as meta tags entram num site feito com Inertia, em Vue ou React, ou com Livewire.
---

# Inertia e Livewire

## Inertia

A primeira resposta de um site Inertia é uma página HTML completa, e é ela que os buscadores e as prévias de links abrem.
As diretivas funcionam ali, com ou sem renderização no servidor, em Vue e em React. Coloque na view raiz:

```blade
<!-- resources/views/app.blade.php -->
<head>
    @vite('resources/js/app.js')
    @inertiaHead
    @metaTags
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

Depois disso, um clique num link do Inertia troca a página sem um novo documento HTML, e as tags da primeira página ficam.
Isso não afeta os buscadores, que abrem cada endereço separadamente. O título da aba do navegador, esse sim, precisa mudar,
então mantenha `<Head :title="post.title" />` (Vue) ou `<Head title={post.title} />` (React) nas suas páginas.

::: warning Com renderização no servidor, escolha quem escreve o título
O Inertia e o `@metaTags` escreveriam, cada um, um `<title>` na primeira resposta. Deixe com o Inertia, usando
`@metaTags(['withoutTitle' => true])`.
:::

Sem renderização no servidor, o Inertia 3 troca o título quando começa a rodar, então não há nada para mudar. O Inertia 2
só troca um `<title>` marcado com `inertia`: ele acrescenta o dele ao lado do que o `@metaTags` escreveu, e a aba fica com o
título da primeira página. Com o Inertia 2, escreva você o elemento do título, com esse atributo:

```blade
<title inertia>{{ collect(\ElePHPant\StructuredData\Laravel\Facades\StructuredData::meta()->toArray())->firstWhere('tag', 'title')['content'] ?? config('app.name') }}</title>
@inertiaHead
@metaTags(['withoutTitle' => true])
@structuredData
```

Se você ligou `future.useDataInertiaHeadAttribute` no Inertia 2, escreva `data-inertia` no lugar de `inertia`.

Mantenha um `<Head title>` em todas as páginas: sem ele, o Inertia 2 remove o título marcado.

### Atualizar a cada visita

Se algo lê as tags depois da navegação, ou se você já usa renderização no servidor, envie tudo como props e imprima com o
componente `Head`. Nesse caso, tire `@metaTags` e `@structuredData` da view raiz, ou tudo aparece duas vezes.

::: warning Isto precisa de renderização no servidor
Sem ela, as tags só existem depois que o JavaScript roda. O Google consegue ler assim, mas a maioria dos programas que
montam prévias de links, não. As diretivas não têm esse problema.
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

Crie um componente para o site inteiro:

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

E use nas páginas:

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

Quatro detalhes desses componentes importam:

- **O título vai na prop `title`.** O Inertia escapa essa prop e os atributos, mas escreve como está o texto dentro de um
  `<title>` filho.
- **Use o Inertia 2.3.22 ou mais novo, ou o 3.1 ou mais novo.** Versões anteriores escrevem a prop `title` como está na
  página renderizada no servidor, e um título com `</title >` pode colocar marcação, inclusive um script, no `head`.
- **O JSON entra como o texto que chegou.** `toJson()` já é seguro dentro de um elemento `script`. Não decodifique para
  codificar de novo em JavaScript: `JSON.stringify()` não tem essa proteção.
- **`head-key` é a `key` de cada tag.** É assim que o Inertia troca uma tag em vez de acrescentar outra.

Se o `createInertiaApp()` tem um callback `title` que acrescenta o nome do site, deixe `title_format` vazio na configuração,
ou o nome aparece duas vezes.

Estes componentes, e as diretivas acima, foram executados em 28/12/2026 com Laravel 13, renderização no servidor e Inertia
3.12 e 2.3, em Vue 3.5 e React 19. O HTML foi aberto no Chromium, antes e depois de uma navegação, com aspas, `&` e
`</script>` nos textos.

## Livewire

Um componente de página inteira é renderizado antes do layout, então os dados incluídos em `mount()` já estão lá quando
o layout imprime `@metaTags` e `@structuredData`:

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

Requisições seguintes do componente, como um clique num botão, devolvem só o componente, não o layout. Dados incluídos
nelas não chegam à página.

Com `wire:navigate`, o Livewire pede a página completa do próximo endereço e troca as meta tags. Com elementos `script` no
`<head>` é diferente: o Livewire mantém os antigos, então os dados estruturados da primeira página ficam ao lado dos novos.
Os buscadores não navegam assim. Se isso importa para outra ferramenta, coloque `@structuredData` no fim do `<body>`, que é
trocado inteiro:

```blade
<body>
    {{ $slot }}
    @structuredData
</body>
```
