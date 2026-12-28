---
description: "Um post de blog. É um artigo com um tipo mais exato, então tudo o que vale para artigo vale aqui."
---

# Post de blog

Um post de blog. É um [artigo](./article) com um tipo mais exato, então tudo o que vale para artigo vale aqui.

## Exemplo

<<< ../../../examples/recipes/blog-post.php

## O JSON que sai

<<< ../../parts/json/blog-post.json

## O que o Google faz com isso

O mesmo que para artigo: o Google pode mostrar título, imagem e data melhores. Nenhuma propriedade é obrigatória.

## Bom saber

- A página que lista os posts não precisa desta marcação. Coloque na página de cada post.
- Mude `dateModified` quando o texto mudar de verdade, não a cada publicação do site.

## Propriedades

O `validate()` checa estas. "Obrigatória" é o que o Google precisa para o recurso. "Recomendada" pode ficar de fora. As
regras de uma propriedade dentro de outra, como `offers.price`, só valem quando a de fora existe.

<!--@include: ../../parts/pt/rules/article.md-->

## Métodos

Os métodos de `StructuredData::blogPost()`. Valores vazios ficam de fora, e [Como as receitas funcionam](../guide/recipes)
explica o resto. Para qualquer outra propriedade do schema.org, use `with()`.

<!--@include: ../../parts/pt/methods/blog-post.md-->

## Páginas oficiais

- [Documentação do Google](https://developers.google.com/search/docs/appearance/structured-data/article)
- [`BlogPosting` no schema.org](https://schema.org/BlogPosting)
