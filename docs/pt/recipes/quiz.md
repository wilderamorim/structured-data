---
description: "Cartões para estudar, com a pergunta de um lado e a resposta do outro."
---

# Cartões de estudo

Cartões para estudar, com a pergunta de um lado e a resposta do outro.

## Exemplo

<<< ../../../examples/recipes/quiz.php

## O JSON que sai

<<< ../../parts/json/quiz.json

## O que o Google faz com isso

O Google pode mostrar as perguntas num carrossel em buscas de educação, em inglês, português e vietnamita, e em
espanhol no México.

## Bom saber

- Diga a matéria e a série com `educationalSubject()` e `educationalLevel()`.
- Para uma pergunta que usuários respondem, use a [página de pergunta](./qa-page).

## Propriedades

O `validate()` checa estas. "Obrigatória" é o que o Google precisa para o recurso. "Recomendada" pode ficar de fora. As
regras de uma propriedade dentro de outra, como `offers.price`, só valem quando a de fora existe.

<!--@include: ../../parts/pt/rules/quiz.md-->

## Métodos

Os métodos de `StructuredData::quiz()`. Valores vazios ficam de fora, e [Como as receitas funcionam](../guide/recipes)
explica o resto. Para qualquer outra propriedade do schema.org, use `with()`.

<!--@include: ../../parts/pt/methods/quiz.md-->

## Páginas oficiais

- [Documentação do Google](https://developers.google.com/search/docs/appearance/structured-data/education-qa)
- [`Quiz` no schema.org](https://schema.org/Quiz)
