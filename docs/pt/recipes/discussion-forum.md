---
description: "Um tópico que um usuário abriu e outros responderam, ou um post de rede social."
---

# Fórum de discussão

Um tópico que um usuário abriu e outros responderam, ou um post de rede social.

## Exemplo

<<< ../../../examples/recipes/discussion-forum.php

## O JSON que sai

<<< ../../parts/json/discussion-forum.json

## O que o Google faz com isso

O Google pode mostrar nos resultados sobre discussões e fóruns.

## Bom saber

- É para o que os usuários escrevem. Um texto do próprio site, com comentários embaixo, é um [artigo](./article).
- Quando o tópico é uma pergunta com respostas, use a [página de pergunta](./qa-page).
- Mantenha os comentários na ordem da página. Respostas a um comentário vão em `replies`.
- Para rede social, chame `type('SocialMediaPosting')`.

## Propriedades

O `validate()` checa estas. "Obrigatória" é o que o Google precisa para o recurso. "Recomendada" pode ficar de fora. As
regras de uma propriedade dentro de outra, como `offers.price`, só valem quando a de fora existe.

<!--@include: ../../parts/pt/rules/discussion-forum.md-->

## Métodos

Os métodos de `StructuredData::discussionForum()`. Valores vazios ficam de fora, e [Como as receitas funcionam](../guide/recipes)
explica o resto. Para qualquer outra propriedade do schema.org, use `with()`.

<!--@include: ../../parts/pt/methods/discussion-forum.md-->

## Páginas oficiais

- [Documentação do Google](https://developers.google.com/search/docs/appearance/structured-data/discussion-forum)
- [`DiscussionForumPosting` no schema.org](https://schema.org/DiscussionForumPosting)
