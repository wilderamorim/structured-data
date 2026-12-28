---
description: "Uma página com uma pergunta que usuários podem responder, como num fórum de suporte."
---

# Página de pergunta

Uma página com uma pergunta que usuários podem responder, como num fórum de suporte.

## Exemplo

<<< ../../../examples/recipes/qa-page.php

## O JSON que sai

<<< ../../parts/json/qa-page.json

## O que o Google faz com isso

O Google pode mostrar a pergunta com algumas das respostas.

## Bom saber

- Uma pergunta por página. Se o próprio site escreveu as perguntas e as respostas, é uma [FAQ](./faq-page), não isto.
- `answerCount()` é o total, mesmo com respostas em outras páginas. Pergunta sem resposta tem `0`.
- Use `acceptedAnswer()` para a escolhida ou mais votada, e `suggestedAnswer()` para as outras.

## Propriedades

O `validate()` checa estas. "Obrigatória" é o que o Google precisa para o recurso. "Recomendada" pode ficar de fora. As
regras de uma propriedade dentro de outra, como `offers.price`, só valem quando a de fora existe.

<!--@include: ../../parts/pt/rules/qa-page.md-->

## Métodos

Os métodos de `StructuredData::qaPage()`. Valores vazios ficam de fora, e [Como as receitas funcionam](../guide/recipes)
explica o resto. Para qualquer outra propriedade do schema.org, use `with()`.

<!--@include: ../../parts/pt/methods/qa-page.md-->

## Páginas oficiais

- [Documentação do Google](https://developers.google.com/search/docs/appearance/structured-data/qapage)
- [`QAPage` no schema.org](https://schema.org/QAPage)
