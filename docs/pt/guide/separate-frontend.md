---
description: Envie dados estruturados e meta tags de uma API em Laravel para um front-end em Next.js, Nuxt ou outro framework, e imprima com segurança.
---

# Front-end separado

Quando o site é feito em Next.js, Nuxt ou outro framework e o Laravel é só a API, não é o PHP que imprime a página. A API
envia as tags como dados e o front-end coloca no HTML.

## A API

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

- A `url` da receita é o endereço no **site**, não o da API. Pelo mesmo motivo, deixe `canonical.current_url` desligado.
- `structuredData` é um texto com JSON dentro, não um objeto. É de propósito: o texto está pronto para um elemento
  `script`.
- Numa página com vários nós, use `add()` para incluir todos e envie `StructuredData::toJson()`.

Em PHP puro é igual, com `$page->meta()->toArray()` e `$page->toJson()`.

## O front-end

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
// Coloque o endereço da API em runtimeConfig.apiUrl, no nuxt.config.ts.
export default defineEventHandler((event) =>
  $fetch(`/posts/${encodeURIComponent(getRouterParam(event, 'slug'))}`, {
    baseURL: useRuntimeConfig(event).apiUrl,
  }))
```

:::

No Next.js, o React leva os elementos `title`, `meta` e `link` para o `<head>`. O script fica no corpo da página, e o Google
aceita assim. Se o layout também exporta um título em `metadata`, tire dessas páginas, ou serão dois. No Nuxt, não use
`titleTemplate` junto com `title_format`.

## Mantenha seguro

Os textos da página muitas vezes vêm de usuários. Dois cuidados impedem que eles virem código:

- **Imprima o texto do JSON como ele chegou.** `toJson()` escreve `<`, `>` e `&` como códigos, então um `</script>` num
  título não fecha o elemento. Se você decodificar o JSON e imprimir o resultado de `JSON.stringify()`, essa proteção se
  perde.
- **Entregue as tags ao framework como atributos e texto.** `toArray()` não vem escapado, porque o React e o Vue escapam.
  Não junte os valores numa string de HTML.

`dangerouslySetInnerHTML` e `innerHTML` estão certos aqui porque o conteúdo é um JSON que este pacote escreveu para esse
lugar. Não use os dois para outros textos.

## Renderize no servidor

Os dois exemplos escrevem as tags no HTML que o servidor envia. Uma aplicação que roda só no navegador coloca as tags
depois, e a maioria dos programas que montam prévias de links nunca vê.

Os exemplos foram executados em 28/12/2026 com Next.js 16.5 (React 19.3) e Nuxt 4.7, com aspas, `&` e `</script>` nos
textos. Em outro framework, use os mesmos dois valores, `meta` e `structuredData`, do jeito que ele escreve o `<head>`.
